<?php

namespace App\Cms\Pages;

use App\Cms\EnquiryEmails;
use App\Cms\Fields;
use App\Cms\FormChoices;
use App\Cms\Menu;
use App\Cms\PageBlueprint;
use App\Cms\Socials;
use App\Cms\TextStyles;
use App\Cms\Theme;
use Closure;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ViewField;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Icons\Heroicon;

/**
 * Details used on every page: contact information, logo, footer and the sections shared by several pages.
 */
class SiteSettings extends PageBlueprint
{
    /**
     * Only the airline logos are a section of their own on the pages; the rest are settings.
     */
    public function canHide(string $key): bool
    {
        return $key === 'airlines';
    }

    public function slug(): string
    {
        return 'site';
    }

    public function name(): string
    {
        return 'Site-wide settings';
    }

    public function summary(): string
    {
        return 'Phone, email, address, WhatsApp, social media, logo, top menu, footer, fonts and colours, airline logos, animals, enquiry forms and Google Analytics.';
    }

    public function routeName(): ?string
    {
        return 'home';
    }

    public function metaTitle(): string
    {
        return 'Aventra International Agency Ltd | Connecting Flights, Destinations and Experiences';
    }

    public function metaDescription(): string
    {
        return 'Aventra International Agency Ltd — education, internships and travel services in Uganda.';
    }

    public function hasSeo(): bool
    {
        return false;
    }

    public function sections(): array
    {
        return [
            $this->section('contact', 'Contact details', 'Shown in the scrolling top bar, the footer, the Contact page and on every WhatsApp button.', [
                Fields::text('company', 'Company name', required: true),
                Fields::text('phone', 'Phone number', 'Write it the way visitors should see it, e.g. +256 732 971247.', required: true),
                Fields::text('phone_2', 'Second phone number', 'Optional, e.g. the office line. Leave empty to show only one number.'),
                Fields::text('email', 'Email address', required: true)->email(),
                Fields::text('whatsapp', 'WhatsApp number', 'Country code and number with no spaces or +, e.g. 256732971247.', required: true)
                    ->regex('/^\d{7,15}$/'),
                Fields::text('whatsapp_message', 'WhatsApp greeting', 'The message that is already typed when a visitor taps the green WhatsApp bubble.'),
                Fields::text('address_short', 'Short address', 'Used in the footer.', required: true),
                Fields::text('address_topbar', 'Address in the top bar', required: true),
                Fields::paragraph('address_full', 'Full address', 'Used on the Contact page. Put each line of the address on its own line.', required: true),
                Fields::text('website_label', 'Website (as shown)'),
                Fields::text('website_url', 'Website link')->url(),
            ]),
            $this->section('socials', 'Social media', 'The social media icons in the footer and on the Contact page. Paste the full link to each profile; leave a box empty to hide that icon.', collect(Socials::NETWORKS)
                ->map(fn (array $network, string $key) => Fields::text($key, $network['label'])
                    ->url()
                    ->placeholder('https://…')
                    ->prefixIcon(Heroicon::OutlinedLink))
                ->values()
                ->all()),
            $this->section('brand', 'Logo and footer', 'The logo at the top of every page, the small site icon and the footer at the bottom.', [
                Fields::image('logo', 'Logo', 'A PNG with a transparent background looks best.', required: true),
                Fields::alt('logo_alt', 'Logo description'),
                Fields::image('favicon', 'Site icon (favicon)', 'The small icon in browser tabs, bookmarks, phone home screens and Google search results. Use a square PNG with a transparent background, at least 512 × 512 pixels, with a simple shape that is still clear when tiny. Leave empty to use the standard Aventra icon. Google can take a few weeks to show a new icon in its results.')
                    ->imageEditorAspectRatios(['1:1'])
                    ->columnSpanFull(),
                Fields::text('footer_tagline', 'Footer tagline', 'The short sentence under the logo in the footer.'),
                Fields::text('copyright', 'Copyright name', 'Shown as "© [year] [name]. All rights reserved."', required: true),
            ]),
            $this->section('menu', 'Top menu', 'The menu at the top of every page, its dropdowns and the button at the end.', Menu::fields()),
            $this->section('footer', 'Footer', 'The links, headings and payment logos at the bottom of every page. The tagline and copyright name are under "Logo and footer".', [
                Fields::text('links_heading', 'Links heading', required: true),
                Fields::text('contact_heading', 'Contact details heading', required: true),
                Fields::cards('links', 'Links', 'Link', [
                    Fields::text('label', 'Words', required: true),
                    Fields::link('link', 'Goes to'),
                ], 'label'),
                Fieldset::make('Payment methods')
                    ->schema([
                        Fields::text('payments_heading', 'Heading', required: true)->columnSpanFull(),
                        Toggle::make('show_airtel')->label('Show Airtel Money'),
                        Toggle::make('show_mtn')->label('Show MTN MoMo'),
                        Toggle::make('show_cards')->label('Show Visa and Mastercard'),
                        Fields::cards('extra_payments', 'More payment methods', 'Payment method', [
                            Fields::text('name', 'Name', required: true),
                            Fields::image('logo', 'Logo', 'A logo on a transparent or white background.', required: true),
                        ], 'name'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Fields::text('rights_text', 'Words after the copyright name'),
                Fields::text('top_label', '"Back to top" link', required: true),
            ]),
            $this->section('labels', 'Small labels and buttons', 'Short words that appear on several pages.', [
                Fields::text('chat', 'Words beside the green WhatsApp bubble', required: true),
                Fields::text('whatsapp_topbar', 'WhatsApp link in the top bar', required: true),
                Fields::text('whatsapp_button', 'WhatsApp button in the closing boxes', required: true),
                Fields::text('trip_tile', 'Link on the Popular Trips photos', required: true),
                Fields::text('trip_row', 'Button on each tour and safari', required: true),
                Fields::text('faq_text', 'Words before the FAQs link in the closing boxes'),
                Fields::text('faq_link', 'FAQs link in the closing boxes', 'Leave empty to remove the sentence.'),
                Fieldset::make('Contact page')
                    ->schema([
                        Fields::text('call', 'Above the phone number', required: true),
                        Fields::text('email', 'Above the email address', required: true),
                        Fields::text('website', 'Above the website', required: true),
                        Fields::text('follow', 'Above the social media icons', required: true),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Fieldset::make('Flight box on the Home and Our Services pages')
                    ->schema([
                        Fields::text('flight_from', 'Start', required: true),
                        Fields::text('flight_from_text', 'Under the start', required: true),
                        Fields::text('flight_to', 'End', required: true),
                        Fields::text('flight_to_text', 'Under the end', required: true),
                        Fields::text('flight_button', 'Button', required: true),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]),
            $this->section('theme', 'Fonts and colours', 'The fonts, text sizes and brand colours used across the website. The preview changes as you choose; the website changes when you save.', [
                Fieldset::make('Headings and page titles')
                    ->schema([
                        Select::make('heading_font')->label('Font')->options(Theme::fontOptions())->required()->live()->native(false)->searchable(),
                        Select::make('heading_weight')->label('Thickness')->options(Theme::WEIGHTS)->required()->live()->native(false),
                        Select::make('heading_size')->label('Overall size')->options(Theme::HEADING_SIZES)->required()->live()->native(false),
                        Toggle::make('heading_italic')->label('Italic')->inline(false)->live(),
                    ])
                    ->columns(2),
                Fieldset::make('Paragraphs, buttons and all other text')
                    ->schema([
                        Select::make('body_font')->label('Font')->options(Theme::fontOptions())->required()->live()->native(false)->searchable(),
                        Select::make('body_weight')->label('Thickness')->options(Theme::WEIGHTS)->required()->live()->native(false),
                        Select::make('body_size')->label('Overall size')->options(Theme::BODY_SIZES)->required()->live()->native(false),
                        Toggle::make('body_italic')->label('Italic')->inline(false)->live(),
                    ])
                    ->columns(2),
                Fieldset::make('Size and thickness of each kind of text')
                    ->schema([
                        Group::make(
                            collect(TextStyles::KINDS)->flatMap(fn (array $kind, string $key): array => [
                                TextInput::make("{$key}_size")
                                    ->label("{$kind['label']}: size")
                                    ->helperText("From {$kind['min']} to {$kind['max']}. Empty = standard, about {$kind['designed']}.")
                                    ->placeholder((string) $kind['designed'])
                                    ->suffix('px')
                                    ->integer()
                                    ->minValue($kind['min'])
                                    ->maxValue($kind['max'])
                                    ->live(debounce: 400),
                                Select::make("{$key}_weight")
                                    ->label('Thickness')
                                    ->placeholder('Standard')
                                    ->options(TextStyles::weights($key))
                                    ->native(false)
                                    ->live(),
                            ])->all(),
                        )->columns(2),
                        ViewField::make('text_preview')
                            ->hiddenLabel()
                            ->view('filament.fields.text-preview')
                            ->viewData(fn (Get $get): array => ['settings' => collect([...Theme::DEFAULTS, ...TextStyles::defaults()])->map(fn (mixed $default, string $key): mixed => $get($key))->all()])
                            ->dehydrated(false),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Fieldset::make('Brand colours')
                    ->schema([
                        ColorPicker::make('brand_colour')->label('Main brand colour')->helperText('Headings, buttons and the teal panels.')->required()->live(debounce: 400)->regex('/^#[0-9a-fA-F]{6}$/'),
                        ColorPicker::make('accent_colour')->label('Accent colour')->helperText('The gold lines, badges and highlights.')->required()->live(debounce: 400)->regex('/^#[0-9a-fA-F]{6}$/'),
                        ColorPicker::make('text_colour')->label('Paragraph text colour')->required()->live(debounce: 400)->regex('/^#[0-9a-fA-F]{6}$/'),
                        ColorPicker::make('background_colour')->label('Page background colour')->required()->live(debounce: 400)->regex('/^#[0-9a-fA-F]{6}$/'),
                        ColorPicker::make('hero_highlight_colour')->label('Home banner highlight colour')->helperText('The coloured ending of the big headline on the Home page.')->required()->live(debounce: 400)->regex('/^#[0-9a-fA-F]{6}$/'),
                    ])
                    ->columns(2),
            ]),
            $this->section('airlines', 'Airline logos', 'The "Some of Our Airline Networks" section on the Home and Our Services pages.', [
                ...Fields::heading(),
                Fields::cards('items', 'Airlines', 'Airline', [
                    Fields::text('name', 'Airline name', required: true),
                    Fields::image('logo', 'Logo', 'A wide logo on a transparent or white background.', required: true),
                ], 'name')->grid(2),
            ]),
            $this->section('animals', 'Animals you might see', 'The round animal photos on the Home and Safaris pages.', [
                Fields::cards('items', 'Animals', 'Animal', [
                    Fields::text('name', 'Animal', required: true),
                    Fields::text('place', 'Where to see them', required: true),
                    Fields::image('image', 'Photo', 'A square photo works best; it is shown in a circle.', required: true),
                    Fields::adjust('image'),
                    Fields::alt(),
                ], 'name'),
            ]),
            $this->section('trip_notes', 'Trip availability notes', 'The notes box at the bottom of the Tour Packages and Safaris pages.', [
                Fields::text('departures_title', 'First note heading', required: true),
                Fields::paragraph('departures_text', 'First note text'),
                Fields::text('pricing_title', 'Second note heading', required: true),
                Fields::paragraph('pricing_text', 'Second note text'),
                Fields::text('custom_title', 'Custom trip heading', required: true),
                Fields::text('custom_button', 'Custom trip button text', required: true),
                Fields::paragraph('custom_text', 'Custom trip text'),
            ]),
            $this->section('enquiry_forms', 'Enquiry pop-up forms', 'The heading, short explanation and send button of each pop-up form.', collect([
                'flight' => 'Air ticket form',
                'visa' => 'Visa form',
                'study' => 'Study abroad form',
                'trip' => 'Trip quote form',
                'hotel' => 'Hotel form',
                'transfer' => 'Airport transfer form',
                'general' => 'General enquiry form',
            ])->map(fn (string $label, string $type) => Fieldset::make($label)
                ->schema([
                    Fields::text("{$type}_title", 'Heading', required: true),
                    Fields::paragraph("{$type}_intro", 'Explanation', rows: 2),
                    Fields::text("{$type}_button", 'Send button', required: true),
                ])
                ->columns(1))->values()->all()),
            $this->section('form_choices', 'Form choices', 'The choices visitors pick from on the forms. Open a list to add, remove, rename or reorder its choices.', FormChoices::fields()),
            $this->section('form_messages', 'Form messages', 'What visitors see after sending a form, and the small notes under the forms.', [
                Fields::text('thanks_title', 'Thank-you heading', 'The visitor’s first name is added after it, e.g. "Thank you, Grace!".', required: true),
                Fields::text('thanks_button', 'Thank-you button', required: true),
                Fields::paragraph('thanks_text', 'Thank-you message', 'Leave an empty line between paragraphs.', rows: 4, required: true),
                Fields::paragraph('enquiry_note', 'Note under the enquiry forms', rows: 2),
                Fields::paragraph('application_note', 'Note under the internship application form', rows: 2),
                Fields::paragraph('seasonal_note', 'Note under the seasonal enquiry form', rows: 2),
            ]),
            $this->section('enquiry_emails', 'Enquiry emails', 'Who is emailed about each new enquiry, and how replies sent from the admin are signed.', [
                Fields::text('notify_emails', 'Email new enquiries to', 'One or more addresses, separated by commas. Each new enquiry from the website is emailed here straight away.', required: true)
                    ->rule(fn (): Closure => function (string $attribute, mixed $value, Closure $fail): void {
                        foreach (EnquiryEmails::split((string) $value) as $address) {
                            if (! filter_var($address, FILTER_VALIDATE_EMAIL)) {
                                $fail("\"{$address}\" is not a valid email address.");
                            }
                        }
                    }),
                Fields::paragraph('reply_signature', 'Signature on replies', 'Added to the end of every reply you send to a client from the admin. Put each line on its own line.', rows: 4),
            ]),
            $this->section('analytics', 'Google Analytics', 'Counts visits to the live website. Work in the dashboard is not counted.', [
                Fields::text('measurement_id', 'Measurement ID', 'From Google Analytics, e.g. G-Y7WSC31D1D. Leave empty to stop counting visits.')
                    ->regex('/^G-[A-Z0-9]{4,20}$/'),
            ]),
        ];
    }

    public function defaults(): array
    {
        return [
            'contact' => [
                'company' => 'Aventra International Agency Ltd',
                'phone' => '+256 732 971247',
                'phone_2' => '+256 393 003 090',
                'email' => 'info@aventraug.com',
                'whatsapp' => '256732971247',
                'whatsapp_message' => 'Hello Aventra, I would like to make an enquiry.',
                'address_short' => 'Aponye Complex, Ntinda · First Floor, Room 228',
                'address_topbar' => 'Aponye Complex, Ntinda · First Floor, Room 228',
                'address_full' => "Aponye Complex, Ntinda\nFirst Floor, Room 228\nKampala, Uganda",
                'website_label' => 'www.aventraug.com',
                'website_url' => 'https://www.aventraug.com',
            ],
            'socials' => [
                'instagram' => 'https://www.instagram.com/aventra_international_agency/',
                'facebook' => 'https://www.facebook.com/share/1cHGZAq6JR/',
                'tiktok' => 'https://www.tiktok.com/@aventra.international.ug',
                'x' => 'https://x.com/aventra_intl_ug',
                'linkedin' => 'https://www.linkedin.com/company/aventra-international-agency-ltd/',
                'snapchat' => 'https://snapchat.com/t/JTfun4uX',
                'pinterest' => 'https://pin.it/3NnGcPATh',
            ],
            'brand' => [
                'logo' => 'images/aventra-logo.png',
                'logo_alt' => 'Official Aventra International Agency Ltd logo, with teal aircraft and teal and gold swooshes',
                'footer_tagline' => 'Connecting flights, destinations and experiences.',
                'copyright' => 'Aventra International Agency Ltd',
            ],
            'menu' => Menu::defaults(),
            'footer' => [
                'links_heading' => 'Quick links',
                'contact_heading' => 'Get in touch',
                'links' => [
                    ['label' => 'Our Services', 'link' => 'services'],
                    ['label' => 'Safaris', 'link' => 'safaris'],
                    ['label' => 'Tour Packages', 'link' => 'tours'],
                    ['label' => 'Study Abroad', 'link' => 'study-abroad'],
                    ['label' => 'About Us', 'link' => 'about'],
                    ['label' => 'Contact Us', 'link' => 'contact'],
                ],
                'payments_heading' => 'Payment methods',
                'show_airtel' => true,
                'show_mtn' => true,
                'show_cards' => true,
                'extra_payments' => [],
                'rights_text' => 'All rights reserved.',
                'top_label' => 'Back to top',
            ],
            'labels' => [
                'chat' => 'Chat with us',
                'whatsapp_topbar' => 'WhatsApp us',
                'whatsapp_button' => 'WhatsApp Us',
                'trip_tile' => 'Enquire now',
                'trip_row' => 'Enquire About This Trip',
                'faq_text' => 'You can also',
                'faq_link' => 'read our FAQs',
                'call' => 'Call us',
                'email' => 'Email us',
                'website' => 'Website',
                'follow' => 'Follow us',
                'flight_from' => 'From',
                'flight_from_text' => 'Any city',
                'flight_to' => 'To',
                'flight_to_text' => 'Anywhere',
                'flight_button' => 'Get a Flight Quote',
            ],
            'form_choices' => FormChoices::defaults(),
            'form_messages' => [
                'thanks_title' => 'Thank you',
                'thanks_text' => "We’ve received your enquiry and our team will review your request and get back to you within 1 hour.\n\nWe look forward to assisting you!",
                'thanks_button' => 'Done',
                'enquiry_note' => 'Give a phone number or an email address (at least one) so Aventra can reply. Do not send sensitive identity documents in this form.',
                'application_note' => 'Your application goes directly to Aventra for review. Do not send passport scans or other identity documents in this form.',
                'seasonal_note' => 'Your enquiry goes directly to Aventra for review.',
            ],
            'analytics' => [
                'measurement_id' => 'G-Y7WSC31D1D',
            ],
            'theme' => [...Theme::DEFAULTS, ...TextStyles::defaults()],
            'airlines' => [
                'eyebrow' => 'Flights to wherever you are going',
                'title' => 'Some of Our Airline Networks',
                'items' => collect([
                    'uganda-airlines' => 'Uganda Airlines',
                    'brussels-airlines' => 'Brussels Airlines',
                    'egyptair' => 'EgyptAir',
                    'rwandair' => 'RwandAir',
                    'kenya-airways' => 'Kenya Airways',
                    'ethiopian-airlines' => 'Ethiopian Airlines',
                    'qatar-airways' => 'Qatar Airways',
                    'flydubai' => 'flydubai',
                    'emirates' => 'Emirates',
                    'airlink' => 'Airlink (South Africa)',
                    'turkish-airlines' => 'Turkish Airlines',
                    'klm' => 'KLM Royal Dutch Airlines',
                    'air-tanzania' => 'Air Tanzania',
                    'precision-air' => 'Precision Air',
                    'united-airlines' => 'United Airlines',
                    'air-arabia' => 'Air Arabia',
                    'lufthansa' => 'Lufthansa',
                    'air-china' => 'Air China',
                    'air-india' => 'Air India',
                    'china-southern' => 'China Southern Airlines',
                ])->map(fn (string $name, string $slug) => ['name' => $name, 'logo' => "images/airlines/{$slug}.png"])->values()->all(),
            ],
            'animals' => [
                'items' => [
                    ['name' => 'Mountain gorillas', 'place' => 'Bwindi Impenetrable Forest', 'image' => 'images/gorilla.jpg', 'alt' => 'Silverback mountain gorilla standing among green forest ferns'],
                    ['name' => 'Hippos', 'place' => 'Kazinga Channel, Queen Elizabeth', 'image' => 'images/hippo.jpg', 'alt' => 'Hippo walking beside its calf at the water’s edge'],
                    ['name' => 'Rothschild’s giraffes', 'place' => 'Murchison Falls National Park', 'image' => 'images/girafee.jpg', 'alt' => 'Group of giraffes standing together in green bush'],
                    ['name' => 'Grey crowned cranes', 'place' => 'Uganda’s national bird', 'image' => 'images/crane.jpg', 'alt' => 'Two grey crowned cranes facing each other'],
                ],
            ],
            'trip_notes' => [
                'departures_title' => 'Upcoming Departures',
                'departures_text' => 'No departures or package prices have been confirmed for publication. Enquire for current options.',
                'pricing_title' => 'Availability & Pricing',
                'pricing_text' => 'Prices, itineraries and availability are confirmed individually. Sending an enquiry does not reserve a trip.',
                'custom_title' => 'Somewhere else in mind?',
                'custom_text' => 'Tell us any destination worldwide and we will put together a proposal for your dates.',
                'custom_button' => 'Plan a Custom Trip',
            ],
            'enquiry_forms' => [
                'flight_title' => 'Air Ticket Enquiry',
                'flight_intro' => 'Tell us where and when you would like to fly. We will check routes and fares and get back to you.',
                'flight_button' => 'Send Flight Enquiry',
                'visa_title' => 'Visa Enquiry',
                'visa_intro' => 'Share your destination and travel plans. Aventra provides advisory and documentation support; visa decisions rest with the embassy.',
                'visa_button' => 'Send Visa Enquiry',
                'study_title' => 'Study Abroad Enquiry',
                'study_intro' => 'Tell us where and what you would like to study and we will guide you through admissions and scholarships.',
                'study_button' => 'Send Study Enquiry',
                'trip_title' => 'Check Availability & Get a Quote',
                'trip_intro' => 'Share your dates and group size. We will check options and send a quotation; this form does not book or reserve travel.',
                'trip_button' => 'Send Trip Enquiry',
                'hotel_title' => 'Hotel Enquiry',
                'hotel_intro' => 'Tell us where and when you need to stay. Rates and availability are confirmed individually.',
                'hotel_button' => 'Send Hotel Enquiry',
                'transfer_title' => 'Airport Transfer Enquiry',
                'transfer_intro' => 'Arrange airport pick-ups, drop-offs and airport-to-hotel transport. Vehicles and prices are confirmed on enquiry.',
                'transfer_button' => 'Send Transfer Enquiry',
                'general_title' => 'Send an Enquiry',
                'general_intro' => 'Tell us what you would like to explore and Aventra will help you understand the next practical step.',
                'general_button' => 'Send Enquiry',
            ],
            'enquiry_emails' => [
                'notify_emails' => 'info@aventraug.com',
                'reply_signature' => "Kind regards,\nAventra International Agency\n+256 732 971247 · info@aventraug.com\nwww.aventraug.com",
            ],
        ];
    }
}
