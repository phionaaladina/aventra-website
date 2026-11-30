<?php

namespace App\Cms;

use App\Models\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * The Paid Hospitality Internship programmes (edited under Paid Hospitality Internships → Programmes), each with the
 * slug used in its page address, e.g. /paid-hospitality-internships/france.
 */
class Internships
{
    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function programmes(): Collection
    {
        return collect(Page::forSlug('internships')->items('programmes', 'items'))
            ->filter(fn (array $programme): bool => filled($programme['country'] ?? null))
            ->map(fn (array $programme): array => array_merge($programme, [
                'slug' => filled($programme['slug'] ?? null) ? $programme['slug'] : Str::slug($programme['country']),
            ]))
            ->values();
    }

    /**
     * One programme by its slug, or null when there is none.
     *
     * @return array<string, mixed>|null
     */
    public static function find(string $slug): ?array
    {
        return self::programmes()->firstWhere('slug', $slug);
    }

    /**
     * A programme's key facts split into label and value ("Age: 18–29 years" → Age, 18–29 years).
     *
     * @param  array<string, mixed>  $programme
     * @return list<array{label: string, value: string}>
     */
    public static function facts(array $programme): array
    {
        return collect($programme['facts'] ?? [])
            ->filter(fn (mixed $fact): bool => filled($fact))
            ->map(fn (string $fact): array => str_contains($fact, ':')
                ? ['label' => trim(Str::before($fact, ':')), 'value' => trim(Str::after($fact, ':'))]
                : ['label' => '', 'value' => trim($fact)])
            ->values()
            ->all();
    }
}
