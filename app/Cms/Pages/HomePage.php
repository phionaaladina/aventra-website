<?php

namespace App\Cms\Pages;

use App\Cms\Fields;
use App\Cms\PageBlueprint;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Slider;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;

class HomePage extends PageBlueprint
{
    /**
     * Example testimonials to show the layout in the admin. They are not real clients, so they start hidden from the website;
     * the client replaces them with real words and switches them on.
     *
     * @var list<array{quote: string, name: string, detail: string, visible: bool}>
     */
    public const SAMPLE_TESTIMONIALS = [
        ['quote' => 'Aventra found us affordable return tickets to London at short notice and kept us updated on WhatsApp until we landed. Very professional and friendly service.', 'name' => 'Brenda K.', 'detail' => 'Air Ticketing · London', 'visible' => false],
        ['quote' => 'The team guided me through every step of my scholarship application, from choosing a university to preparing my documents. I am now studying in China.', 'name' => 'Joseph M.', 'detail' => 'China Scholarships', 'visible' => false],
        ['quote' => 'Our gorilla trek in Bwindi was the highlight of our year. Everything was arranged for us, from permits to the lodge, and the guide was excellent.', 'name' => 'Grace & Daniel N.', 'detail' => 'Gorilla Trekking · Bwindi', 'visible' => false],
    ];

    public function slug(): string
    {
        return 'home';
    }

    public function name(): string
    {
        return 'Home';
    }

    public function summary(): string
    {
        return 'Video banner, travel services, safari spotlight, popular trips, gorilla trekking, study abroad and closing banner.';
    }

    public function routeName(): ?string
    {
        return 'home';
    }

    public function metaTitle(): string
    {
        return 'Aventra International Agency Ltd | Study, Travel & Work Without Borders';
    }

    public function metaDescription(): string
    {
        return 'Aventra International Agency Ltd — education, internships and travel services in Uganda.';
    }

    public function sections(): array
    {
        return [
            $this->section('hero', '1. Top video banner', 'The full-screen video at the very top, with headlines that change every few seconds.', [
                Fields::video('video', 'Background video'),
                Fields::adjust('video', video: true),
                Fields::image('poster', 'Fallback photo', 'Shown while the video loads, and to visitors who have turned off motion or are saving data.', required: true),
                Fields::adjust('poster'),
                Fields::cards('slides', 'Rotating headlines', 'Headline', [
                    Fields::text('title', 'Headline', required: true),
                    Fields::text('accent', 'Gold words at the end', 'Shown in gold straight after the headline.'),
                    Fields::text('button', 'Button text', required: true),
                    Fields::link('link'),
                    Fields::video('video', 'This headline’s own video (optional)')
                        ->helperText('Plays while this headline is showing. Leave empty to use its part of the background video. A wide (landscape) MP4 works best, short and without sound.')
                        ->columnSpanFull(),
                    Fields::focus('video_position'),
                    Fields::adjust('video', 'video_position', video: true),
                    Fields::photo('image', 'alt', 'Photo card (optional)', required: false)
                        ->columnSpanFull(),
                ])->minItems(1),
                Slider::make('slide_seconds')
                    ->label('Seconds each headline stays on screen')
                    ->helperText('How long each headline (and its video) shows before the next one. 3.5 is the original speed; raise it to give the videos more time.')
                    ->range(2, 15)
                    ->step(0.5)
                    ->decimalPlaces(1)
                    ->tooltips()
                    ->default(3.5)
                    ->afterStateHydrated(fn (Slider $component, mixed $state) => is_numeric($state) ? null : $component->state(3.5))
                    ->columnSpanFull(),
            ]),
            $this->section('services', '2. Our Travel Services', 'The six photo tiles linking to each service.', [
                ...Fields::heading(intro: true),
                Fields::cards('items', 'Service tiles', 'Service', [
                    Fields::text('title', 'Service name', required: true),
                    Fields::text('button', 'Link text', required: true),
                    Fields::paragraph('text', 'Short description', rows: 2),
                    Fields::link('link', 'Tile goes to'),
                    Fields::photo('image', 'alt', 'Photo'),
                    Fields::photo('swap_image', 'swap_alt', 'Second photo (optional, fades in and out)', required: false),
                ]),
                Fields::text('view_all', '"View all" button text', required: true),
            ]),
            $this->section('flights', '3. Flight enquiry', 'The boarding-pass style flight card. Its button opens the flight enquiry form.', [
                ...Fields::heading(intro: true),
                Fields::lines('points', 'Tick-list', 'Point'),
                Fields::photo('image', 'alt', 'Photo on the boarding pass'),
                Fields::text('button', 'Button on the boarding pass', required: true),
                Fields::paragraph('note', 'Small print', rows: 2),
            ]),
            $this->section('safari', '4. Safari spotlight', 'The safari photos with "Meet Uganda’s wildlife up close". The round animal photos under it are edited in Site-wide settings.', [
                ...Fields::heading(),
                Fields::paragraph('text', 'Text'),
                Fields::lines('highlights', 'Tick-list', 'Point'),
                Fields::focus('position'),
                Fields::photo('image', 'alt', 'Large photo', legacyPosition: 'position'),
                Fields::photo('inset', 'inset_alt', 'Small round photo'),
                Fields::text('badge_title', 'Badge heading'),
                Fields::text('badge_text', 'Badge text'),
                Fields::text('primary_button', 'Main button text', 'Goes to the Safaris page.', required: true),
                Fields::text('secondary_button', 'Second button text', 'Opens the trip quote form.', required: true),
            ]),
            $this->section('trips', '5. Popular Trips', 'The photo mosaic of favourite holidays and safaris. The first trip gets the large tile.', [
                ...Fields::heading(intro: true),
                Fields::cards('items', 'Trips', 'Trip', [
                    Fields::text('name', 'Destination', required: true),
                    Select::make('type')
                        ->label('Type of trip')
                        ->options(['holiday' => 'Holiday', 'safari' => 'Safari'])
                        ->required(),
                    Fields::paragraph('text', 'Short description', rows: 2),
                    Fields::photo('image', 'alt', 'Photo'),
                ], 'name')->maxItems(4)->helperText('The mosaic is designed for four trips.'),
                Fields::text('tours_button', 'Tour packages button text', required: true),
                Fields::text('safaris_button', 'Safaris button text', required: true),
            ]),
            $this->section('gorillas', '6. Gorilla trekking feature', 'The teal section with the gorilla video and the mother and baby photo.', [
                ...Fields::heading(),
                Fields::paragraph('text', 'Text'),
                Fields::lines('highlights', 'Tick-list', 'Point'),
                Fields::paragraph('note', 'Small print', rows: 2),
                Fields::video('video', 'Video'),
                Fields::adjust('video', video: true),
                Fields::image('poster', 'Photo shown while the video loads', required: true),
                Fields::adjust('poster'),
                Fields::text('video_label', 'Label on the video'),
                Fields::photo('image', 'alt', 'Overlapping photo'),
                Fields::text('primary_button', 'Main button text', 'Opens the trip quote form.', required: true),
                Fields::text('secondary_button', 'Second button text', 'Goes to the Safaris page.', required: true),
            ]),
            $this->section('programmes', '7. Study Abroad & Internships', 'The study programmes with the student photos.', [
                ...Fields::heading(),
                Fields::paragraph('text', 'Text'),
                Fields::cards('items', 'Programme tiles', 'Programme', [
                    Fields::text('title', 'Programme', required: true),
                    Fields::icon(),
                    Fields::text('text', 'Short description'),
                    Fields::link('link', 'Tile goes to'),
                ]),
                Fields::text('button', 'Button text', 'Goes to the Study Abroad page.', required: true),
                Fields::photo('image', 'alt', 'Large photo'),
                Fields::photo('inset', 'inset_alt', 'Small round photo'),
                Fields::text('badge_title', 'Badge heading'),
                Fields::text('badge_text', 'Badge text'),
            ]),
            $this->section('offer', '8. What we offer', 'The two panels listing programmes and travel services.', [
                ...Fields::heading(),
                ...collect(['study' => 'Left (dark) panel', 'travel' => 'Right (sand) panel'])->map(fn (string $label, string $panel) => Fieldset::make($label)
                    ->schema([
                        Fields::text("{$panel}_title", 'Panel heading', required: true),
                        Fields::text("{$panel}_button", 'Button text', required: true),
                        Fields::link("{$panel}_button_link"),
                        Fields::cards("{$panel}_links", 'Links', 'Link', [
                            Fields::text('label', 'Link text', required: true),
                            Fields::link('link', 'Goes to'),
                        ], 'label'),
                    ])
                    ->columnSpanFull())->values()->all(),
            ]),
            $this->section('testimonials', '9. Client testimonials', 'What clients say about Aventra. Each testimonial has a "Show on website" switch: switched off, it stays here but is hidden from the website. The three examples start switched off: replace them with real clients’ words (with their permission), then switch them on. While none is switched on, the website shows an invitation for clients to share their experience.', [
                ...Fields::heading(intro: true),
                Fields::paragraph('invite_text', 'Invitation text', 'Shown while there are no testimonials yet.', rows: 2),
                Fields::text('invite_button', 'Invitation button text', 'Goes to the Contact page.'),
                Fields::cards('items', 'Testimonials', 'Testimonial', [
                    Fields::paragraph('quote', 'What the client said', rows: 4, required: true),
                    Fields::text('name', 'Client name', 'E.g. "Sarah N." if they prefer only an initial.', required: true),
                    Fields::text('detail', 'Service or trip', 'E.g. "Visa assistance · Canada" or "Gorilla trek, 2026".'),
                    Fields::photo('photo', 'photo_alt', 'Client photo (optional)', required: false),
                    Toggle::make('visible')
                        ->label('Show on website')
                        ->helperText('Switch off to hide this testimonial from the website while keeping it here.')
                        ->default(true),
                ], titleKey: 'name')
                    ->itemLabel(fn (array $state): ?string => filled($state['name'] ?? null) ? $state['name'].($state['visible'] ?? true ? '' : ' (hidden)') : null),
            ]),
            $this->section('banner', '10. Closing banner', 'The "Ready to plan your next journey?" banner above the footer. (The airline logos above it are edited in Site-wide settings.)', [
                ...Fields::heading(),
                Fields::paragraph('text', 'Text'),
                Fields::text('button', 'Main button text', 'Goes to the Contact page.', required: true),
                Fields::text('whatsapp_button', 'WhatsApp button text', required: true),
                Fields::photo('image', 'alt', 'Photo'),
            ]),
        ];
    }

    public function defaults(): array
    {
        return [
            'hero' => [
                'video' => 'videos/hero.mp4',
                'poster' => 'images/african-elephant-on-the-grasslands-of-the-masai-ma.jpg',
                'slide_seconds' => 3.5,
                'slides' => [
                    ['title' => 'Unforgettable wildlife', 'accent' => 'safaris', 'button' => 'Explore Safaris', 'link' => 'safaris', 'video' => 'videos/elephant.mp4'],
                    ['title' => 'Connecting flights, destinations and', 'accent' => 'experiences', 'button' => 'Explore Travel Services', 'link' => 'services', 'video' => 'videos/plane.mp4'],
                    ['title' => 'Holiday packages to', 'accent' => 'iconic places', 'button' => 'Explore Tour Packages', 'link' => 'tours', 'video' => 'videos/tour.mp4'],
                    ['title' => 'Trek with Uganda’s', 'accent' => 'mountain gorillas', 'button' => 'Explore Gorilla Trekking', 'link' => 'safaris', 'video' => 'videos/gorillavideo.mp4', 'image' => 'images/gorilla.jpeg', 'alt' => 'A mother gorilla sitting on a log holding her baby close to her chest'],
                    ['title' => 'Study abroad and', 'accent' => 'internships', 'button' => 'Explore Study Abroad', 'link' => 'study-abroad', 'video' => 'videos/study2.mp4'],
                ],
            ],
            'services' => [
                'eyebrow' => 'Plan with confidence',
                'title' => 'Our Travel Services',
                'intro' => 'Flights, tours, safaris and practical travel support, planned around your needs.',
                'items' => [
                    ['title' => 'Air Ticketing', 'image' => 'images/airticket-web.jpg', 'alt' => 'Air tickets tucked in a passport beside a model plane and a globe', 'text' => 'Ask about one-way, round-trip and multi-city flights worldwide.', 'button' => 'Explore Air Ticketing', 'link' => 'services#air-ticketing'],
                    ['title' => 'Visa Application Assistance', 'image' => 'images/open-passport-with-travel-stamps.jpg', 'alt' => 'Open passport with travel stamps', 'text' => 'Guidance on requirements and preparing applications.', 'button' => 'Explore Visa Assistance', 'link' => 'services#visas'],
                    ['title' => 'Tour Packages', 'image' => 'images/zanzibar-coast-with-turquoise-water-white-sand-and.jpg', 'alt' => 'Zanzibar coast with turquoise water and white sand', 'text' => 'Discover holidays, sightseeing, pilgrimages and cultural journeys.', 'button' => 'Explore Tour Packages', 'link' => 'tours'],
                    ['title' => 'Safaris', 'image' => 'images/african-elephant-on-the-grasslands-of-the-masai-ma.jpg', 'alt' => 'Safari vehicle with travellers watching an elephant herd on the grasslands', 'text' => 'Wildlife-focused journeys in Uganda and beyond.', 'button' => 'Explore Wildlife Safaris', 'link' => 'safaris'],
                    ['title' => 'Hotel Bookings and Reservations', 'image' => 'images/hosp2.jpeg', 'alt' => 'Elegant hotel room with two beds, crisp white linen and soft wall lighting', 'text' => 'Ask about local and international accommodation.', 'button' => 'Explore Hotel Bookings', 'link' => 'services#hotels', 'swap_image' => 'images/hosp4-web.jpeg', 'swap_alt' => 'Hotel bedroom with a king bed and a window overlooking the city at dusk'],
                    ['title' => 'Airport Transfers', 'image' => 'images/airport.jpg', 'alt' => 'Businessman working on a laptop in the back seat of a private car', 'text' => 'Arrange airport pick-ups, drop-offs and group transfers.', 'button' => 'Explore Airport Transfers', 'link' => 'services#airport-transfers'],
                ],
                'view_all' => 'View all services',
            ],
            'flights' => [
                'eyebrow' => 'Air ticketing',
                'title' => 'Flights from anywhere, to anywhere',
                'intro' => 'Tell us where you are flying from and to. We compare routes and fares across airlines and send you the best options.',
                'points' => [
                    'One-way, return and multi-city trips',
                    'Group bookings and corporate travel',
                    'Date changes, re-issues and cancellations',
                ],
                'image' => 'images/commercial-airliner-approaching-an-airport.jpg',
                'alt' => 'A passenger plane coming in to land at an airport',
                'button' => 'Get My Flight Quote',
                'note' => '',
            ],
            'safari' => [
                'eyebrow' => '',
                'title' => 'Meet Uganda’s wildlife up close',
                'text' => 'From leopards resting in the trees to gorillas in misty forests, we plan safaris around your dates, budget and pace.',
                'highlights' => [
                    'Gorilla trekking in Bwindi, subject to permits',
                    'Game drives in Murchison Falls and Queen Elizabeth',
                    'Regional safaris in Kenya and Rwanda',
                ],
                'image' => 'images/leopard.jpg',
                'alt' => 'Leopard resting on a tree branch',
                'position' => 'center 8%',
                'inset' => 'images/hippo1.jpg',
                'inset_alt' => 'White rhino and her calf running across the dry savannah',
                'badge_title' => 'Big Five safaris',
                'badge_text' => 'Uganda & East Africa',
                'primary_button' => 'Explore Safaris',
                'secondary_button' => 'Plan a Safari',
            ],
            'gorillas' => [
                'eyebrow' => '',
                'title' => 'Come face to face with mountain gorillas',
                'text' => 'Few moments in travel compare to sitting quietly in the forest while a gorilla family feeds, plays and cares for its young just metres away. We help you plan the trek from permit to lodge.',
                'highlights' => [
                    'Treks in Bwindi Impenetrable and Mgahinga national parks',
                    'Time with a habituated gorilla family, guided by rangers',
                    'Permits, transport and lodges arranged around your dates',
                ],
                'note' => 'Gorilla permits are limited and subject to availability, so we recommend enquiring early.',
                'video' => 'videos/gorillavideo.mp4',
                'poster' => 'images/gorilla.jpg',
                'video_label' => 'Gorilla trekking · Uganda',
                'image' => 'images/gorilla.jpeg',
                'alt' => 'A mother gorilla sitting on a log holding her baby close to her chest',
                'primary_button' => 'Plan a Gorilla Trek',
                'secondary_button' => 'Explore Safaris',
            ],
            'trips' => [
                'eyebrow' => '',
                'title' => 'Popular Trips',
                'intro' => 'A few favourite holidays and safaris. Ask about a tailored journey anywhere in the world.',
                'items' => [
                    ['name' => 'Zanzibar', 'type' => 'holiday', 'image' => 'images/zanzibar-coast-with-turquoise-water-white-sand-and.jpg', 'alt' => 'Zanzibar coast with turquoise water, white sand and palms', 'text' => 'Beaches, coastal scenery and local culture.'],
                    ['name' => 'Bwindi Impenetrable National Park', 'type' => 'safari', 'image' => 'images/gorilla.jpg', 'alt' => 'Silverback mountain gorilla standing among green forest ferns in Uganda', 'text' => 'Forest scenery and gorilla trekking, subject to permits.'],
                    ['name' => 'Dubai', 'type' => 'holiday', 'image' => 'images/dubai-skyline-illuminated-at-night.jpg', 'alt' => 'Dubai skyline illuminated at night', 'text' => 'City sights, shopping and leisure.'],
                    ['name' => 'Murchison Falls National Park', 'type' => 'safari', 'image' => 'images/murchison-falls-cascading-through-a-green-landscap.jpg', 'alt' => 'Murchison Falls cascading through a green landscape in Uganda', 'text' => 'River landscapes, wildlife and game drives.'],
                ],
                'tours_button' => 'View tour packages',
                'safaris_button' => 'View safaris',
            ],
            'programmes' => [
                'eyebrow' => 'Beyond travel',
                'title' => 'Study Abroad & Internships',
                'text' => 'Admissions, scholarships, language preparation and internships abroad, with guidance from your first question to arrival.',
                'items' => [
                    ['title' => 'Study Abroad', 'text' => 'Courses, admissions and application guidance.', 'link' => 'study-abroad#study', 'icon' => 'graduation'],
                    ['title' => 'China Scholarships', 'text' => 'Ongoing opportunities to study in China.', 'link' => 'study-abroad#china-scholarships', 'icon' => 'award'],
                    ['title' => 'IELTS Preparation', 'text' => 'Listening, Reading, Writing and Speaking.', 'link' => 'study-abroad#ielts', 'icon' => 'book'],
                    ['title' => 'Internships Abroad', 'text' => 'Hospitality internships in hotels, restaurants and tourism abroad.', 'link' => 'study-abroad#hospitality', 'icon' => 'briefcase'],
                ],
                'button' => 'View all programmes',
                'image' => 'images/students-walking-together-on-a-university-campus.jpg',
                'alt' => 'Students walking together on a university campus',
                'inset' => 'images/student-preparing-for-an-examination-with-books-an.jpg',
                'inset_alt' => 'Student preparing for an examination with books and notes',
                'badge_title' => 'China scholarships',
                'badge_text' => 'Ongoing opportunities',
            ],
            'offer' => [
                'eyebrow' => 'What we offer',
                'title' => 'Programmes and services in one place.',
                'study_title' => 'Study Abroad & Internships',
                'study_button' => 'Explore Study Abroad',
                'study_button_link' => 'study-abroad',
                'study_links' => [
                    ['label' => 'Study Abroad', 'link' => 'study-abroad#study'],
                    ['label' => 'China Scholarship Opportunities', 'link' => 'study-abroad#china-scholarships'],
                    ['label' => 'UK Partial Scholarships', 'link' => 'study-abroad#uk-scholarships'],
                    ['label' => 'IELTS Preparation', 'link' => 'study-abroad#ielts'],
                    ['label' => 'Hospitality Internships', 'link' => 'study-abroad#hospitality'],
                ],
                'travel_title' => 'Travel Services',
                'travel_button' => 'View All Services',
                'travel_button_link' => 'services',
                'travel_links' => [
                    ['label' => 'Air Ticketing', 'link' => 'services#air-ticketing'],
                    ['label' => 'Visa Application Assistance', 'link' => 'services#visas'],
                    ['label' => 'Tour Packages', 'link' => 'tours'],
                    ['label' => 'Safaris', 'link' => 'safaris'],
                    ['label' => 'Hotel Bookings & Accommodation', 'link' => 'services#hotels'],
                    ['label' => 'Airport Transfers', 'link' => 'services#airport-transfers'],
                ],
            ],
            'testimonials' => [
                'eyebrow' => 'What our clients say',
                'title' => 'Client testimonials',
                'intro' => 'Travellers, students and interns share their experience of planning with Aventra.',
                'invite_text' => 'Travelled, studied or interned abroad with Aventra? We would love to hear how it went and share your story with future clients.',
                'invite_button' => 'Share Your Experience',
                'items' => self::SAMPLE_TESTIMONIALS,
            ],
            'banner' => [
                'eyebrow' => 'Uganda and beyond',
                'title' => 'Ready to plan your next journey?',
                'text' => 'Gorilla trekking, game drives, island escapes and flights worldwide, planned around you.',
                'button' => 'Talk to Aventra',
                'whatsapp_button' => 'WhatsApp Us',
                'image' => 'images/man-web.jpg',
                'alt' => 'A smiling traveller with a backpack giving a peace sign on a city bridge',
            ],
        ];
    }
}
