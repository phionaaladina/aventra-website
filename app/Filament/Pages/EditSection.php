<?php

namespace App\Filament\Pages;

use App\Cms\Blueprints;
use App\Cms\PageBlueprint;
use App\Filament\Resources\Pages\Schemas\PageForm;
use App\Models\Page as WebsitePage;
use App\Models\PageVersion;
use Filament\Actions\Action;
use Filament\Forms\Components\Radio;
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
    public const SEO = PageVersion::SEO;

    /**
     * The "Earlier versions" choice that puts back the content the website was built with.
     */
    private const ORIGINAL = 'original';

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
            $this->earlierVersionsAction(),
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

    /**
     * Puts back what this section said before an earlier change, or the original website content.
     */
    protected function earlierVersionsAction(): Action
    {
        return Action::make('earlierVersions')
            ->label('Earlier versions')
            ->icon(Heroicon::OutlinedClock)
            ->color('gray')
            ->modalHeading('Go back to an earlier version')
            ->modalDescription('Made a mistake? Choose a version to put it back on the website. What is there now is kept too, so you can change your mind.')
            ->modalSubmitActionLabel('Put it back')
            ->schema([
                Radio::make('version')
                    ->label('Version')
                    ->options(fn (): array => $this->earlierVersions())
                    ->required(),
            ])
            ->action(function (array $data): void {
                $record = $this->getRecord();
                $content = $data['version'] === self::ORIGINAL ? null : PageVersion::query()
                    ->where('page_id', $record->getKey())
                    ->where('section', $this->sectionKey)
                    ->findOrFail($data['version'])
                    ->content;

                PageVersion::putBack($record, $this->sectionKey, $content);

                Notification::make()
                    ->success()
                    ->title('Done. The website now shows that version.')
                    ->send();

                $this->redirect(static::getUrl(['page' => $this->pageSlug, 'section' => $this->sectionKey]));
            });
    }

    /**
     * @return array<int|string, string>
     */
    protected function earlierVersions(): array
    {
        return PageVersion::query()
            ->with('user')
            ->where('page_id', $this->getRecord()->getKey())
            ->where('section', $this->sectionKey)
            ->latest('id')
            ->get()
            ->mapWithKeys(fn (PageVersion $version): array => [
                $version->id => 'Before the change on '.$version->created_at->timezone('Africa/Kampala')->format('j M Y, g:i a')
                    .($version->user ? " by {$version->user->name}" : ''),
            ])
            ->all() + [self::ORIGINAL => 'The original website content, before any changes'];
    }

    protected function isSeo(): bool
    {
        return $this->sectionKey === self::SEO;
    }
}
