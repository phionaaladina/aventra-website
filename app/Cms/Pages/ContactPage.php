<?php

namespace App\Cms\Pages;

use App\Cms\Fields;
use App\Cms\PageBlueprint;

class ContactPage extends PageBlueprint
{
    /**
     * The contact details are the whole page, so they always show.
     */
    public function canHide(string $key): bool
    {
        return false;
    }

    public function slug(): string
    {
        return 'contact';
    }

    public function name(): string
    {
        return 'Contact';
    }

    public function summary(): string
    {
        return 'Contact page heading, background photo and message form text. Phone, email and address are in Site-wide settings.';
    }

    public function routeName(): ?string
    {
        return 'contact';
    }

    public function metaTitle(): string
    {
        return 'Contact Us | Aventra International Agency';
    }

    public function metaDescription(): string
    {
        return 'Contact Aventra International Agency Ltd at Aponye Complex, Ntinda, Kampala by phone, email, WhatsApp or the online enquiry form.';
    }

    public function sections(): array
    {
        return [
            $this->section('contact', '1. Contact section', 'The whole Contact page: heading and details on the left, message form on the right. The phone, email and address come from Site-wide settings.', [
                ...Fields::heading(intro: true),
                Fields::image('image', 'Background photo', 'Shown faintly behind the page under a white wash.', required: true),
                Fields::adjust('image'),
                Fields::text('whatsapp_button', 'WhatsApp button text', required: true),
                Fields::text('form_title', 'Form heading', required: true),
                Fields::paragraph('form_intro', 'Form note', rows: 2),
                Fields::text('form_button', 'Send button text', required: true),
            ]),
        ];
    }

    public function defaults(): array
    {
        return [
            'contact' => [
                'eyebrow' => 'Let’s plan your next step',
                'title' => 'Contact Us',
                'intro' => 'For a particular service, use its dedicated form. For a general question, contact our team here.',
                'image' => 'images/contact-bg.jpg',
                'whatsapp_button' => 'Enquire on WhatsApp',
                'form_title' => 'Send a general message',
                'form_intro' => 'Required fields are marked *. Please do not include passport numbers, payment details or medical information.',
                'form_button' => 'Send message',
            ],
        ];
    }
}
