<?php

namespace App\Filament\Pages;

use App\Cms\Blueprints;
use App\Cms\PageBlueprint;
use App\Filament\Resources\Pages\Schemas\PageForm;
use App\Models\Page as WebsitePage;
use Filament\Actions\Action;
use Filament\Navigation\NavigationItem;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Panel;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Livewire\Attributes\Locked;

use function Filament\Support\original_request;

/**
 * Edits one section of one website page. The sidebar lists every page as a group with its sections under it.
 *
 * @property-read Schema $form
 */
class EditSection extends Page
{
    /**
     * The sidebar entry for a page's search engine (Google) title and description.
     */
    public const SEO = 'seo';

    protected static ?string $slug = 'content/{page}/{section}';

    #[Locked]
    public string $pageSlug;

    #[Locked]
    public string $sectionKey;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(string $page, string $section): void
    {
        abort_unless(array_key_exists($page, Blueprints::all()), 404);

        $blueprint = Blueprints::for($page);
        $isSeo = $section === self::SEO && $blueprint->hasSeo();

        abort_unless($isSeo || $blueprint->findSection($section), 404);

        $this->pageSlug = $page;
        $this->sectionKey = $section;

        $record = $this->getRecord();

        $this->form->fill($isSeo
            ? ['meta_title' => $record->meta_title, 'meta_description' => $record->meta_description]
            : ['content' => [$section => $record->sectionForEditing($section)]]);
    }

    public static function getRelativeRouteName(Panel $panel): string
    {
        return 'content-section';
    }

    /**
     * One sidebar group per website page, listing its sections in page order.
     *
     * @return array<NavigationItem>
     */
    public static function getNavigationItems(): array
    {
        $items = [];

        foreach (Blueprints::all() as $slug => $blueprint) {
            foreach (self::entries($blueprint) as $key => $label) {
                $items[] = NavigationItem::make($label)
                    ->key("content.{$slug}.{$key}")
                    ->group($blueprint->name())
                    ->badge(fn (): ?string => WebsitePage::forSlug($slug)->shows($key) ? null : 'Hidden', color: 'gray')
                    ->url(fn (): string => static::getUrl(['page' => $slug, 'section' => $key]))
                    ->isActiveWhen(fn (): bool => original_request()->routeIs(static::getRouteName())
                        && original_request()->route('page') === $slug
                        && original_request()->route('section') === $key);
            }

            if ($routeName = $blueprint->routeName()) {
                $items[] = NavigationItem::make('View page on website ↗')
                    ->key("content.{$slug}.view")
                    ->group($blueprint->name())
                    ->url(fn (): string => route($routeName), shouldOpenInNewTab: true);
            }
        }

        return $items;
    }

    /**
     * The sidebar entries for a page: its sections, then its search engine settings.
     *
     * @return array<string, string>
     */
    protected static function entries(PageBlueprint $blueprint): array
    {
        $entries = $blueprint->sectionLabels();

        if ($blueprint->hasSeo()) {
            $entries[self::SEO] = 'Google search settings';
        }

        return $entries;
    }

    public function getRecord(): WebsitePage
    {
        return WebsitePage::query()->firstOrCreate(['slug' => $this->pageSlug]);
    }

    public function getBlueprint(): PageBlueprint
    {
        return Blueprints::for($this->pageSlug);
    }

    public function getTitle(): string|Htmlable
    {
        $label = self::entries($this->getBlueprint())[$this->sectionKey];

        return $this->getBlueprint()->name().' › '.preg_replace('/^\d+\.\s*/', '', $label);
    }

    public function getSubheading(): string|Htmlable|null
    {
        if ($this->isSeo()) {
            return 'How this page appears in Google results and browser tabs. Leave a box empty to use the standard wording shown in grey.';
        }

        return $this->getBlueprint()->findSection($this->sectionKey)?->getDescription();
    }

    /**
     * @return array<string, string>
     */
    public function getBreadcrumbs(): array
    {
        return [$this->getBlueprint()->name(), self::entries($this->getBlueprint())[$this->sectionKey]];
    }

    public function form(Schema $schema): Schema
    {
        if ($this->isSeo()) {
            $seo = PageForm::seo($this->getRecord());

            return $schema
                ->components([$seo->heading(null)->description(null)->collapsible(false)->collapsed(false)])
                ->statePath('data');
        }

        /** @var Section $section */
        $section = $this->getBlueprint()->findSection($this->sectionKey);

        return $schema
            ->components([
                Group::make([
                    $section->heading(null)->description(null)->collapsible(false)->collapsed(false),
                ])->statePath('content'),
            ])
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')
                            ->label('Save changes')
                            ->submit('save')
                            ->keyBindings(['mod+s']),
                    ])->sticky(),
                ]),
        ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $record = $this->getRecord();

        if ($this->isSeo()) {
            $record->fill([
                'meta_title' => $state['meta_title'] ?? null,
                'meta_description' => $state['meta_description'] ?? null,
            ]);
        } else {
            $content = $record->content ?? [];
            $content[$this->sectionKey] = $state['content'][$this->sectionKey] ?? [];
            $record->content = $content;
        }

        $record->save();

        Notification::make()
            ->success()
            ->title('Saved. The website now shows your changes.')
            ->send();
    }

    protected function getHeaderActions(): array
    {
        $keys = array_keys(self::entries($this->getBlueprint()));
        $position = array_search($this->sectionKey, $keys, true);
        $previous = $keys[$position - 1] ?? null;
        $next = $keys[$position + 1] ?? null;
        $routeName = $this->getBlueprint()->routeName();

        return [
            Action::make('previous')
                ->label('Previous section')
                ->icon(Heroicon::OutlinedArrowLeft)
                ->color('gray')
                ->url($previous ? static::getUrl(['page' => $this->pageSlug, 'section' => $previous]) : null)
                ->visible($previous !== null),
            Action::make('next')
                ->label('Next section')
                ->icon(Heroicon::OutlinedArrowRight)
                ->iconPosition(IconPosition::After)
                ->color('gray')
                ->url($next ? static::getUrl(['page' => $this->pageSlug, 'section' => $next]) : null)
                ->visible($next !== null),
            Action::make('viewOnWebsite')
                ->label('View on website')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->url($routeName ? route($routeName) : null)
                ->openUrlInNewTab()
                ->visible($routeName !== null),
        ];
    }

    protected function isSeo(): bool
    {
        return $this->sectionKey === self::SEO;
    }
}
