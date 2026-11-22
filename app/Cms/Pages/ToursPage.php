<?php

namespace App\Cms\Pages;

use App\Cms\Fields;
use App\Cms\PageBlueprint;

class ToursPage extends PageBlueprint
{
    public function slug(): string
    {
        return 'tours';
    }

    public function name(): string
    {
        return 'Tour Packages';
    }

    public function summary(): string
    {
        return 'Banner, holiday destinations, "more places" banner, cultural and pilgrimage trips, and closing box.';
    }

    public function routeName(): ?string
    {
        return 'tours';
    }

    public function metaTitle(): string
    {
        return 'Tour Packages | Aventra International Agency';
    }

    public function metaDescription(): string
    {
        return 'Holiday tour packages to Zanzibar, Dubai, the Maldives, Seychelles, Thailand, Egypt, Mauritius, Georgia and more, arranged by Aventra in Kampala.';
    }

    public function sections(): array
    {
        return [
            $this->section('hero', '1. Top banner', 'The photo banner with the page title.', Fields::pageHero()),
            $this->section('holidays', '2. Holiday packages', 'The grid of destination cards. Each card has an "Enquire" button that opens the trip quote form.', [
                ...Fields::heading(intro: true),
                Fields::cards('items', 'Destinations', 'Destination', [
                    Fields::text('name', 'Destination', required: true),
                    Fields::text('button', 'Button text (optional)', 'Leave empty to show "Enquire About [destination]".'),
                    Fields::paragraph('text', 'Short description', rows: 2),
                    Fields::photo('image', 'alt', 'Photo'),
                ], 'name'),
            ]),
            $this->section('explore', '3. "More places to explore" banner', 'The bright banner under the destination cards.', [
                Fields::text('eyebrow', 'Small line above the heading'),
                Fields::text('title', 'Heading', required: true),
                Fields::paragraph('text', 'Text'),
                Fields::text('button', 'Button text', 'Opens the trip quote form.', required: true),
            ]),
            $this->section('cultural', '4. Cultural, historical and sightseeing', 'Pilgrimages and heritage trips, one row each. The availability notes under them are edited in Site-wide settings.', [
                ...Fields::heading(),
                Fields::cards('items', 'Trips', 'Trip', [
                    Fields::text('name', 'Place', required: true),
                    Fields::text('location', 'Location', 'E.g. "Kampala, Uganda".'),
                    Fields::paragraph('text', 'Short description', rows: 2),
                    Fields::text('button', 'Button text', 'Opens the trip quote form.', required: true),
                    Fields::photo('image', 'alt', 'Photo'),
                ], 'name'),
            ]),
            $this->section('cta', '5. Closing box', 'The call to action near the bottom of the page.', Fields::cta()),
        ];
    }

    public function defaults(): array
    {
        return [
            'hero' => [
                'title' => 'Tour Packages',
                'eyebrow' => 'Holidays shaped around you',
                'image' => 'images/thailand.jpg',
                'alt' => 'Wooden longtail boat on a white-sand beach below limestone cliffs in Thailand',
                'position' => 'center 52%',
            ],
            'holidays' => [
                'eyebrow' => 'See more of the world',
                'title' => 'Holiday Packages',
                'intro' => 'These destinations are examples, not a complete list. Select a destination and your travel dates to enquire about availability and pricing, or ask about a tailored journey anywhere in the world. Costs depend on your dates, number of travellers and requested itinerary.',
                'items' => [
                    ['name' => 'Zanzibar', 'image' => 'images/zanzibar-coast-with-turquoise-water-white-sand-and.jpg', 'alt' => 'Zanzibar coast with turquoise water, white sand and palms', 'text' => 'Beaches, coastal scenery and local culture, shaped around your preferred dates.'],
                    ['name' => 'Uganda Holidays', 'image' => 'images/Uganda-Equator-1.jpg', 'alt' => 'The Uganda Equator monument ring marking the line between north and south', 'text' => 'Local leisure, sightseeing and scenic getaways across Uganda.'],
                    ['name' => 'Dubai', 'image' => 'images/dubai-skyline-illuminated-at-night.jpg', 'alt' => 'Dubai skyline illuminated at night', 'text' => 'City sights, shopping and leisure with an itinerary tailored to you.'],
                    ['name' => 'Maldives', 'image' => 'images/overwater-bungalows-above-clear-blue-water-in-the-.jpg', 'alt' => 'Overwater bungalows above clear blue water in the Maldives', 'text' => 'An island escape suited to your dates and accommodation preferences.'],
                    ['name' => 'Seychelles', 'image' => 'images/seychelles-beach-with-granite-rocks-and-turquoise-.jpg', 'alt' => 'Seychelles beach with granite rocks and turquoise sea', 'text' => 'Discover island landscapes and request a trip designed around your plans.'],
                    ['name' => 'Thailand', 'image' => 'images/thailand.jpg', 'alt' => 'Wooden longtail boat on a white-sand beach below limestone cliffs in Thailand', 'text' => 'Ask about a journey combining the places and experiences you prefer.'],
                    ['name' => 'Egypt', 'image' => 'images/visitors-near-the-pyramids-of-giza-in-egypt.jpg', 'alt' => 'Visitors near the Pyramids of Giza in Egypt', 'text' => 'Explore historic sights through a proposal matched to your travel dates.'],
                    ['name' => 'Mauritius', 'image' => 'images/mauritius-beach-with-palms-and-clear-ocean.jpg', 'alt' => 'Mauritius beach with palms and clear ocean', 'text' => 'Plan an island getaway based on your group and preferred accommodation.'],
                    ['name' => 'Georgia', 'image' => 'images/historic-architecture-and-hillside-views-in-tbilis.jpg', 'alt' => 'Historic architecture and hillside views in Tbilisi, Georgia', 'text' => 'Discover a destination with a journey planned around your interests.'],
                ],
            ],
            'explore' => [
                'eyebrow' => 'Don’t see your destination?',
                'title' => 'More places to explore',
                'text' => 'These are just examples. Tell us any country or city you have in mind and we will plan the journey around you.',
                'button' => 'Enquire About a Holiday',
            ],
            'cultural' => [
                'eyebrow' => 'Faith and heritage',
                'title' => 'Cultural, Historical and Sightseeing Experiences',
                'items' => [
                    ['name' => 'Namugongo Martyrs Shrine', 'location' => 'Kampala, Uganda', 'image' => 'images/uganda-martyrs-basilica-namugongo.jpg', 'alt' => 'The Basilica of the Uganda Martyrs at Namugongo', 'text' => 'Pilgrimages and Ugandan heritage sightseeing.', 'button' => 'Enquire About Namugongo'],
                    ['name' => 'Mecca and Medina', 'location' => 'Saudi Arabia', 'image' => 'images/kaaba-surrounded-by-pilgrims-in-mecca.jpg', 'alt' => 'The Grand Mosque and clock tower in Mecca', 'text' => 'Ask about Hajj and Umrah arrangements.', 'button' => 'Enquire About Pilgrimages'],
                    ['name' => 'Jerusalem and Bethlehem', 'location' => 'The Holy Land', 'image' => 'images/dome-of-the-rock-in-jerusalem.jpg', 'alt' => 'The Dome of the Rock above the Old City of Jerusalem', 'text' => 'Enquire about Holy Land visits.', 'button' => 'Enquire About Holy Land Tours'],
                ],
            ],
            'cta' => [
                'style' => 'cover',
                'image' => 'images/maldives-aerial.jpg',
                'position' => '50% 62%',
                'credit' => 'Photo: Matheenfaiz, CC BY-SA 4.0',
                'title' => 'Ready for your next holiday?',
                'text' => 'Share your dream destination, travel dates and group size, and we will send you a tailored holiday quotation.',
                'button' => 'Plan My Holiday',
                'interest' => 'Tour Packages',
                'show_faq_link' => true,
            ],
        ];
    }
}
