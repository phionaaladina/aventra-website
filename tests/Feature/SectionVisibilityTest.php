<?php

namespace Tests\Feature;

use App\Filament\Pages\EditSection;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SectionVisibilityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_sections_show_until_turned_off_and_the_switch_starts_on(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('id="popular-trips"', false);

        Livewire::test(EditSection::class, ['page' => 'home', 'section' => 'trips'])
            ->assertFormFieldExists('content.trips.visible')
            ->assertSchemaStateSet(['content.trips.visible' => true]);
    }

    public function test_turning_a_section_off_hides_it_but_keeps_its_content(): void
    {
        Livewire::test(EditSection::class, ['page' => 'home', 'section' => 'trips'])
            ->fillForm(['content.trips.visible' => false, 'content.trips.title' => 'Kept while hidden'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('id="popular-trips"', false)
            ->assertDontSee('Kept while hidden')
            ->assertSee('id="airlines"', false);

        $this->get(EditSection::getUrl(['page' => 'home', 'section' => 'hero']))->assertSee('Hidden');

        Livewire::test(EditSection::class, ['page' => 'home', 'section' => 'trips'])
            ->assertSchemaStateSet(['content.trips.title' => 'Kept while hidden'])
            ->fillForm(['content.trips.visible' => true])
            ->call('save');

        $this->get(route('home'))->assertSee('Kept while hidden');
    }

    public function test_parts_of_a_shared_section_file_and_site_wide_airlines_can_be_hidden(): void
    {
        Page::factory()->slug('tours')->create(['content' => ['explore' => ['visible' => false], 'cta' => ['visible' => false]]]);
        Page::factory()->slug(Page::SITE)->create(['content' => ['airlines' => ['visible' => false]]]);

        $this->get(route('tours'))
            ->assertOk()
            ->assertSee('id="packages"', false)
            ->assertDontSee('explore-banner', false)
            ->assertSee('id="cultural"', false);

        $this->get(route('services'))->assertOk()->assertDontSee('id="airlines"', false);
    }

    public function test_page_banners_contact_details_and_settings_have_no_switch(): void
    {
        Livewire::test(EditSection::class, ['page' => 'home', 'section' => 'hero'])
            ->assertFormFieldDoesNotExist('content.hero.visible');

        Livewire::test(EditSection::class, ['page' => 'contact', 'section' => 'contact'])
            ->assertFormFieldDoesNotExist('content.contact.visible');

        Livewire::test(EditSection::class, ['page' => Page::SITE, 'section' => 'theme'])
            ->assertFormFieldDoesNotExist('content.theme.visible');

        Livewire::test(EditSection::class, ['page' => Page::SITE, 'section' => 'airlines'])
            ->assertFormFieldExists('content.airlines.visible');
    }
}
