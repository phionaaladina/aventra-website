<?php

namespace App\Cms;

use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;

/**
 * Describes one editable page: its admin form (sections in page order) and its starting content.
 */
abstract class PageBlueprint
{
    abstract public function slug(): string;

    /**
     * The page's name in the dashboard.
     */
    abstract public function name(): string;

    /**
     * A one-line summary shown under the name in the dashboard list.
     */
    abstract public function summary(): string;

    /**
     * The route that shows this page, for the "View on website" button.
     */
    abstract public function routeName(): ?string;

    abstract public function metaTitle(): string;

    abstract public function metaDescription(): string;

    /**
     * The admin form sections, in the order they appear on the page.
     *
     * @return list<Section>
     */
    abstract public function sections(): array;

    /**
     * The starting content, keyed by section.
     *
     * @return array<string, array<string, mixed>>
     */
    abstract public function defaults(): array;

    /**
     * Whether the page has its own title and description for search engines.
     */
    public function hasSeo(): bool
    {
        return true;
    }

    /**
     * Whether admins may hide a section from the website. The page banner stays, as it holds the page title.
     */
    public function canHide(string $key): bool
    {
        return $key !== 'hero';
    }

    /**
     * The section keys and their labels, in page order (for the admin sidebar).
     *
     * @return array<string, string>
     */
    public function sectionLabels(): array
    {
        return collect($this->sections())
            ->mapWithKeys(fn (Section $section) => [$section->getCustomId() => (string) $section->getHeading()])
            ->all();
    }

    /**
     * One section's admin form, or null if the page has no such section.
     */
    public function findSection(string $key): ?Section
    {
        return collect($this->sections())->first(fn (Section $section) => $section->getCustomId() === $key);
    }

    /**
     * A collapsible admin section whose fields save under content.{key}.
     *
     * @param  array<int, mixed>  $fields
     */
    protected function section(string $key, string $label, string $description, array $fields): Section
    {
        return Section::make($label)
            ->id($key)
            ->description($description)
            ->statePath($key)
            ->schema($this->canHide($key) ? [self::visibilityToggle(), ...$fields] : $fields)
            ->columns(2)
            ->columnSpanFull()
            ->collapsible()
            ->collapsed();
    }

    /**
     * The on/off switch at the top of a section. Turning it off hides the section but keeps its content.
     */
    private static function visibilityToggle(): Toggle
    {
        return Toggle::make('visible')
            ->label('Show this section on the website')
            ->helperText('Turn off to hide this section. Its content is kept, so you can turn it back on at any time.')
            ->columnSpanFull();
    }
}
