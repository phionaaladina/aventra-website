<?php

namespace App\Cms\Pages;

use App\Cms\Fields;
use App\Cms\PageBlueprint;

class SafarisPage extends PageBlueprint
{
    public function slug(): string
    {
        return 'safaris';
    }

    public function name(): string
    {
        return 'Safaris';
    }

    public function summary(): string
    {
        return 'Banner, Uganda safaris, regional safaris (Kenya, Rwanda) and closing box.';
    }

    public function routeName(): ?string
    {
        return 'safaris';
    }

    public function metaTitle(): string
    {
        return 'Safaris | Aventra International Agency';
    }

    public function metaDescription(): string
    {
        return 'Wildlife safaris in Uganda, Kenya and Rwanda, including Murchison Falls, Queen Elizabeth, Bwindi and the Masai Mara, arranged by Aventra.';
    }

    public function sections(): array
    {
        return [
            $this->section('hero', '1. Top banner', 'The photo banner with the page title.', Fields::pageHero()),
            $this->section('local', '2. Local safaris (Uganda)', 'One row per park, with photos on alternating sides. The round animal photos under them are edited in Site-wide settings.', [
                ...Fields::heading(intro: true),
                Fields::text('button', 'Button text on every safari', 'Opens the trip quote form.', required: true),
                Fields::cards('items', 'Safaris', 'Safari', [
                    Fields::text('name', 'Park or reserve', required: true),
                    Fields::text('location', 'Location', 'E.g. "Western Uganda".'),
                    Fields::paragraph('text', 'Short description', rows: 2),
                    Fields::focus(),
                    Fields::photo('image', 'alt', 'Main photo', legacyPosition: 'position'),
                    Fields::photo('inset', 'inset_alt', 'Small round photo (optional)', required: false),
                ], 'name'),
            ]),
            $this->section('regional', '3. Regional safaris', 'The dark cards for safaris outside Uganda, and the availability notes.', [
                ...Fields::heading(),
                Fields::cards('items', 'Safaris', 'Safari', [
                    Fields::text('name', 'Country', required: true),
                    Fields::text('subtitle', 'Place', 'The park or area, e.g. "Masai Mara". The card heading reads "Masai Mara, Kenya".'),
                    Fields::paragraph('text', 'Short description', rows: 2),
                    Fields::text('button', 'Button text', 'Opens the trip quote form.', required: true),
                    Fields::photo('image', 'alt', 'Photo'),
                ], 'name'),
                Fields::paragraph('note', 'Small print under the cards', rows: 2),
            ]),
            $this->section('cta', '4. Closing box', 'The call to action near the bottom of the page.', Fields::cta()),
        ];
    }

    public function defaults(): array
    {
        return [
            'hero' => [
                'title' => 'Safaris',
                'eyebrow' => 'Wildlife and wild places',
                'image' => 'images/lion2.webp',
                'alt' => 'Lion and lioness resting together on a rock',
                'position' => '60% 35%',
            ],
            'local' => [
                'eyebrow' => '',
                'title' => 'Local Safaris · Uganda',
                'intro' => 'Wildlife journeys through parks, reserves and forests in Uganda and beyond. Availability and pricing vary with the destination, season, number of travellers, accommodation and requested itinerary. Send us your preferred dates to check availability and receive a quotation.',
                'button' => 'Enquire About This Safari',
                'items' => [
                    ['name' => 'Murchison Falls National Park', 'location' => 'Northwestern Uganda', 'image' => 'images/murchison-falls-cascading-through-a-green-landscap.jpg', 'alt' => 'Murchison Falls cascading through a green landscape in Uganda', 'text' => 'River landscapes, wildlife and game drives.', 'inset' => 'images/girafee.jpg', 'inset_alt' => 'Rothschild’s giraffes standing together in green bush'],
                    ['name' => 'Queen Elizabeth National Park', 'location' => 'Western Uganda', 'image' => 'images/lioness-resting-on-a-tree-branch-in-western-uganda.jpg', 'alt' => 'Lioness resting on a tree branch in western Uganda', 'text' => 'Savannah wildlife and memorable landscapes.', 'inset' => 'images/hippo.jpg', 'inset_alt' => 'Hippo walking beside its calf at the water’s edge'],
                    ['name' => 'Bwindi Impenetrable National Park', 'location' => 'Southwestern Uganda', 'image' => 'images/gorilla.jpeg', 'position' => 'center 18%', 'alt' => 'A mother gorilla sitting on a log holding her baby close to her chest', 'text' => 'Forest scenery and gorilla trekking, subject to permits.', 'inset' => null, 'inset_alt' => null],
                    ['name' => 'Pian Upe Wildlife Reserve', 'location' => 'Northeastern Uganda', 'image' => 'images/zebra.jpg', 'alt' => 'Zebras grazing on green grassland with a young foal', 'text' => 'Open landscapes and wildlife in northeastern Uganda.', 'inset' => null, 'inset_alt' => null],
                ],
            ],
            'regional' => [
                'eyebrow' => 'East Africa and beyond',
                'title' => 'Regional Safaris',
                'items' => [
                    ['name' => 'Kenya', 'subtitle' => 'Masai Mara', 'image' => 'images/african-elephant-on-the-grasslands-of-the-masai-ma.jpg', 'alt' => 'African elephant on the grasslands of the Masai Mara, Kenya', 'text' => 'Savannah, wildlife viewing and game drives.', 'button' => 'Enquire About Masai Mara'],
                    ['name' => 'Rwanda', 'subtitle' => 'Rwanda Wildlife Safaris', 'image' => 'images/golden-monkey-in-a-lush-green-wildlife-habitat.jpg', 'alt' => 'Golden monkey in a lush green wildlife habitat', 'text' => 'Wildlife, forests and nature experiences.', 'button' => 'Enquire About Rwanda'],
                ],
                'note' => 'Dates, permits, accommodation and prices are confirmed for each proposal. An enquiry does not reserve a place.',
            ],
            'cta' => [
                'style' => 'cover',
                'image' => 'images/tiger.jpg',
                'position' => '60% 30%',
                'title' => 'Ready for your next wildlife adventure?',
                'text' => 'Tell us the parks and animals you would love to see, your dates and group size, and we will put together a safari quotation for you.',
                'button' => 'Plan My Safari',
                'interest' => 'Safaris',
                'show_faq_link' => true,
            ],
        ];
    }
}
