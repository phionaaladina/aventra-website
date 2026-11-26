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
                    Fields::photo('inset', 'inset_alt', 'Small round photo (optional)', required: false),
                    Fields::photo('swap', 'swap_alt', 'Second main photo (optional, fades in and out)', required: false),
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
            ],
            'services' => [
                'items' => [
                    [
                        'anchor' => 'air-ticketing', 'title' => 'Air Ticketing', 'label' => 'One-way, return and multi-city',
                        'image' => 'images/airticket-web.jpg', 'alt' => 'Air tickets tucked in a passport beside a model plane and a globe',
                        'inset' => 'images/airticket2-web.jpg', 'inset_alt' => 'Smiling travel agent at his desk handing over an air ticket',
                        'text' => 'Domestic and international flights, reservations, re-issues, cancellations, one-way, return and multi-city journeys, group bookings and corporate travel. Routes and fares are confirmed on enquiry.',
                        'button' => 'Enquire About Air Tickets', 'action' => 'enquiry', 'enquiry' => 'flight', 'interest' => 'Air Ticketing',
                    ],
                    [
                        'anchor' => 'visas', 'title' => 'Visa Application Assistance', 'label' => 'Canada · UK · Schengen · Dubai',
                        'image' => 'images/open-passport-with-travel-stamps.jpg', 'alt' => 'Open passport with travel stamps',
                        'inset' => 'images/couple.jpg', 'inset_alt' => 'Happy couple holding up their passports beside a suitcase at an airport',
                        'text' => 'Documentation guidance, application and interview preparation for Canada, the United Kingdom, Schengen countries, Dubai and selected African countries. Requirements vary.',
                        'note' => 'Advisory support only. Visa decisions rest with the embassy and approval is not guaranteed.',
                        'button' => 'Enquire About Visa Assistance', 'action' => 'enquiry', 'enquiry' => 'visa', 'interest' => 'Visa Application Assistance',
                    ],
                    [
                        'anchor' => 'hotels', 'title' => 'Hotel Bookings & Accommodation', 'label' => 'Local and international stays',
                        'image' => 'images/hotel1.jpg', 'alt' => 'Modern hotel bedroom overlooking a city skyline at dusk',
                        'swap' => 'images/hotel.jpg', 'swap_alt' => 'Warm hotel bedroom with wooden accents and a garden-view window',
                        'text' => 'Local and international hotels, from budget to higher-rated options, for individuals, families, groups and corporate stays. Rates and availability are confirmed individually.',
                        'button' => 'Enquire About Accommodation', 'action' => 'enquiry', 'enquiry' => 'hotel', 'interest' => 'Hotel Bookings & Accommodation',
                    ],
                    [
                        'anchor' => 'airport-transfers', 'title' => 'Airport Transfers', 'label' => 'Pick-ups and drop-offs',
                        'image' => 'images/taxis-lined-up-at-an-airport-transport-hub.jpg', 'alt' => 'Taxis lined up outside an airport terminal',
                        'video' => 'videos/airport.mp4',
                        'inset' => 'images/airport.jpg', 'inset_alt' => 'Businessman working on a laptop in the back seat of a private car',
                        'text' => 'Airport pick-ups, drop-offs and airport-to-hotel transport for individuals, families and groups. Vehicles, timings and prices are confirmed on enquiry.',
                        'button' => 'Enquire About Transfers', 'action' => 'enquiry', 'enquiry' => 'transfer', 'interest' => 'Airport Transfers',
                    ],
                    [
                        'anchor' => 'tour-packages', 'title' => 'Tour Packages', 'label' => 'Holidays, sightseeing and pilgrimages',
                        'image' => 'images/zanzibar-coast-with-turquoise-water-white-sand-and.jpg', 'alt' => 'Zanzibar coast with turquoise water and white sand',
                        'inset' => 'images/dubai-skyline-illuminated-at-night.jpg', 'inset_alt' => 'Dubai skyline illuminated at night',
                        'text' => 'Holidays, sightseeing, pilgrimages and cultural journeys worldwide. Browse the collection, then request availability and a personalised quote.',
                        'button' => 'Explore Tour Packages', 'action' => 'link', 'link' => 'tours',
                    ],
                    [
                        'anchor' => 'safaris', 'title' => 'Safaris', 'label' => 'Uganda and East Africa',
                        'image' => 'images/safari-vehicles-crossing-an-african-savanna.jpg', 'alt' => 'Safari vehicles crossing an African savanna',
                        'inset' => 'images/lion.jpg', 'inset_alt' => 'Lion resting on the grass beside its cub',
                        'text' => 'Wildlife-focused journeys through parks, reserves and forests in Uganda and East Africa. Dates, permits and prices are confirmed for each proposal.',
                        'button' => 'Explore Wildlife Safaris', 'action' => 'link', 'link' => 'safaris',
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
