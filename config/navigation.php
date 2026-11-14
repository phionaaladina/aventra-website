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
            ['route' => 'services', 'anchor' => 'air-ticketing', 'title' => 'Air Ticketing', 'description' => 'Flights, reservations and changes'],
            ['route' => 'services', 'anchor' => 'visas', 'title' => 'Visa Assistance', 'description' => 'Documentation and application support'],
            ['route' => 'services', 'anchor' => 'hotels', 'title' => 'Hotels & Accommodation', 'description' => 'Hotel bookings for your stay abroad'],
            ['route' => 'services', 'anchor' => 'airport-transfers', 'title' => 'Airport Transfers', 'description' => 'Pick-ups, drop-offs and hotel transport'],
            ['route' => 'services', 'anchor' => 'insurance', 'title' => 'Travel Insurance', 'description' => 'Cover for your journey abroad'],
            ['route' => 'services', 'anchor' => 'agriculture', 'title' => 'Agriculture Internships', 'description' => 'Paid farm internships in Europe'],
            ['route' => 'services', 'anchor' => 'careers', 'title' => 'International Careers', 'description' => 'Work opportunities across six sectors'],
        ]],
        ['route' => 'tours', 'label' => 'Tour Packages'],
        ['route' => 'safaris', 'label' => 'Safaris'],
        ['route' => 'study-abroad', 'label' => 'Study Abroad', 'children' => [
            ['route' => 'study-abroad', 'anchor' => 'study', 'title' => 'Study Abroad', 'description' => 'Admissions, scholarships and visa guidance'],
            ['route' => 'study-abroad', 'anchor' => 'china-scholarships', 'title' => 'China Scholarships', 'description' => 'Ongoing opportunities with no fixed deadline'],
            ['route' => 'study-abroad', 'anchor' => 'ielts', 'title' => 'IELTS', 'description' => 'Coaching and test scheduling support'],
        ]],
        ['route' => 'about', 'label' => 'About Us'],
        ['route' => 'contact', 'label' => 'Contact'],
    ],

    /*
    | Company email addresses shown in the footer and on the contact page.
    */
    'emails' => [
        'info@aventraug.com' => 'General enquiries',
        'sales@aventraug.com' => 'Sales enquiries',
        'christine@aventraug.com' => 'Christine',
    ],
];
