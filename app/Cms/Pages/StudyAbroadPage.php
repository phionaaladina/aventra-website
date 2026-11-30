<?php

namespace App\Cms\Pages;

use App\Cms\Fields;
use App\Cms\PageBlueprint;
use Filament\Schemas\Components\Fieldset;

class StudyAbroadPage extends PageBlueprint
{
    public function slug(): string
    {
        return 'study-abroad';
    }

    public function name(): string
    {
        return 'Study Abroad';
    }

    public function summary(): string
    {
        return 'Banner, study abroad, China & UK scholarships, IELTS, hospitality internships and closing box.';
    }

    public function routeName(): ?string
    {
        return 'study-abroad';
    }

    public function metaTitle(): string
    {
        return 'Study Abroad | Aventra International Agency';
    }

    public function metaDescription(): string
    {
        return 'Study abroad guidance, China scholarships, UK partial scholarships, IELTS preparation and hospitality internships with Aventra International Agency in Kampala.';
    }

    public function sections(): array
    {
        return [
            $this->section('hero', '1. Top banner', 'The photo banner with the page title.', Fields::pageHero()),
            $this->section('study', '2. Study Abroad', 'The introduction with the tick-list and the student photos.', [
                ...Fields::heading(),
                Fields::paragraph('text', 'Text'),
                Fields::lines('support', 'Tick-list', 'Point'),
                Fields::paragraph('note', 'Small print', rows: 2),
                Fields::text('button', 'Button text', 'Opens the study abroad form.', required: true),
                Fields::photo('image', 'alt', 'Large photo'),
                Fields::photo('inset', 'inset_alt', 'Small round photo'),
                Fields::text('badge_title', 'Badge heading'),
                Fields::text('badge_text', 'Badge text'),
            ]),
            $this->section('scholarships', '3. Scholarships & IELTS', 'The China and UK scholarship cards side by side, with the IELTS panel under them.', [
                ...Fields::heading(intro: true),
                Fieldset::make('China scholarships card')
                    ->schema([
                        Fields::text('china_country', 'Country name on the photo'),
                        Fields::text('china_title', 'Card heading', required: true),
                        Fields::text('china_badge', 'Label on the photo'),
                        Fields::lines('china_facts', 'Key facts (shown as tags)', 'Fact'),
                        Fields::paragraph('china_text', 'Text', 'Leave an empty line between paragraphs.'),
                        Fields::text('china_button', 'Button text', 'Opens the study abroad form.', required: true),
                        Fields::photo('china_image', 'china_alt', 'Photo'),
                    ])
                    ->columnSpanFull(),
                Fieldset::make('UK partial scholarships card')
                    ->schema([
                        Fields::text('uk_country', 'Country name on the photo'),
                        Fields::text('uk_title', 'Card heading', required: true),
                        Fields::text('uk_badge', 'Label on the photo'),
                        Fields::lines('uk_facts', 'Key facts (shown as tags)', 'Fact'),
                        Fields::paragraph('uk_text', 'Text', 'Leave an empty line between paragraphs.'),
                        Fields::text('uk_button', 'Button text', 'Opens the study abroad form.', required: true),
                        Fields::photo('uk_image', 'uk_alt', 'Photo'),
                    ])
                    ->columnSpanFull(),
                Fields::paragraph('scholarships_note', 'Small print under the scholarship cards', rows: 2),
                Fieldset::make('IELTS panel')
                    ->schema([
                        Fields::text('ielts_eyebrow', 'Small heading'),
                        Fields::text('ielts_title', 'Heading', required: true),
                        Fields::text('ielts_badge', 'Label on the photo'),
                        Fields::paragraph('ielts_text', 'Text'),
                        Fields::lines('ielts_skills', 'Skills (shown as tiles)', 'Skill'),
                        Fields::lines('ielts_points', 'What is included (tick-list)', 'Point'),
                        Fields::text('ielts_button', 'Button text', 'Opens the general enquiry form.', required: true),
                        Fields::paragraph('ielts_note', 'Small print', rows: 2),
                        Fields::photo('ielts_image', 'ielts_alt', 'Photo'),
                    ])
                    ->columnSpanFull(),
            ]),
            $this->section('internships', '4. Internships Abroad', 'The hospitality internships.', [
                ...Fields::heading(intro: true),
                Fieldset::make('Hospitality internships')
                    ->schema([
                        Fields::text('hospitality_title', 'Heading', required: true),
                        Fields::text('hospitality_badge', 'Label on the photo'),
                        Fields::paragraph('hospitality_text', 'Text', rows: 2),
                        Fields::text('hospitality_button', 'Button text', 'Goes to the Paid Hospitality Internships page.', required: true),
                        Fields::photo('hospitality_image', 'hospitality_alt', 'Photo'),
                        Fields::photo('hospitality_swap', 'hospitality_swap_alt', 'Second photo (optional, fades in and out)', required: false),
                    ])
                    ->columnSpanFull(),
                Fields::paragraph('note', 'Small print under the internships', rows: 2),
            ]),
            $this->section('cta', '5. Closing box', 'The call to action near the bottom of the page.', Fields::cta()),
        ];
    }

    public function defaults(): array
    {
        return [
            'hero' => [
                'title' => 'Study Abroad',
                'eyebrow' => 'Your education, beyond borders',
                'image' => 'images/students-walking-together-on-a-university-campus.jpg',
                'alt' => 'Four smiling students from different backgrounds walking together on a university campus with their notebooks',
                'position' => 'center 30%',
            ],
            'study' => [
                'eyebrow' => 'International education',
                'title' => 'Study Abroad',
                'text' => 'Aventra helps students consider international education options and prepare for applications. Scholarship opportunities may be fully funded or partial, depending on the institution and opportunity.',
                'support' => [
                    'University and course selection.',
                    'University admissions.',
                    'Fully funded and partial scholarship applications.',
                    'Visa documentation and application guidance.',
                    'IELTS coaching and test scheduling support.',
                    'Travel, accommodation and pre-departure guidance.',
                ],
                'note' => 'Course requirements and scholarship terms vary. Admission, funding and visa approval are not guaranteed.',
                'button' => 'Enquire About Study Abroad',
                'image' => 'images/students-studying-together-in-a-bright-modern-libr.jpg',
                'alt' => 'Students studying together in a bright modern library',
                'inset' => 'images/students-standing-outside-a-modern-educational-bui.jpg',
                'inset_alt' => 'Students standing outside a modern university building',
                'badge_title' => 'Scholarships',
                'badge_text' => 'Fully funded & partial',
            ],
            'scholarships' => [
                'eyebrow' => 'Scholarships and language preparation',
                'title' => 'Scholarships & IELTS',
                'intro' => 'Funding to help you study abroad, and the English test preparation many universities ask for.',
                'china_country' => 'China',
                'china_title' => 'China Fully Funded Scholarships',
                'china_badge' => 'Open now',
                'china_facts' => ['Ongoing Opportunities', 'No Fixed Deadline'],
                'china_text' => "Explore ongoing scholarship opportunities at universities in China. Opportunities are available across different universities and courses, with application timelines varying by programme.\n\nContact us to find out which universities and courses are currently accepting applications, whether you qualify and how to apply.",
                'china_button' => 'Enquire About China Scholarships',
                'china_image' => 'images/scholarships.jpeg',
                'china_alt' => 'Smiling graduates in caps and gowns holding their diplomas',
                'uk_country' => 'United Kingdom',
                'uk_title' => 'UK Partial Scholarships',
                'uk_badge' => 'Open now',
                'uk_facts' => ['Plenty of options', 'Covers part of tuition'],
                'uk_text' => 'Plenty of ongoing partial scholarships at UK universities, reducing your tuition fees. Ask us which universities and courses are open, whether you qualify and how to apply.',
                'uk_button' => 'Enquire About UK Scholarships',
                'uk_image' => 'images/students.jpg',
                'uk_alt' => 'Three students reading books and notes together outside a university building',
                'scholarships_note' => 'Scholarship awards and admission are decided by each institution and are not guaranteed.',
                'ielts_eyebrow' => 'Language preparation',
                'ielts_title' => 'IELTS Preparation',
                'ielts_badge' => 'Flexible online classes',
                'ielts_text' => 'Get ready for all four parts of the IELTS test with coaching that fits around your schedule.',
                'ielts_skills' => ['Listening', 'Reading', 'Writing', 'Speaking'],
                'ielts_points' => ['Mock tests', 'Performance feedback', 'Test strategies', 'Time management', 'Flexible online classes', 'Test scheduling support'],
                'ielts_button' => 'Enquire About IELTS',
                'ielts_note' => 'Coaching does not guarantee a test score or university admission. Test dates are confirmed on enquiry.',
                'ielts_image' => 'images/student-preparing-for-an-examination-with-books-an.jpg',
                'ielts_alt' => 'Student preparing for an examination with books and a laptop',
            ],
            'internships' => [
                'eyebrow' => 'Work and gain experience',
                'title' => 'Internships Abroad',
                'intro' => 'Explore paid hospitality internships abroad. Every opportunity, its requirements and terms are confirmed individually before you apply.',
                'hospitality_title' => 'Paid Hospitality Internships',
                'hospitality_badge' => 'Hotels, restaurants & tourism',
                'hospitality_text' => 'Paid hotel internships in France, Hong Kong and Thailand, plus other seasonal opportunities abroad. See each programme and apply online.',
                'hospitality_button' => 'View Internship Programmes',
                'hospitality_image' => 'images/chef1-web.jpg',
                'hospitality_alt' => 'Two chefs in white uniforms working together in a professional kitchen',
                'hospitality_swap' => 'images/warden-web.jpg',
                'hospitality_swap_alt' => 'Two wildlife wardens in uniform reading trail guides on a forest path',
                'note' => 'Destinations, contract terms and requirements are confirmed for each actual opening. Placement and visa outcomes are not guaranteed.',
            ],
            'cta' => [
                'style' => 'cover',
                'image' => 'images/adults-studying-in-a-modern-library.jpg',
                'position' => null,
                'title' => 'Ready to study abroad?',
                'text' => 'Talk to us about the course and country you have in mind, and we will help you prepare your application and plan your move.',
                'button' => 'Start My Application',
                'interest' => 'Study Abroad',
                'show_faq_link' => true,
            ],
        ];
    }
}
