<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const LONG = ['name' => 'Tanzania', 'subtitle' => 'Serengeti National Park, Tanzania.', 'text' => 'Golden plains, lions, elephants and the Great Wildebeest Migration.'];

    private const SHORT = ['name' => 'Serengeti National Park', 'subtitle' => null, 'text' => 'Tanzania’s golden plains, lions and the Great Wildebeest Migration.'];

    /**
     * Shorten the Serengeti card's heading to one line and name the country in its description instead.
     */
    public function up(): void
    {
        $this->rename(self::LONG, self::SHORT);
    }

    /**
     * Put the longer heading back.
     */
    public function down(): void
    {
        $this->rename(self::SHORT, self::LONG);
    }

    /**
     * Only a card that still has the old heading changes, and its description only when the client has not rewritten it.
     *
     * @param  array{name: string, subtitle: string|null, text: string}  $from
     * @param  array{name: string, subtitle: string|null, text: string}  $to
     */
    private function rename(array $from, array $to): void
    {
        $page = Page::query()->where('slug', 'safaris')->first();
        $content = $page?->content;

        if (! is_array($content) || ! is_array($content['regional']['items'] ?? null)) {
            return;
        }

        foreach ($content['regional']['items'] as $key => $safari) {
            if (($safari['name'] ?? null) !== $from['name'] || rtrim(trim((string) ($safari['subtitle'] ?? '')), '.') !== rtrim((string) $from['subtitle'], '.')) {
                continue;
            }

            $content['regional']['items'][$key]['name'] = $to['name'];
            $content['regional']['items'][$key]['subtitle'] = $to['subtitle'];

            if (trim((string) ($safari['text'] ?? '')) === $from['text']) {
                $content['regional']['items'][$key]['text'] = $to['text'];
            }
        }

        $page->content = $content;
        $page->save();
    }
};
