<?php

namespace App\Cms\Pages;

use App\Cms\Enquiries;
use App\Cms\Fields;
use App\Cms\PageBlueprint;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;

class ServicesPage extends PageBlueprint
{
    public function slug(): string
    {
        return 'services';
    }

    public function name(): string
    {
        return 'Our Services';
    }

    public function summary(): string
    {
        return 'Banner, each travel service (flights, visas, hotels, transfers, tours, safaris) and closing box.';
    }

    public function routeName(): ?string
    {
        return 'services';
    }

    public function metaTitle(): string
    {
        return 'Our Services | Aventra International Agency';
    }

    public function metaDescription(): string
    {
        return 'Air ticketing, visa application assistance, hotel bookings, airport transfers, tour packages and safaris from Aventra in Kampala, Uganda.';
    }

    public function sections(): array
    {
        return [
            $this->section('hero', '1. Top banner', 'The photo banner with the page title.', Fields::pageHero()),
            $this->section('services', '2. Services', 'One row per service, with photos on alternating sides. The buttons at the top of the page jump to each one.', [
                Fields::cards('items', 'Services', 'Service', [
                    Fields::keep('anchor'),
                    Fields::text('title', 'Service name', required: true),
                    Fields::text('label', 'Small line above the name', 'E.g. "One-way, return and multi-city".'),
                    Fields::paragraph('text', 'Description'),
                    Fields::paragraph('note', 'Notice (optional)', 'A small notice with an "i" icon under the description.', rows: 2),
                    Fields::photo('image', 'alt', 'Main photo'),
                    Fields::video('video', 'Main video (optional)')
                        ->helperText('Plays in place of the main photo while this row is on screen; the main photo shows while it loads. A wide (landscape) MP4 works best, short and without sound.')
                        ->columnSpanFull(),
                    Fields::adjust('video', video: true),
                    Fields::photo('inset', 'inset_alt', 'Small round photo (optional)', required: false),
                    Fields::photo('swap', 'swap_alt', 'Second main photo (optional, fades in and out)', required: false),
                    Fields::cards('slideshow', 'More main photos (optional slideshow)', 'Photo', [
                        Fields::image('image', 'Photo', required: true),
                        Fields::alt('alt'),
                        Fields::adjust('image'),
                    ], titleKey: 'alt')
                        ->helperText('These fade in one after another after the main photo, every few seconds, then start again.'),
                    Fields::text('button', 'Button text', required: true),
                    Select::make('action')
                        ->label('Button does')
                        ->options(['enquiry' => 'Opens an enquiry form', 'link' => 'Goes to a page'])
                        ->required()
                        ->live(),
                    Select::make('enquiry')
                        ->label('Which form')
                        ->options(Enquiries::forms())
                        ->required()
                        ->visible(fn (Get $get): bool => $get('action') === 'enquiry'),
                    Fields::text('interest', 'Enquiry subject', 'The subject your team sees on the enquiry, e.g. "Air Ticketing".')
                        ->visible(fn (Get $get): bool => $get('action') === 'enquiry'),
                    Fields::link('link')
                        ->visible(fn (Get $get): bool => $get('action') === 'link'),
                ]),
            ]),
            $this->section('cta', '3. Closing box', 'The call to action near the bottom of the page. (The airline logos above it are edited in Site-wide settings.)', Fields::cta()),
        ];
    }

    public function defaults(): array
    {
        return [
            'hero' => [
                'title' => 'Our Services',
                'eyebrow' => 'Practical support for every journey',
                'image' => 'images/travel.jpg',
                'alt' => 'Blue suitcase with passport and tickets beside an aircraft and world landmarks',
                'position' => '85% 40%',
                'text' => 'dark',
            ],
            'services' => [
                'items' => [
                    [
                        'anchor' => 'air-ticketing', 'title' => 'Air Ticketing',
                        'image' => 'images/airticket-web.jpg', 'alt' => 'Air tickets tucked in a passport beside a model plane and a globe',
                        'inset' => 'images/airticket2-web.jpg', 'inset_alt' => 'Smiling travel agent at his desk handing over an air ticket',
                        'text' => 'Domestic and international flight bookings for individuals, families, groups and corporate travellers. Whether travelling one way, return or on a multi city itinerary, we handle flight reservations, ticket re-issues, cancellations and other travel arrangements with 24/7 customer support.',
                        'button' => 'Enquire About Air Tickets', 'action' => 'enquiry', 'enquiry' => 'flight', 'interest' => 'Air Ticketing',
                    ],
                    [
                        'anchor' => 'visas', 'title' => 'Visa Application Assistance',
                        'image' => 'images/open-passport-with-travel-stamps.jpg', 'alt' => 'Open passport with travel stamps',
                        'inset' => 'images/couple.jpg', 'inset_alt' => 'Happy couple holding up their passports beside a suitcase at an airport',
                        'text' => 'We provide professional visa application assistance for individuals travelling for tourism, business, studies and other purposes. Our team guides clients through the application process, from understanding requirements to preparing the necessary documentation. We handle visa applications for the USA, Canada, UK, Schengen countries, UAE, various African countries and other destinations worldwide, making the process simpler and more convenient.',
                        'note' => 'Advisory support only. Visa decisions rest with the embassy and approval is not guaranteed.',
                        'button' => 'Enquire About Visa Assistance', 'action' => 'enquiry', 'enquiry' => 'visa', 'interest' => 'Visa Application Assistance',
                    ],
                    [
                        'anchor' => 'tour-packages', 'title' => 'Tour Packages',
                        'image' => 'images/tour1.jpg', 'alt' => 'Colourful hot-air balloons rising over the valleys of Cappadocia at sunrise',
                        'slideshow' => [
                            ['image' => 'images/tour2.jpg', 'alt' => 'White houses and blue domes on the cliffs of Santorini at sunset'],
                            ['image' => 'images/tour3.jpg', 'alt' => 'Overwater bungalows above a turquoise lagoon and coral reef'],
                            ['image' => 'images/tour4.jpg', 'alt' => 'Burj Khalifa and the Dubai skyline reflected in a fountain lake'],
                            ['image' => 'images/tour5.jpg', 'alt' => 'Couple by the River Seine with the Eiffel Tower in Paris behind them'],
                        ],
                        'text' => 'Discover a variety of affordable local and international tour packages, including holidays, honeymoons, sightseeing tours, pilgrimages and cultural experiences. From destination selection and travel arrangements to accommodation and activities, each package is designed to make exploring new places easier and more enjoyable. Whether travelling individually, as a couple, with family or in a group, there are experiences to suit different interests and travel preferences.',
                        'button' => 'Explore Tour Packages', 'action' => 'link', 'link' => 'tours',
                    ],
                    [
                        'anchor' => 'safaris', 'title' => 'Safaris',
                        'image' => 'images/safari-vehicles-crossing-an-african-savanna.jpg', 'alt' => 'Safari vehicles crossing an African savanna',
                        'inset' => 'images/lion.jpg', 'inset_alt' => 'Lion resting on the grass beside its cub',
                        'text' => 'Experience wildlife safaris across East Africa, including Uganda, Kenya, Tanzania, Rwanda and other destinations across Africa. Our safari trips feature guided game drives through national parks and game reserves, opportunities to see elephants, lions, giraffes and other wildlife, as well as activities such as gorilla trekking and chimpanzee tracking. Packages also include accommodation, park visits and other safari activities.',
                        'button' => 'Explore Wildlife Safaris', 'action' => 'link', 'link' => 'safaris',
                    ],
                    [
                        'anchor' => 'hotels', 'title' => 'Hotel Bookings & Accommodation',
                        'image' => 'images/hosp3.jpeg', 'alt' => 'Hotel twin room with warm wood panelling, framed leaf prints and blue accents',
                        'slideshow' => [
                            ['image' => 'images/hosp4-web.jpeg', 'alt' => 'Hotel bedroom with a king bed and a window overlooking the city at dusk'],
                            ['image' => 'images/hosp1.jpeg', 'alt' => 'Calm twin bedroom with sage-green headboards and soft ambient lighting'],
                            ['image' => 'images/hosp2.jpeg', 'alt' => 'Elegant hotel room with two beds, crisp white linen and soft wall lighting'],
                        ],
                        'text' => 'We arrange hotel bookings and accommodation for individuals, families, groups and corporate travellers, offering a range of options from affordable stays to premium hotels. Whether travelling locally or internationally, we help you find accommodation that suits your preferences, needs and budget.',
                        'button' => 'Enquire About Accommodation', 'action' => 'enquiry', 'enquiry' => 'hotel', 'interest' => 'Hotel Bookings & Accommodation',
                    ],
                    [
                        'anchor' => 'airport-transfers', 'title' => 'Airport Transfers',
                        'image' => 'images/taxis-lined-up-at-an-airport-transport-hub.jpg', 'alt' => 'Taxis lined up outside an airport terminal',
                        'video' => 'videos/airport.mp4',
                        'inset' => 'images/airport.jpg', 'inset_alt' => 'Businessman working on a laptop in the back seat of a private car',
                        'text' => 'Airport pickups, drop offs and transfers to hotels or preferred destinations for individuals, families and groups, ensuring convenient and comfortable transport to and from the airport.',
                        'button' => 'Enquire About Transfers', 'action' => 'enquiry', 'enquiry' => 'transfer', 'interest' => 'Airport Transfers',
                    ],
                ],
            ],
            'cta' => [
                'style' => 'cover',
                'image' => 'images/taxis-lined-up-at-an-airport-transport-hub.jpg',
                'position' => '60% 55%',
                'title' => 'Need help with your next trip?',
                'text' => 'From flights and visas to hotels and airport transfers, tell us what you need and we will take care of the details.',
                'button' => 'Request a Service',
                'interest' => 'Travel services',
                'show_faq_link' => true,
            ],
        ];
    }
}
