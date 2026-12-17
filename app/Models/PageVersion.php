<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * What one section of a page said before a change. Added each time a page is saved (see Page::booted) and put back
 * from the "Earlier versions" button above each section in the admin. Empty content means the original website content.
 */
#[Fillable(['page_id', 'user_id', 'section', 'content'])]
class PageVersion extends Model
{
    public const UPDATED_AT = null;

    /**
     * The "section" used for a page's search engine title and description.
     */
    public const SEO = 'seo';

    /**
     * How many earlier versions of each section are kept.
     */
    public const KEEP = 30;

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

    /**
     * Keep the previous content of every section that the save just changed.
     */
    public static function recordChanges(Page $page): void
    {
        if ($page->wasRecentlyCreated && ! $page->wasChanged()) {
            return;
        }

        $before = (array) ($page->getOriginal('content') ?? []);
        $after = (array) ($page->content ?? []);

        foreach (array_keys($before + $after) as $section) {
            if (($before[$section] ?? null) != ($after[$section] ?? null)) {
                self::keep($page, (string) $section, $before[$section] ?? null);
            }
        }

        if ($page->wasChanged(['meta_title', 'meta_description'])) {
            self::keep($page, self::SEO, [
                'meta_title' => $page->getOriginal('meta_title'),
                'meta_description' => $page->getOriginal('meta_description'),
            ]);
        }
    }

    /**
     * Put a version back on the website. What it replaces is kept as a version too, so this can be undone.
     *
     * @param  array<string, mixed>|null  $content  null for the original website content
     */
    public static function putBack(Page $page, string $section, ?array $content): void
    {
        if ($section === self::SEO) {
            $page->fill([
                'meta_title' => $content['meta_title'] ?? null,
                'meta_description' => $content['meta_description'] ?? null,
            ])->save();

            return;
        }

        $sections = (array) ($page->content ?? []);
        unset($sections[$section]);

        if ($content !== null) {
            $sections[$section] = $content;
        }

        $page->content = $sections === [] ? null : $sections;
        $page->save();
    }

    /**
     * @param  array<string, mixed>|null  $content
     */
    private static function keep(Page $page, string $section, ?array $content): void
    {
        self::query()->create([
            'page_id' => $page->getKey(),
            'user_id' => auth()->id(),
            'section' => $section,
            'content' => $content,
        ]);

        $versions = self::query()->where('page_id', $page->getKey())->where('section', $section);
        $oldestKept = (clone $versions)->orderByDesc('id')->skip(self::KEEP - 1)->value('id');

        if ($oldestKept !== null) {
            $versions->where('id', '<', $oldestKept)->delete();
        }
    }

    /**
     * @return BelongsTo<Page, $this>
     */
    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    /**
     * Who made the change that replaced this version.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
