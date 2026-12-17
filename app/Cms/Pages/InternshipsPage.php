<?php

namespace App\Cms\Pages;

use App\Cms\Fields;
use App\Cms\PageBlueprint;
use Filament\Forms\Components\Select;

/**
 * Paid Hospitality Internships: the overview page with every programme, and the content of each programme's own page
 * (France, Hong Kong, Thailand and other seasonal opportunities), including its application form.
 */
class InternshipsPage extends PageBlueprint
{
    /**
     * The programme list is the whole page, so its parts always show.
     */
    public function canHide(string $key): bool
    {
        return false;
    }

    public function slug(): string
    {
        return 'internships';
    }

    public function name(): string
    {
        return 'Paid Hospitality Internships';
    }

    public function summary(): string
    {
        return 'Banner, introduction, the internship programmes (each with its own page and application form) and small print.';
    }

    public function routeName(): ?string
    {
        return 'internships';
    }

    public function metaTitle(): string
    {
        return 'Paid Hospitality Internships Abroad | Aventra International Agency';
    }

    public function metaDescription(): string
    {
        return 'Paid hospitality internships in France, Hong Kong and Thailand, plus seasonal opportunities abroad. Apply online with Aventra International Agency in Kampala.';
    }

    public function sections(): array
    {
        return [
            $this->section('hero', '1. Top banner', 'The photo banner with the page title.', Fields::pageHero()),
            $this->section('intro', '2. Introduction', 'The heading and text above the programmes.', Fields::heading(intro: true)),
            $this->section('programmes', '3. Programmes', 'One row per programme on the overview page. Each programme also has its own page with its details and application form.', [
                Fields::cards('items', 'Programmes', 'Programme', [
                    Fields::keep('slug'),
                    Fields::text('country', 'Country or programme name', 'Also used in the web address of its page, e.g. /paid-hospitality-internships/france.', required: true),
                    Fields::text('summary', 'Short text on the overview page', required: true),
                    Fields::paragraph('text', 'Programme description', 'Shown on the programme’s own page. Leave an empty line between paragraphs.', rows: 6, required: true),
                    Fields::lines('facts', 'Key facts', 'Fact', 'Write each as "Label: value", e.g. "Age: 18–29 years".'),
                    Fields::lines('placements', 'Placements (choices on the application form)', 'Placement'),
                    Fields::photo('image', 'alt', 'Photo'),
                    Fields::photo('inset', 'inset_alt', 'Small round photo (optional)', required: false),
                    Select::make('form')
                        ->label('Application form')
                        ->options([
                            'application' => 'Internship application form (date of birth, placement, school, education level)',
                            'seasonal' => 'Seasonal opportunity enquiry form (area of interest and a message)',
                        ])
                        ->required(),
                    Fields::text('button', 'Button text', 'The button that jumps to the form, e.g. "Apply Now".', required: true),
                ], titleKey: 'country'),
            ]),
            $this->section('application', '4. Application forms', 'The headings above the forms on each programme page.', [
                Fields::text('application_title', 'Internship application form heading', required: true),
                Fields::paragraph('application_intro', 'Internship application form text', rows: 2),
                Fields::text('application_button', 'Internship application submit button', required: true),
                Fields::text('seasonal_title', 'Seasonal enquiry form heading', required: true),
                Fields::paragraph('seasonal_intro', 'Seasonal enquiry form text', rows: 2),
                Fields::text('seasonal_button', 'Seasonal enquiry submit button', required: true),
            ]),
            $this->section('note', '5. Small print', 'The note at the bottom of the overview and programme pages.', [
                Fields::paragraph('text', 'Small print', rows: 2),
            ]),
            $this->section('labels', '6. Small headings and buttons', 'The short headings and button words around the programmes.', [
                Fields::text('programme_button', 'Button on each programme', required: true),
                Fields::text('facts_title', 'Heading above the key facts', required: true),
                Fields::text('others_eyebrow', 'Small line above the other programmes'),
                Fields::text('others_title', 'Heading above the other programmes', required: true),
                Fields::text('others_button', 'Link to all programmes', required: true),
            ]),
        ];
    }

    public function defaults(): array
    {
        return [
            'hero' => [
                'title' => 'Paid Hospitality Internships',
                'eyebrow' => 'Gain international hotel experience while you earn',
                'image' => 'images/chef1.jpg',
                'alt' => 'Two chefs in white uniforms working together in a professional kitchen',
                'position' => null,
            ],
            'intro' => [
                'eyebrow' => '',
                'title' => 'Choose your internship programme',
                'intro' => 'Gain paid work experience in France, Hong Kong, Thailand and beyond. Choose a programme to see its requirements and apply.',
            ],
            'programmes' => [
                'items' => [
                    [
                        'slug' => 'france', 'country' => 'France',
                        'summary' => 'Paid hotel internship in Kitchen and Culinary or Food and Beverage Service.',
                        'text' => 'Gain practical international hospitality experience through a paid internship in France, working alongside professionals in a hotel environment. Opportunities are available in Kitchen and Culinary, as well as Food and Beverage Service.',
                        'facts' => ['Age: 18–29 years', 'Duration: 6–12 months', 'Monthly Salary: Approximately US$810', 'Accommodation: Provided', 'Meals: Provided'],
                        'placements' => ['Kitchen / Culinary', 'Food and Beverage Service'],
                        'image' => 'images/chef1-web.jpg', 'alt' => 'Two chefs in white uniforms working together in a professional kitchen',
                        'form' => 'application', 'button' => 'Apply Now',
                    ],
                    [
                        'slug' => 'hong-kong', 'country' => 'Hong Kong',
                        'summary' => 'Paid hotel internship in Kitchen, Food and Beverage, Front Office or Housekeeping.',
                        'text' => "Gain practical international hospitality experience in a hotel environment in Hong Kong, working alongside hospitality professionals and developing valuable industry skills.\n\nAvailable placements include Kitchen and Culinary, Food and Beverage Service, Front Office and Housekeeping.",
                        'facts' => ['Age: 18 to 35 years', 'Eligibility: Currently enrolled hospitality students and recent graduates.', 'Duration: 6 to 12 months', 'Monthly Salary: US$1,960'],
                        'placements' => ['Kitchen and Culinary', 'Food and Beverage Service', 'Front Office', 'Housekeeping'],
                        'image' => 'images/receptionist-at-a-hotel-front-desk.jpg', 'alt' => 'Receptionist welcoming guests at a hotel front desk',
                        'form' => 'application', 'button' => 'Apply Now',
                    ],
                    [
                        'slug' => 'thailand', 'country' => 'Thailand',
                        'summary' => 'Full time paid internship at 4 and 5 star hotels and resorts.',
                        'text' => 'Gain practical hospitality experience through a full time paid internship at established 4 star and 5 star hotels and resorts in Thailand. Opportunities are available in Food and Beverage Service, Front Office, Housekeeping and Culinary Arts.',
                        'facts' => [
                            'Age: 18 to 35 years',
                            'Eligibility: Applicants must be currently enrolled in a hospitality programme.',
                            'Duration: 6 to 12 months',
                            'Monthly Salary: US$450',
                            'Meals: Free meals while on duty.',
                            'Accommodation: Free accommodation outside Bangkok. Participants placed in Bangkok arrange their own accommodation, with housing assistance available.',
                        ],
                        'placements' => ['Food and Beverage Service', 'Front Office', 'Housekeeping', 'Culinary Arts'],
                        'image' => 'images/thailand.jpg', 'alt' => 'Wooden longtail boat on a white-sand beach below limestone cliffs in Thailand',
                        'form' => 'application', 'button' => 'Apply Now',
                    ],
                    [
                        'slug' => 'other-seasonal-opportunities', 'country' => 'Seasonal Opportunities',
                        'summary' => 'Seasonal programmes in hospitality, agriculture and other fields.',
                        'text' => "Explore a variety of international seasonal programmes across different countries and industries. Opportunities may include hospitality, agriculture and other fields, depending on available programmes.\n\nEach opportunity comes with its own programme details, eligibility requirements and duration, giving applicants the chance to gain international exposure, develop practical skills and experience new destinations.",
                        'facts' => [],
                        'placements' => [],
                        'image' => 'images/warden-web.jpg', 'alt' => 'Two wildlife wardens in uniform reading trail guides on a forest path',
                        'form' => 'seasonal', 'button' => 'Enquire Now',
                    ],
                ],
            ],
            'application' => [
                'application_title' => 'Apply online',
                'application_intro' => 'Complete the form below and your application will be sent directly to Aventra for review. We will contact you about the next steps.',
                'application_button' => 'Submit Application',
                'seasonal_title' => 'Tell us what you are looking for',
                'seasonal_intro' => 'Send us your details and the kind of opportunity you are interested in, and we will let you know what is available.',
                'seasonal_button' => 'Submit Enquiry',
            ],
            'note' => [
                'text' => 'Placements, contract terms and requirements are confirmed for each actual opening. Placement and visa outcomes are not guaranteed.',
            ],
            'labels' => [
                'programme_button' => 'View Programme',
                'facts_title' => 'Programme at a glance',
                'others_eyebrow' => 'More programmes',
                'others_title' => 'Other paid hospitality internships',
                'others_button' => 'View all programmes',
            ],
        ];
    }
}
