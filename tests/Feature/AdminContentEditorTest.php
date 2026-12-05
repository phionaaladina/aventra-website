<?php

namespace Tests\Feature;

use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Filament\Resources\Pages\PageResource;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Models\Enquiry;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminContentEditorTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_sent_to_the_login_page(): void
    {
        $this->get(PageResource::getUrl('index'))
            ->assertRedirect(route('filament.admin.auth.login'));
    }

    public function test_admin_sees_every_website_page_in_the_list(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(PageResource::getUrl('index'))
            ->assertOk()
            ->assertSee(['Home', 'About Us', 'Our Services', 'Tour Packages', 'Safaris', 'Study Abroad', 'Paid Hospitality Internships', 'FAQs', 'Contact', 'Site-wide settings']);

        $this->assertSame(10, Page::query()->count());
    }

    public function test_every_page_edit_form_opens(): void
    {
        $this->actingAs(User::factory()->create());
        Page::createMissing();

        foreach (Page::query()->get() as $page) {
            $this->get(PageResource::getUrl('edit', ['record' => $page]))
                ->assertOk()
                ->assertSee('Edit: '.$page->blueprint()->name());
        }
    }

    public function test_edit_form_starts_with_the_content_shown_on_the_website(): void
    {
        $this->actingAs(User::factory()->create());
        $page = Page::factory()->slug('about')->create();

        Livewire::test(EditPage::class, ['record' => $page->getRouteKey()])
            ->assertOk()
            ->assertSchemaStateSet([
                'content.values.title' => 'Our Core Values',
                'content.hero.title' => 'About Us',
            ]);
    }

    public function test_saving_the_form_updates_the_website(): void
    {
        $this->actingAs(User::factory()->create());
        $page = Page::factory()->slug('about')->create();

        Livewire::test(EditPage::class, ['record' => $page->getRouteKey()])
            ->fillForm([
                'content.values.title' => 'What we stand for',
                'meta_title' => 'About Aventra',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('What we stand for', $page->fresh()->section('values')['title']);

        $this->get(route('about'))
            ->assertSee('What we stand for')
            ->assertSee('<title>About Aventra</title>', false);
    }

    public function test_saving_without_changes_keeps_photos_lists_and_hidden_values(): void
    {
        $this->actingAs(User::factory()->create());
        Page::createMissing();

        foreach (['home', 'services', 'study-abroad', Page::SITE] as $slug) {
            $page = Page::forSlug($slug);

            Livewire::test(EditPage::class, ['record' => $page->getRouteKey()])
                ->call('save')
                ->assertHasNoFormErrors();
        }

        $home = Page::query()->where('slug', 'home')->first();
        $this->assertSame('images/leopard.jpg', $home->content['safari']['image']);
        $this->assertCount(5, $home->items('hero', 'slides'));
        $this->assertSame('Gorilla trekking in Bwindi, subject to permits', $home->items('safari', 'highlights')[0]);

        $services = Page::query()->where('slug', 'services')->first();
        $this->assertSame('air-ticketing', $services->items('services', 'items')[0]['anchor']);

        $this->get(route('home'))->assertOk()->assertSee('images/leopard.jpg');
        $this->get(route('services'))->assertOk()->assertSee('id="air-ticketing"', false);
    }

    public function test_required_heading_cannot_be_left_empty(): void
    {
        $this->actingAs(User::factory()->create());
        $page = Page::factory()->slug('about')->create();

        Livewire::test(EditPage::class, ['record' => $page->getRouteKey()])
            ->fillForm(['content.values.title' => ''])
            ->call('save')
            ->assertHasFormErrors(['content.values.title' => 'required']);

        $this->assertNull($page->fresh()->content);
    }

    public function test_whatsapp_number_must_be_digits_only(): void
    {
        $this->actingAs(User::factory()->create());
        $page = Page::factory()->slug(Page::SITE)->create();

        Livewire::test(EditPage::class, ['record' => $page->getRouteKey()])
            ->fillForm(['content.contact.whatsapp' => '+256 786 306 670'])
            ->call('save')
            ->assertHasFormErrors(['content.contact.whatsapp' => 'regex']);
    }

    public function test_second_phone_number_shows_in_the_admin_and_can_be_changed_there(): void
    {
        $this->actingAs(User::factory()->create());
        $page = Page::factory()->slug(Page::SITE)->create(['content' => ['contact' => ['phone' => '+256 786 306 670']]]);

        Livewire::test(EditPage::class, ['record' => $page->getRouteKey()])
            ->assertSchemaStateSet(['content.contact.phone_2' => '+256 393 003 090'])
            ->fillForm(['content.contact.phone_2' => '+256 700 000 001'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get(route('contact'))
            ->assertSee('+256 700 000 001')
            ->assertDontSee('+256 393 003 090');
    }

    public function test_admin_can_read_an_enquiry(): void
    {
        $enquiry = Enquiry::query()->create([
            'form_type' => 'general enquiry',
            'full_name' => 'Jane Traveller',
            'email' => 'jane@example.com',
            'programme_interest' => 'Safaris',
            'message' => 'Can you plan a gorilla trek in March?',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(EnquiryResource::getUrl('view', ['record' => $enquiry]))
            ->assertOk()
            ->assertSee('Jane Traveller')
            ->assertSee('Can you plan a gorilla trek in March?');
    }
}
