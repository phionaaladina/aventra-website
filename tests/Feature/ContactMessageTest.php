<?php

namespace Tests\Feature;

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
            ->assertSee('+256 786 306 670')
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
            ->assertSee('href="tel:+256786306670"', false);

        $this->get(route('about'))->assertSee('href="tel:+256393003090"', false);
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
