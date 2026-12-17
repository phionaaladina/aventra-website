<?php

namespace Tests\Feature;

use App\Filament\Pages\EditSection;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SiteWordingSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    /**
     * Open a section in the admin, optionally change some of it, and save.
     *
     * @param  array<string, mixed>  $changes
     */
    private function saveSection(string $section, array $changes = [], string $page = Page::SITE): Testable
    {
        $editor = Livewire::test(EditSection::class, ['page' => $page, 'section' => $section]);

        if ($changes !== []) {
            $editor->fillForm(collect($changes)->mapWithKeys(fn (mixed $value, string $key): array => ["content.{$section}.{$key}" => $value])->all());
        }

        return $editor->call('save');
    }

    private function withoutTokens(TestResponse $response): string
    {
        return preg_replace('/(name="csrf-token" content|name="_token" value)="[^"]*"/', '', $response->assertOk()->getContent());
    }

    #[DataProvider('settingsSections')]
    public function test_saving_a_section_without_changing_it_leaves_the_website_as_it_was(string $page, string $section): void
    {
        $routes = [route('home'), route('contact'), route('internships.show', 'france')];
        $before = array_map(fn (string $url): string => $this->withoutTokens($this->get($url)), $routes);

        $this->saveSection($section, page: $page)->assertHasNoFormErrors();

        $this->assertArrayHasKey($section, Page::query()->where('slug', $page)->value('content'));
        $this->assertSame($before, array_map(fn (string $url): string => $this->withoutTokens($this->get($url)), $routes));
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function settingsSections(): array
    {
        return [
            'menu' => ['site', 'menu'],
            'footer' => ['site', 'footer'],
            'labels' => ['site', 'labels'],
            'pop-ups' => ['site', 'enquiry_forms'],
            'choices' => ['site', 'form_choices'],
            'messages' => ['site', 'form_messages'],
            'analytics' => ['site', 'analytics'],
            'internship labels' => ['internships', 'labels'],
        ];
    }

    public function test_the_menu_can_be_changed_from_the_admin(): void
    {
        $this->saveSection('menu', [
            'items' => [
                ['label' => 'Welcome', 'link' => 'home', 'dropdown' => 'none', 'children' => []],
                ['label' => 'Trips', 'link' => 'safaris', 'dropdown' => 'list', 'children' => [['label' => 'Our blog', 'link' => 'https://example.com/blog']]],
            ],
            'button_label' => 'Talk to us',
            'button_link' => 'faqs',
        ])->assertHasNoFormErrors();

        $this->get(route('home'))
            ->assertSeeInOrder(['aria-current="page" >Welcome', '>Trips</a>', 'href="https://example.com/blog"', 'Our blog', 'href="'.route('faqs').'"', 'Talk to us'], false)
            ->assertDontSee('class="dropdown-link" href="'.route('safaris').'#regional-safaris"', false);
    }

    public function test_a_menu_too_long_for_the_screen_is_refused(): void
    {
        $this->saveSection('menu', ['items' => array_fill(0, 4, ['label' => str_repeat('a', 25), 'link' => 'home', 'dropdown' => 'none', 'children' => []])])
            ->assertHasFormErrors(['content.menu.items']);
    }

    public function test_an_unsafe_address_is_refused(): void
    {
        $this->saveSection('menu', ['button_link' => 'javascript:alert(1)'])->assertHasFormErrors(['content.menu.button_link']);
    }

    public function test_a_programme_added_in_the_admin_appears_in_the_menu(): void
    {
        $programmes = Page::forSlug('internships')->items('programmes', 'items');
        $programmes[] = [...$programmes[0], 'slug' => null, 'country' => 'Mauritius'];
        Page::factory()->slug('internships')->create(['content' => ['programmes' => ['items' => $programmes]]]);

        $this->get(route('about'))->assertSee('class="dropdown-link" href="'.route('internships.show', 'mauritius').'"', false);
    }

    public function test_the_footer_can_be_changed_from_the_admin(): void
    {
        $this->saveSection('footer', [
            'links_heading' => 'Explore',
            'links' => [['label' => 'Work in France', 'link' => 'internships/france']],
            'show_airtel' => false,
            'show_mtn' => false,
        ])->assertHasNoFormErrors();

        $this->get(route('home'))
            ->assertSee(['Explore', 'payment-tile-cards'])
            ->assertSee('<a class="footer-nav-link" href="'.route('internships.show', 'france').'">Work in France</a>', false)
            ->assertDontSee(['Quick links', 'payment-tile-airtel', 'payment-tile-mtn']);
    }

    public function test_the_thank_you_message_is_shown_safely_with_its_line_breaks(): void
    {
        $this->saveSection('form_messages', ['thanks_text' => "We reply <b>today</b>.\nTalk soon."])->assertHasNoFormErrors();

        $this->get(route('home'))->assertSee("We reply &lt;b&gt;today&lt;/b&gt;.<br />\nTalk soon.", false);
    }

    public function test_form_choices_can_be_changed_and_the_first_is_picked_when_the_usual_one_is_gone(): void
    {
        $this->saveSection('form_choices', ['travel_class' => [['text' => 'Comfort'], ['text' => 'Business']]])->assertHasNoFormErrors();

        $this->get(route('home'))
            ->assertSee('value="Comfort" checked', false)
            ->assertDontSee('Premium Economy');
    }

    public function test_the_tracking_code_can_be_changed_or_switched_off(): void
    {
        $this->saveSection('analytics', ['measurement_id' => "G-1'); alert(1"])->assertHasFormErrors(['content.analytics.measurement_id']);

        $this->saveSection('analytics', ['measurement_id' => 'G-ABCDE12345'])->assertHasNoFormErrors();
        $this->get('https://aventraug.com/')->assertSee('gtag/js?id=G-ABCDE12345', false);

        $this->saveSection('analytics', ['measurement_id' => ''])->assertHasNoFormErrors();
        $this->get('https://aventraug.com/')->assertDontSee('googletagmanager');
    }
}
