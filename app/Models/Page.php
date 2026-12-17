<?php

namespace App\Models;

use App\Cms\Blueprints;
use App\Cms\PageBlueprint;
use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Once;

/**
 * One editable website page (or the site-wide settings). Its sections live in the `content` JSON,
 * keyed by section; anything not saved yet falls back to the defaults in the page's blueprint.
 */
#[Fillable(['slug', 'meta_title', 'meta_description', 'content'])]
class Page extends Model
{
    /** @use HasFactory<PageFactory> */
    use HasFactory;

    public const SITE = 'site';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'content' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Once::flush());
        // Keeping a copy of what was there before must never stop the change itself from being saved
        static::saved(fn (self $page) => rescue(fn () => PageVersion::recordChanges($page)));
    }

    /**
     * The page for a slug (loaded once per request), or an unsaved page that shows the blueprint defaults.
     */
    public static function forSlug(string $slug): self
    {
        return once(fn () => static::query()->firstOrNew(['slug' => $slug]));
    }

    /**
     * The site-wide settings (contact details, footer, shared sections).
     */
    public static function site(): self
    {
        return static::forSlug(self::SITE);
    }

    /**
     * Add a row for every blueprint page that does not have one yet. New rows show the starting content.
     */
    public static function createMissing(): void
    {
        foreach (array_keys(Blueprints::all()) as $slug) {
            static::query()->firstOrCreate(['slug' => $slug]);
        }
    }

    public function blueprint(): PageBlueprint
    {
        return Blueprints::for($this->slug);
    }

    /**
     * One section's saved content, with any missing fields taken from the blueprint defaults.
     *
     * @return array<string, mixed>
     */
    public function section(string $key): array
    {
        return array_replace(
            $this->blueprint()->defaults()[$key] ?? [],
            $this->content[$key] ?? [],
        );
    }

    /**
     * A list inside a section (e.g. slides or cards), re-indexed from zero.
     *
     * @return list<mixed>
     */
    public function items(string $section, string $key): array
    {
        return array_values(array_filter((array) ($this->section($section)[$key] ?? [])));
    }

    /**
     * Whether a section is switched on (sections are shown until an admin turns them off).
     */
    public function shows(string $key): bool
    {
        return ($this->content[$key]['visible'] ?? true) !== false;
    }

    /**
     * Every section with defaults filled in, as the admin form expects it.
     *
     * @return array<string, array<string, mixed>>
     */
    public function contentWithDefaults(): array
    {
        $sections = array_keys($this->blueprint()->defaults() + ($this->content ?? []));

        return collect($sections)->mapWithKeys(fn (string $key) => [$key => $this->sectionForEditing($key)])->all();
    }

    /**
     * One section as the admin form expects it: a section never saved with its on/off switch counts as on.
     *
     * @return array<string, mixed>
     */
    public function sectionForEditing(string $key): array
    {
        return $this->blueprint()->canHide($key)
            ? ['visible' => true, ...$this->section($key)]
            : $this->section($key);
    }

    public function metaTitle(): string
    {
        return $this->meta_title ?: $this->blueprint()->metaTitle();
    }

    public function metaDescription(): string
    {
        return $this->meta_description ?: $this->blueprint()->metaDescription();
    }
}
