<?php

/*
|--------------------------------------------------------------------------
| Site navigation
|--------------------------------------------------------------------------
|
| 'main' is the header menu, in order. An item with 'children' gets a
| dropdown; each child links to an anchor on a page.
|
*/

return [
    'main' => [
        ['route' => 'home', 'label' => 'Home'],
        ['route' => 'services', 'label' => 'Our Services', 'children' => [
            ['route' => 'services', 'anchor' => 'air-ticketing', 'title' => 'Air Ticketing'],
            ['route' => 'services', 'anchor' => 'visas', 'title' => 'Visa Application Assistance'],
            ['route' => 'services', 'anchor' => 'tour-packages', 'title' => 'Tour Packages'],
            ['route' => 'services', 'anchor' => 'safaris', 'title' => 'Safaris'],
            ['route' => 'services', 'anchor' => 'hotels', 'title' => 'Hotel Bookings'],
            ['route' => 'services', 'anchor' => 'airport-transfers', 'title' => 'Airport Transfers'],
        ]],
        ['route' => 'tours', 'label' => 'Tour Packages'],
        ['route' => 'safaris', 'label' => 'Safaris', 'children' => [
            ['route' => 'safaris', 'anchor' => 'safaris', 'title' => 'Local Safaris'],
            ['route' => 'safaris', 'anchor' => 'regional-safaris', 'title' => 'Regional Safaris'],
        ]],
        ['route' => 'study-abroad', 'label' => 'Study Abroad', 'children' => [
            ['route' => 'study-abroad', 'anchor' => 'ielts', 'title' => 'IELTS'],
            ['route' => 'study-abroad', 'anchor' => 'study', 'title' => 'Study Abroad'],
            ['route' => 'study-abroad', 'anchor' => 'china-scholarships', 'title' => 'China Scholarships'],
            ['route' => 'study-abroad', 'anchor' => 'uk-scholarships', 'title' => 'UK Partial Scholarships'],
            ['route' => 'study-abroad', 'anchor' => 'scholarships-ielts', 'title' => 'Other Scholarships'],
        ]],
        ['route' => 'internships', 'label' => 'Paid Hospitality Internships', 'children' => [
            ['route' => 'internships.show', 'params' => ['programme' => 'france'], 'title' => 'France'],
            ['route' => 'internships.show', 'params' => ['programme' => 'hong-kong'], 'title' => 'Hong Kong'],
            ['route' => 'internships.show', 'params' => ['programme' => 'thailand'], 'title' => 'Thailand'],
            ['route' => 'internships.show', 'params' => ['programme' => 'other-seasonal-opportunities'], 'title' => 'Other Seasonal Opportunities'],
        ]],
        ['route' => 'about', 'label' => 'About Us'],
        ['route' => 'contact', 'label' => 'Contact'],
    ],
];
