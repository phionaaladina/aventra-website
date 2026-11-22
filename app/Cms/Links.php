<?php

namespace App\Cms;

/**
 * Places on the site a button can link to. Stored as "route" or "route#anchor".
 */
class Links
{
    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            'home' => 'Home page',
            'services' => 'Our Services page',
            'services#air-ticketing' => 'Our Services → Air Ticketing',
            'services#visas' => 'Our Services → Visa Assistance',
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
            'study-abroad#ielts' => 'Study Abroad → IELTS',
            'study-abroad#work-programmes' => 'Study Abroad → Internships Abroad',
            'study-abroad#hospitality' => 'Study Abroad → Hospitality Internships',
            'study-abroad#agriculture' => 'Study Abroad → Agriculture Internships',
            'study-abroad#careers' => 'Study Abroad → Careers Abroad',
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

        [$route, $anchor] = array_pad(explode('#', $link, 2), 2, null);

        if (! array_key_exists($route, self::options())) {
            return route('home');
        }

        return route($route).($anchor ? '#'.$anchor : '');
    }
}
