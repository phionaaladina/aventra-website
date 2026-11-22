<?php

namespace App\Cms\Pages;

use App\Cms\Fields;
use App\Cms\PageBlueprint;

class FaqsPage extends PageBlueprint
{
    public function slug(): string
    {
        return 'faqs';
    }

    public function name(): string
    {
        return 'FAQs';
    }

    public function summary(): string
    {
        return 'Banner, questions and answers, and closing box.';
    }

    public function routeName(): ?string
    {
        return 'faqs';
    }

    public function metaTitle(): string
    {
        return 'FAQs | Aventra International Agency';
    }

    public function metaDescription(): string
    {
        return 'Answers to common questions about Aventra programs, scholarships, internships, visas and travel services.';
    }

    public function sections(): array
    {
        return [
            $this->section('hero', '1. Top banner', 'The photo banner with the page title.', Fields::pageHero()),
            $this->section('faqs', '2. Questions and answers', 'Visitors click a question to open its answer. Use the arrows to change the order.', [
                Fields::cards('items', 'Questions', 'Question', [
                    Fields::text('question', 'Question', required: true)->columnSpanFull(),
                    Fields::paragraph('answer', 'Answer', required: true),
                ], 'question'),
            ]),
            $this->section('cta', '3. Closing box', 'The call to action near the bottom of the page.', Fields::cta()),
        ];
    }

    public function defaults(): array
    {
        return [
            'hero' => [
                'title' => 'Frequently Asked Questions',
                'eyebrow' => 'Clear answers',
                'image' => 'images/open-passport-with-travel-stamps.jpg',
                'alt' => 'Open passport with travel stamps',
                'position' => null,
            ],
            'faqs' => [
                'items' => [
                    ['question' => 'How do I start a Study Abroad or China scholarship enquiry?', 'answer' => 'Share your academic background, course interests and preferred destination. Aventra reports ongoing China scholarship opportunities without a fixed deadline; enquire for current eligibility, requirements and application details. Admission and funding are not guaranteed.'],
                    ['question' => 'Who can enquire about Agriculture Paid Internships?', 'answer' => 'Aventra’s programme information describes applicants aged 21–35 who are physically fit, have basic agricultural experience or a passion to learn, and are willing to work abroad legally under a contract. Confirm requirements for a specific opportunity.'],
                    ['question' => 'What does IELTS preparation cover?', 'answer' => 'Support can cover Listening, Reading, Writing, Speaking, mock tests, feedback and test strategies. Coaching does not guarantee a score or admission.'],
                    ['question' => 'Are careers abroad confirmed vacancies?', 'answer' => 'No. Careers abroad are enquiry pathways, not advertised openings. Employers, eligibility, permits and role conditions must be verified for a particular opportunity.'],
                    ['question' => 'Can Aventra help with flights, hotels and airport transfers?', 'answer' => 'Yes, you can enquire about air ticketing, accommodation and airport pick-ups or drop-offs. Flights, property availability and transfer arrangements require individual confirmation.'],
                    ['question' => 'Is visa approval guaranteed?', 'answer' => 'No. Aventra provides advisory and documentation assistance; the relevant embassy or high commission makes the visa decision.'],
                    ['question' => 'How do I request a tour or wildlife safari quote?', 'answer' => 'Select a destination and enter your preferred dates, traveller count and requirements in the destination enquiry form. Aventra can then check availability and provide a quotation. Submitting the form does not confirm a booking.'],
                    ['question' => 'Are tour dates, safari inclusions or prices confirmed?', 'answer' => 'No fixed departures or prices have been supplied for publication. Dates, itineraries, accommodation and inclusions depend on the specific proposal; enquire for current options.'],
                    ['question' => 'What documents or eligibility requirements will I need?', 'answer' => 'They depend on the programme, destination and relevant institution or authority. Contact Aventra about your chosen route before preparing or submitting documents; do not send sensitive identity documents through these forms.'],
                    ['question' => 'How can I contact Aventra about an enquiry?', 'answer' => 'Use the relevant enquiry form, email info@aventraug.com, or call or WhatsApp +256 786 306 670.'],
                ],
            ],
            'cta' => [
                'style' => 'plain',
                'image' => null,
                'title' => 'Still have a question?',
                'text' => 'If you could not find your answer here, our team is happy to help by phone, email or WhatsApp.',
                'button' => 'Ask Our Team',
                'interest' => null,
                'show_faq_link' => false,
            ],
        ];
    }
}
