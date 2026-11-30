<?php

namespace App\Cms;

use App\Cms\Pages\AboutPage;
use App\Cms\Pages\ContactPage;
use App\Cms\Pages\FaqsPage;
use App\Cms\Pages\HomePage;
use App\Cms\Pages\InternshipsPage;
use App\Cms\Pages\SafarisPage;
use App\Cms\Pages\ServicesPage;
use App\Cms\Pages\SiteSettings;
use App\Cms\Pages\StudyAbroadPage;
use App\Cms\Pages\ToursPage;
use InvalidArgumentException;

/**
 * Every editable page, in the order the dashboard lists them.
 */
class Blueprints
{
    /**
     * @var list<class-string<PageBlueprint>>
     */
    public const PAGES = [
        HomePage::class,
        AboutPage::class,
        ServicesPage::class,
        ToursPage::class,
        SafarisPage::class,
        StudyAbroadPage::class,
        InternshipsPage::class,
        FaqsPage::class,
        ContactPage::class,
        SiteSettings::class,
    ];

    /**
     * @return array<string, PageBlueprint>
     */
    public static function all(): array
    {
        return once(fn () => collect(self::PAGES)
            ->map(fn (string $class) => new $class)
            ->keyBy(fn (PageBlueprint $blueprint) => $blueprint->slug())
            ->all());
    }

    public static function for(?string $slug): PageBlueprint
    {
        return self::all()[$slug] ?? throw new InvalidArgumentException("No page blueprint for [{$slug}].");
    }
}
