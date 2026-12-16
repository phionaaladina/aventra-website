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

    public function test_starting_theme_uses_montserrat_for_all_text(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('css2?family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700&amp;display=swap', false)
            ->assertSee("--font-heading: 'Montserrat', sans-serif;", false)
            ->assertSee("--font-body: 'Montserrat', sans-serif;", false)
            ->assertSee('--heading-weight: 700;', false)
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
            ->assertSee('family=Playfair+Display:ital,wght@0,600;0,700;1,700', false)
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

    public function test_migration_switches_saved_fonts_to_montserrat_and_keeps_a_custom_highlight_colour(): void
    {
        $site = Page::factory()->slug(Page::SITE)->create(['content' => ['theme' => [
            'heading_font' => 'manrope',
            'body_font' => 'dm-sans',
            'hero_highlight_colour' => '#F0B545',
        ]]]);
        $migration = require database_path('migrations/2026_12_15_090000_use_montserrat_for_all_text.php');

        $migration->up();

        $this->assertSame(
            ['montserrat', 'montserrat', '#ffc400'],
            [$site->refresh()->content['theme']['heading_font'], $site->content['theme']['body_font'], $site->content['theme']['hero_highlight_colour']],
        );

        $site->update(['content' => ['theme' => ['heading_font' => 'lora', 'body_font' => 'lora', 'hero_highlight_colour' => '#123456']]]);
        $migration->up();

        $this->assertSame('#123456', $site->refresh()->content['theme']['hero_highlight_colour']);
    }
}
