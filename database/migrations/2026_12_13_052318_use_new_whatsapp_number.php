<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const OLD_NUMBER = '256786306670';

    private const NEW_NUMBER = '256732971247';

    private const OLD_FAQ_TEXT = 'or call or WhatsApp +256 786 306 670.';

    private const NEW_FAQ_TEXT = 'call +256 786 306 670, or WhatsApp +256 732 971 247.';

    /**
     * Point every WhatsApp button at the new number, and update the FAQ answer that quotes it, where they were saved
     * in the admin (unsaved pages already show the new defaults).
     */
    public function up(): void
    {
        $this->switchNumbers(self::NEW_NUMBER, self::OLD_FAQ_TEXT, self::NEW_FAQ_TEXT);
    }

    /**
     * Put the previous number back.
     */
    public function down(): void
    {
        $this->switchNumbers(self::OLD_NUMBER, self::NEW_FAQ_TEXT, self::OLD_FAQ_TEXT);
    }

    private function switchNumbers(string $whatsapp, string $faqFrom, string $faqTo): void
    {
        $site = Page::query()->where('slug', Page::SITE)->first();
        $content = $site?->content;

        if (is_array($content) && isset($content['contact']['whatsapp'])) {
            $content['contact']['whatsapp'] = $whatsapp;
            $site->content = $content;
            $site->save();
        }

        $faqs = Page::query()->where('slug', 'faqs')->first();
        $items = $faqs?->content['faqs']['items'] ?? null;

        if (is_array($items)) {
            $content = $faqs->content;
            $content['faqs']['items'] = array_map(function (mixed $item) use ($faqFrom, $faqTo): mixed {
                if (is_array($item) && is_string($item['answer'] ?? null)) {
                    $item['answer'] = str_replace($faqFrom, $faqTo, $item['answer']);
                }

                return $item;
            }, $items);
            $faqs->content = $content;
            $faqs->save();
        }
    }
};
