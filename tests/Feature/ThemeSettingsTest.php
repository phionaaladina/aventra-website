<?php

namespace Tests\Feature;

use App\Filament\Pages\EditSection;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ThemeSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_starting_theme_uses_manrope_headings_and_loads_dm_sans(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700', false)
            ->assertSee('family=Manrope:ital,wght@0,400;0,500;0,600;0,700;0,800', false)
            ->assertSee('--heading-weight: 700;', false)
            ->assertDontSee('family=Fraunces', false)
            ->assertDontSee('--font-heading:', false)
            ->assertSee('--teal: #168f98; --ink: #168f98;', false);
    }

    public function test_fonts_and_colours_saved_in_the_admin_restyle_the_website(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(EditSection::class, ['page' => Page::SITE, 'section' => 'theme'])
            ->fillForm([
                'content.theme.heading_font' => 'playfair-display',
                'content.theme.heading_weight' => '700',
                'content.theme.heading_italic' => true,
                'content.theme.heading_size' => '1.08',
                'content.theme.body_font' => 'poppins',
                'content.theme.body_size' => '1.225rem',
                'content.theme.brand_colour' => '#0a5c63',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('family=Playfair+Display:ital,wght@1,700', false)
            ->assertSee('family=Poppins:ital,wght@', false)
            ->assertSee("--font-heading: 'Playfair Display', Georgia, serif; --heading-weight: 700; --heading-style: italic; --heading-scale: 1.08; --font-body: 'Poppins', sans-serif;", false)
            ->assertSee('--body-size: 1.225rem;', false)
            ->assertSee('--teal: #0a5c63; --ink: #0a5c63;', false);
    }

    public function test_unknown_fonts_and_bad_colours_saved_directly_fall_back_to_the_defaults(): void
    {
        Page::factory()->slug(Page::SITE)->create(['content' => ['theme' => [
            'heading_font' => "x'; } body { display: none",
            'brand_colour' => 'red; } body { display: none',
        ]]]);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('display: none', false)
            ->assertSee('--teal: #168f98;', false);
    }
}
