<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_shows_only_approved_contact_details(): void
    {
        $response = $this->get(route('contact'));

        $response->assertOk()
            ->assertSee('Send a general message')
            ->assertSee('+256 732 971247')
            ->assertSee('info@aventraug.com')
            ->assertSee('www.aventraug.com')
            ->assertDontSee('sales@aventraug.com')
            ->assertDontSee('christine@aventraug.com');
    }

    public function test_both_phone_numbers_show_with_call_links_on_every_page(): void
    {
        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('+256 393 003 090')
            ->assertSee('href="tel:+256393003090"', false)
            ->assertSee('href="tel:+256732971247"', false);

        $this->get(route('about'))->assertSee('href="tel:+256393003090"', false);
    }

    public function test_the_old_main_number_is_replaced_and_the_landline_stands_alone(): void
    {
        $site = Page::query()->updateOrCreate(['slug' => Page::SITE], ['content' => [
            'contact' => ['phone' => '+256 786 306 670', 'phone_2' => '+256 393 003 090 / +256 732 971247'],
            'enquiry_emails' => ['reply_signature' => "Kind regards,\n+256 786 306 670"],
        ]]);
        $faqs = Page::query()->updateOrCreate(['slug' => 'faqs'], ['content' => ['faqs' => ['items' => [['question' => 'Contact?', 'answer' => 'Use the form, call +256 786 306 670, or WhatsApp +256 732 971 247.']]]]]);

        (require database_path('migrations/2026_12_17_090000_replace_main_phone_number.php'))->up();

        $this->assertSame(['+256 732 971247', '+256 393 003 090'], [$site->refresh()->content['contact']['phone'], $site->content['contact']['phone_2']]);
        $this->assertStringEndsWith('+256 732 971247', $site->content['enquiry_emails']['reply_signature']);
        $this->assertSame('Use the form, or call or WhatsApp +256 732 971247.', $faqs->refresh()->content['faqs']['items'][0]['answer']);
    }

    public function test_general_message_from_the_contact_form_is_saved(): void
    {
        $response = $this->postJson(route('enquiries.store'), [
            'form_type' => 'general',
            'programme_interest' => 'General message',
            'full_name' => 'Jane Traveller',
            'phone' => '+256 700 000 000',
            'email' => 'jane@example.com',
            'message' => 'I would like to know more about your services.',
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('enquiries', [
            'form_type' => 'general enquiry',
            'full_name' => 'Jane Traveller',
            'programme_interest' => 'General message',
            'message' => 'I would like to know more about your services.',
        ]);
    }

    public function test_contact_form_labels_the_message_with_the_requested_interest(): void
    {
        $this->get(route('contact', ['interest' => 'Safaris']))
            ->assertOk()
            ->assertSee('name="programme_interest" value="Safaris"', false);
    }
}
