<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * The saved description of each regional safari and the shorter one that leaves more of its photo visible.
     *
     * @var array<string, array{old: string, new: string}>
     */
    private const DESCRIPTIONS = [
        'Kenya' => [
            'old' => 'Discover Kenya’s iconic savannah landscapes, extraordinary wildlife and the spectacular Great Wildebeest Migration in one of Africa’s most celebrated safari destinations.',
            'new' => 'Iconic savannah, big cats and the Great Wildebeest Migration.',
        ],
        'Rwanda' => [
            'old' => 'Discover Rwanda’s remarkable natural beauty, from its lush green landscapes and extraordinary wildlife to unforgettable encounters in the heart of its forests.',
            'new' => 'Lush green landscapes, rare wildlife and unforgettable forest encounters.',
        ],
        'Tanzania' => [
            'old' => '',
            'new' => 'Golden plains, lions, elephants and the Great Wildebeest Migration.',
        ],
    ];

    /**
     * Only a description that is still the old one is replaced, never one the client has rewritten since.
     */
    public function up(): void
    {
        $this->replaceDescriptions('old', 'new');
    }

    /**
     * Put the longer descriptions back.
     */
    public function down(): void
    {
        $this->replaceDescriptions('new', 'old');
    }

    private function replaceDescriptions(string $from, string $to): void
    {
        $page = Page::query()->where('slug', 'safaris')->first();
        $content = $page?->content;

        if (! is_array($content) || ! is_array($content['regional']['items'] ?? null)) {
            return;
        }

        foreach ($content['regional']['items'] as $key => $safari) {
            $description = self::DESCRIPTIONS[$safari['name'] ?? ''] ?? null;

            if ($description !== null && trim((string) ($safari['text'] ?? '')) === $description[$from]) {
                $content['regional']['items'][$key]['text'] = $description[$to];
            }
        }

        $page->content = $content;
        $page->save();
    }
};
