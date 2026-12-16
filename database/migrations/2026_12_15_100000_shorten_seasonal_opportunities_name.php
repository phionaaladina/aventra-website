<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const PROGRAMME_SLUG = 'other-seasonal-opportunities';

    /**
     * Shorten the saved programme name so it fits on one line of its card. The page address stays the same.
     */
    public function up(): void
    {
        $this->rename('Other Seasonal Opportunities', 'Seasonal Opportunities');
    }

    /**
     * Put the longer name back.
     */
    public function down(): void
    {
        $this->rename('Seasonal Opportunities', 'Other Seasonal Opportunities');
    }

    private function rename(string $from, string $to): void
    {
        $page = Page::query()->where('slug', 'internships')->first();
        $content = $page?->content;

        if (! is_array($content) || ! is_array($content['programmes']['items'] ?? null)) {
            return;
        }

        foreach ($content['programmes']['items'] as $key => $programme) {
            if (trim((string) ($programme['country'] ?? '')) !== $from) {
                continue;
            }

            $content['programmes']['items'][$key]['country'] = $to;

            // Without a saved slug the address comes from the name, so it is fixed here to keep old links working
            if (blank($programme['slug'] ?? null)) {
                $content['programmes']['items'][$key]['slug'] = self::PROGRAMME_SLUG;
            }
        }

        $page->content = $content;
        $page->save();
    }
};
