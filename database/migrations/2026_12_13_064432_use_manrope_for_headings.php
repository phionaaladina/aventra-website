<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Switch the section headings from the old Fraunces serif to Manrope Bold where the fonts were saved in the admin
     * (unsaved settings already use the new defaults).
     */
    public function up(): void
    {
        $this->switchHeadingFont(from: ['fraunces', '600'], to: ['manrope', '700']);
    }

    /**
     * Put the Fraunces headings back.
     */
    public function down(): void
    {
        $this->switchHeadingFont(from: ['manrope', '700'], to: ['fraunces', '600']);
    }

    /**
     * @param  array{0: string, 1: string}  $from  The font and weight to replace.
     * @param  array{0: string, 1: string}  $to  The font and weight to use instead.
     */
    private function switchHeadingFont(array $from, array $to): void
    {
        $site = Page::query()->where('slug', Page::SITE)->first();
        $content = $site?->content;

        if (! is_array($content) || ($content['theme']['heading_font'] ?? null) !== $from[0]) {
            return;
        }

        $content['theme']['heading_font'] = $to[0];

        if (($content['theme']['heading_weight'] ?? null) === $from[1]) {
            $content['theme']['heading_weight'] = $to[1];
        }

        $site->content = $content;
        $site->save();
    }
};
