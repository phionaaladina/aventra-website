<?php

namespace Tests\Feature;

use App\Cms\Blueprints;
use App\Filament\Pages\EditSection;
use App\Models\Page;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SectionEditorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_sidebar_lists_each_page_with_its_sections_in_page_order(): void
    {
        $response = $this->get(EditSection::getUrl(['page' => 'home', 'section' => 'hero']))->assertOk();

        $response->assertSeeInOrder(['Home', '1. Top video banner', '2. Our Travel Services', '3. Flight enquiry', '6. Gorilla trekking feature', '9. Client testimonials', '10. Closing banner', 'Google search settings']);
        $response->assertSeeInOrder(['About Us', '1. Top banner', '6. Closing box']);
        $response->assertSee(['Site-wide settings', 'Contact details', 'Airline logos']);
    }

    public function test_every_section_of_every_page_opens(): void
    {
        foreach (Blueprints::all() as $slug => $blueprint) {
            foreach (array_keys($blueprint->sectionLabels()) as $section) {
                $this->get(EditSection::getUrl(['page' => $slug, 'section' => $section]))->assertOk();
            }
        }
    }

    public function test_saving_a_section_changes_only_that_section(): void
    {
        Page::factory()->slug('about')->create(['content' => ['values' => ['title' => 'Kept value title']]]);

        Livewire::test(EditSection::class, ['page' => 'about', 'section' => 'how'])
            ->assertSchemaStateSet(['content.how.title' => 'How We Work'])
            ->fillForm(['content.how.title' => 'Our Process'])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertNotified();

        $page = Page::query()->where('slug', 'about')->first();
        $this->assertSame('Our Process', $page->section('how')['title']);
        $this->assertSame('Kept value title', $page->section('values')['title']);

        $this->get(route('about'))->assertSee('Our Process')->assertSee('Kept value title');
    }

    public function test_saving_the_internship_programmes_keeps_every_programme_page_working(): void
    {
        Livewire::test(EditSection::class, ['page' => 'internships', 'section' => 'programmes'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertNotNull(Page::query()->where('slug', 'internships')->value('content'));

        $this->get(route('internships.show', 'france'))
            ->assertOk()
            ->assertSee(['Approximately US$810', 'Kitchen / Culinary', 'Submit Application']);
        $this->get(route('internships.show', 'other-seasonal-opportunities'))
            ->assertOk()
            ->assertSee('Submit Enquiry');
    }

    public function test_internships_intro_can_be_edited_from_the_admin(): void
    {
        Livewire::test(EditSection::class, ['page' => 'internships', 'section' => 'intro'])
            ->fillForm(['content.intro.title' => 'Work abroad this year'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get(route('internships'))->assertSee('Work abroad this year');
    }

    public function test_testimonials_added_in_the_admin_show_on_the_home_page(): void
    {
        Livewire::test(EditSection::class, ['page' => 'home', 'section' => 'testimonials'])
            ->fillForm(['content.testimonials.items' => [
                ['quote' => 'They planned our Zanzibar honeymoon perfectly.', 'name' => 'Grace A.', 'detail' => 'Tour package · Zanzibar', 'visible' => true],
                ['quote' => 'Kept in the dashboard only.', 'name' => 'Hidden Client', 'detail' => '', 'visible' => false],
            ]])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get(route('home'))
            ->assertSee('id="testimonials"', false)
            ->assertSee(['They planned our Zanzibar honeymoon perfectly.', 'Grace A.'])
            ->assertDontSee('Hidden Client');

        $saved = Page::query()->where('slug', 'home')->first()->section('testimonials')['items'];
        $this->assertFalse(collect($saved)->firstWhere('name', 'Hidden Client')['visible']);
    }

    public function test_a_photo_can_be_moved_and_zoomed_from_the_admin(): void
    {
        Livewire::test(EditSection::class, ['page' => 'home', 'section' => 'flights'])
            ->assertSchemaStateSet(['content.flights.image_adjust' => false])
            ->fillForm([
                'content.flights.image_adjust' => true,
                'content.flights.image_x' => 30,
                'content.flights.image_y' => 70,
                'content.flights.image_zoom' => 150,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get(route('home'))
            ->assertSee('object-position: 30% 70%;', false)
            ->assertSee('--zoom: 1.5;', false);

        $flights = Page::query()->where('slug', 'home')->first()->content['flights'];
        $this->assertEquals([true, 30, 70, 150], [$flights['image_adjust'], $flights['image_x'], $flights['image_y'], $flights['image_zoom']]);
        $this->assertArrayNotHasKey('image_saved_on', $flights, 'The loading marker should not be saved.');
    }

    public function test_switching_the_adjustment_off_shows_the_photo_as_it_comes(): void
    {
        Page::factory()->slug('home')->create(['content' => ['flights' => ['image_adjust' => true, 'image_x' => 30, 'image_y' => 70, 'image_zoom' => 150]]]);

        Livewire::test(EditSection::class, ['page' => 'home', 'section' => 'flights'])
            ->assertSchemaStateSet(['content.flights.image_adjust' => true, 'content.flights.image_x' => 30.0])
            ->fillForm(['content.flights.image_adjust' => false])
            ->call('save')
            ->assertHasNoFormErrors();

        $flights = Page::query()->where('slug', 'home')->first()->section('flights');
        $this->assertArrayNotHasKey('image_x', $flights);
        $this->assertArrayNotHasKey('image_zoom', $flights);
    }

    public function test_video_speed_and_headline_timing_can_be_set_from_the_admin(): void
    {
        Livewire::test(EditSection::class, ['page' => 'home', 'section' => 'gorillas'])
            ->fillForm(['content.gorillas.video_adjust' => true, 'content.gorillas.video_speed' => 0.75])
            ->call('save')
            ->assertHasNoFormErrors();

        Livewire::test(EditSection::class, ['page' => 'home', 'section' => 'hero'])
            ->assertSchemaStateSet(['content.hero.slide_seconds' => 3.5])
            ->fillForm(['content.hero.slide_seconds' => 6])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get(route('home'))
            ->assertSee('data-speed="0.75"', false)
            ->assertSee('data-slide-seconds="6"', false);
    }

    public function test_an_older_focus_point_carries_over_to_the_sliders(): void
    {
        Livewire::test(EditSection::class, ['page' => 'home', 'section' => 'safari'])
            ->assertSchemaStateSet([
                'content.safari.image_adjust' => true,
                'content.safari.image_x' => 50.0,
                'content.safari.image_y' => 8.0,
            ]);
    }

    public function test_section_cannot_be_saved_with_a_required_field_empty(): void
    {
        Livewire::test(EditSection::class, ['page' => 'about', 'section' => 'how'])
            ->fillForm(['content.how.title' => ''])
            ->call('save')
            ->assertHasFormErrors(['content.how.title' => 'required']);

        $this->assertNull(Page::query()->where('slug', 'about')->value('content'));
    }

    public function test_google_search_settings_are_saved_for_the_page(): void
    {
        Livewire::test(EditSection::class, ['page' => 'faqs', 'section' => EditSection::SEO])
            ->fillForm(['meta_title' => 'Aventra FAQs', 'meta_description' => 'Answers about visas and travel.'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get(route('faqs'))
            ->assertSee('<title>Aventra FAQs</title>', false)
            ->assertSee('content="Answers about visas and travel."', false);
    }

    public function test_unknown_page_or_section_is_not_found(): void
    {
        $this->get(EditSection::getUrl(['page' => 'home', 'section' => 'nope']))->assertNotFound();
        $this->get(EditSection::getUrl(['page' => 'nope', 'section' => 'hero']))->assertNotFound();
        $this->get(EditSection::getUrl(['page' => Page::SITE, 'section' => EditSection::SEO]))->assertNotFound();
    }

    public function test_guest_cannot_open_a_section(): void
    {
        auth()->logout();

        $this->get(EditSection::getUrl(['page' => 'home', 'section' => 'hero']))
            ->assertRedirect(Filament::getLoginUrl());
    }
}
