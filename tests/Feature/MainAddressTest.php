<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MainAddressTest extends TestCase
{
    use RefreshDatabase;

    public function test_www_visits_move_permanently_to_the_same_page_without_www(): void
    {
        $this->get('https://www.aventraug.com/')->assertStatus(301)->assertRedirect('https://aventraug.com/');

        $this->get('https://www.aventraug.com/tour-packages?from=google')
            ->assertStatus(301)
            ->assertRedirect('https://aventraug.com/tour-packages?from=google');
    }

    public function test_the_main_address_is_served_and_named_as_the_one_google_should_show(): void
    {
        $this->get('https://aventraug.com/about?from=google')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="https://aventraug.com/about">', false);
    }

    public function test_a_form_sent_from_an_open_www_page_is_not_redirected(): void
    {
        $this->postJson('https://www.aventraug.com/enquiries', [])->assertUnprocessable();
    }
}
