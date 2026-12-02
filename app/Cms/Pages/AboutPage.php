<?php

namespace App\Cms\Pages;

use App\Cms\Fields;
use App\Cms\PageBlueprint;

class AboutPage extends PageBlueprint
{
    public function slug(): string
    {
        return 'about';
    }

    public function name(): string
    {
        return 'About Us';
    }

    public function summary(): string
    {
        return 'Banner, about Aventra, welcome note, core values, how we work and closing box.';
    }

    public function routeName(): ?string
    {
        return 'about';
    }

    public function metaTitle(): string
    {
        return 'About Us | Aventra International Agency';
    }

    public function metaDescription(): string
    {
        return 'Learn about Aventra International Agency Ltd, a Kampala-based education, travel and career consultancy, and how we support clients step by step.';
    }

    public function sections(): array
    {
        return [
            $this->section('hero', '1. Top banner', 'The photo banner with the page title.', Fields::pageHero()),
            $this->section('about', '2. About Aventra', 'The photo of the agent with the company introduction.', [
                ...Fields::heading(),
                Fields::lines('paragraphs', 'Paragraphs', 'Paragraph'),
                Fields::text('button', 'Button text', 'Goes to the Contact page.', required: true),
                Fields::photo('image', 'alt', 'Photo'),
            ]),
            $this->section('welcome', '3. Welcome note', 'The "Your dreams, beyond borders" note over the wide photo.', [
                ...Fields::heading(),
                Fields::paragraph('text', 'Text'),
                Fields::image('image', 'Background photo', 'A wide photo with open sky on the right, where the text sits.', required: true),
                Fields::adjust('image'),
                Fields::cards('points', 'Points with icons', 'Point', [
                    Fields::text('label', 'Point', required: true),
                    Fields::icon(),
                ], 'label'),
                Fields::text('signoff', 'Sign-off line'),
            ]),
            $this->section('values', '4. Core values', 'The row of value "pills".', [
                ...Fields::heading(),
                Fields::lines('items', 'Values', 'Value'),
            ]),
            $this->section('how', '5. How we work', 'The three numbered steps and the notice under them.', [
                Fields::text('title', 'Heading', required: true),
                Fields::cards('steps', 'Steps', 'Step', [
                    Fields::text('title', 'Step heading', required: true),
                    Fields::paragraph('text', 'Step text', rows: 2),
                ]),
                Fields::paragraph('notice', 'Notice (yellow box)'),
            ]),
            $this->section('cta', '6. Closing box', 'The call to action near the bottom of the page.', Fields::cta()),
        ];
    }

    public function defaults(): array
    {
        return [
            'hero' => [
                'title' => 'About Us',
                'eyebrow' => 'Who we are',
                'image' => 'images/about-hero.jpg',
                'alt' => 'Two smiling young professionals reviewing plans on a tablet outside an office',
                'position' => 'center 30%',
            ],
            'about' => [
                'eyebrow' => 'About us',
                'title' => 'About Aventra',
                'paragraphs' => [
                    'Aventra International Agency Ltd is a Uganda-based international travel and tourism agency serving individuals, families, groups and organisations.',
                    'Our approach combines personalised guidance, transparency and dependable support across travel, education and career enquiries.',
                    'From air ticketing, visas, hotels and airport transfers to tour packages, safaris, study abroad and hospitality internships, we support clients from their first consultation through the relevant application, preparation or booking process.',
                ],
                'button' => 'Talk to Aventra',
                'image' => 'images/airticket2-large.jpg',
                'alt' => 'Smiling Aventra travel agent at his desk handing over an air ticket',
            ],
            'welcome' => [
                'eyebrow' => 'A welcome from Aventra',
                'title' => 'Your dreams, beyond borders.',
                'text' => 'Studying, working or travelling abroad can feel overwhelming. We make every step clearer, whether you are a student, a professional or a traveller.',
                'image' => 'images/travel.jpg',
                'points' => [
                    ['label' => 'Honest guidance', 'icon' => 'shield'],
                    ['label' => 'Step-by-step support', 'icon' => 'lightbulb'],
                    ['label' => 'Real opportunities worldwide', 'icon' => 'globe'],
                ],
                'signoff' => 'Let’s build your future together.',
            ],
            'values' => [
                'eyebrow' => 'What guides us',
                'title' => 'Our Core Values',
                'items' => ['Integrity', 'Transparency', 'Professionalism', 'Personalised Guidance', 'Reliability', 'Commitment to Client Support'],
            ],
            'how' => [
                'title' => 'How We Work',
                'steps' => [
                    ['title' => 'Consultation & Personalised Advisory', 'text' => 'We understand the client’s needs and provide relevant guidance based on the selected programme or service.'],
                    ['title' => 'Preparation & Application', 'text' => 'We assist with relevant preparation, documentation, applications, interviews, bookings or other necessary steps.'],
                    ['title' => 'Placement, Travel & Support', 'text' => 'We support the relevant booking, travel or placement process and provide appropriate assistance.'],
                ],
                'notice' => 'Important: Admission, employment, placement and visa approval are not guaranteed. Requirements and decisions depend on the relevant institution, organisation or authority.',
            ],
            'cta' => [
                'style' => 'photo',
                'image' => 'images/travel1.jpg',
                'title' => 'Start your journey with Aventra',
                'text' => 'Whether you are planning to study, work or travel abroad, talk to our Kampala team and we will guide you from the very first step.',
                'button' => 'Talk to Our Team',
                'interest' => null,
                'show_faq_link' => true,
            ],
        ];
    }
}
