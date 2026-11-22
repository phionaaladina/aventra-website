<?php

namespace App\Cms;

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
            ->schema($fields)
            ->columns(2)
            ->columnSpanFull()
            ->collapsible()
            ->collapsed();
    }
}
