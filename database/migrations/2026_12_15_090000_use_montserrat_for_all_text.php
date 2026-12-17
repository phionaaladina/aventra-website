<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Use Montserrat for all text, and the brighter yellow in the home banner, where the fonts and colours were saved
     * in the admin (unsaved settings already use the new defaults). Both can still be changed there afterwards.
     */
    public function up(): void
    {
        $this->restyle(headingFont: 'montserrat', bodyFont: 'montserrat', oldHighlight: '#f0b545', newHighlight: '#ffc400');
    }

    /**
     * Put the Manrope headings, DM Sans paragraphs and softer yellow back.
     */
    public function down(): void
    {
        $this->restyle(headingFont: 'manrope', bodyFont: 'dm-sans', oldHighlight: '#ffc400', newHighlight: '#f0b545');
    }

    /**
     * The highlight colour is only replaced when it is still the old standard one, not one picked by the client.
     */
    private function restyle(string $headingFont, string $bodyFont, string $oldHighlight, string $newHighlight): void
    {
        $site = Page::query()->where('slug', Page::SITE)->first();
        $content = $site?->content;

        if (! is_array($content) || ! is_array($content['theme'] ?? null)) {
            return;
        }

        $content['theme']['heading_font'] = $headingFont;
        $content['theme']['body_font'] = $bodyFont;

        if (strtolower((string) ($content['theme']['hero_highlight_colour'] ?? '')) === $oldHighlight) {
            $content['theme']['hero_highlight_colour'] = $newHighlight;
        }

        $site->content = $content;
        $site->save();
    }
};
