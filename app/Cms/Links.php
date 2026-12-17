<?php

namespace App\Cms;

/**
 * Places on the site a button can link to. Stored as "route", "route#anchor" or a full web address.
 */
class Links
{
    /**
     * Addresses outside the list of pages that a button may go to.
     */
    public const ADDRESS = '/^(https?:\/\/|mailto:|tel:)\S+$/i';

    /**
     * How a link to one internship programme's page is stored, followed by its slug.
     */
    private const PROGRAMME = 'internships/';

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            ...self::pages(),
            ...Internships::programmes()
                ->mapWithKeys(fn (array $programme): array => [self::PROGRAMME.$programme['slug'] => "Internships → {$programme['country']}"])
                ->all(),
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function pages(): array
    {
        return [
            'home' => 'Home page',
            'services' => 'Our Services page',
            'services#air-ticketing' => 'Our Services → Air Ticketing',
            'services#visas' => 'Our Services → Visa Assistance',
            'services#tour-packages' => 'Our Services → Tour Packages',
            'services#safaris' => 'Our Services → Safaris',
            'services#hotels' => 'Our Services → Hotels',
            'services#airport-transfers' => 'Our Services → Airport Transfers',
            'tours' => 'Tour Packages page',
            'tours#holidays' => 'Tour Packages → Holiday Packages',
            'tours#cultural' => 'Tour Packages → Cultural Experiences',
            'safaris' => 'Safaris page',
            'safaris#safaris' => 'Safaris → Local Safaris',
            'safaris#regional-safaris' => 'Safaris → Regional Safaris',
            'study-abroad' => 'Study Abroad page',
            'study-abroad#study' => 'Study Abroad → Study Abroad',
            'study-abroad#china-scholarships' => 'Study Abroad → China Scholarships',
            'study-abroad#uk-scholarships' => 'Study Abroad → UK Partial Scholarships',
            'study-abroad#ielts' => 'Study Abroad → IELTS',
            'study-abroad#scholarships-ielts' => 'Study Abroad → Other Scholarships',
            'study-abroad#work-programmes' => 'Study Abroad → Internships Abroad',
            'study-abroad#hospitality' => 'Study Abroad → Hospitality Internships',
            'internships' => 'Paid Hospitality Internships page',
            'about' => 'About Us page',
            'faqs' => 'FAQs page',
            'contact' => 'Contact page',
        ];
    }

    /**
     * Turn a stored link into a URL. Full web addresses are returned unchanged.
     */
    public static function url(?string $link): string
    {
        if (blank($link)) {
            return route('home');
        }

        if (preg_match('/^(https?:|mailto:|tel:|#)/', $link)) {
            return $link;
        }

        if (str_starts_with($link, self::PROGRAMME)) {
            $slug = substr($link, strlen(self::PROGRAMME));

            return Internships::find($slug) ? route('internships.show', $slug) : route('internships');
        }

        [$route, $anchor] = array_pad(explode('#', $link, 2), 2, null);

        if (! array_key_exists($route, self::pages())) {
            return route('home');
        }

        return route($route).($anchor ? '#'.$anchor : '');
    }

    /**
     * Whether a stored link is the page being viewed. A link to one part of a page never counts.
     */
    public static function isCurrent(?string $link): bool
    {
        return filled($link)
            && ! str_contains($link, '#')
            && array_key_exists($link, self::pages())
            && request()->routeIs($link, $link.'.*');
    }
}
