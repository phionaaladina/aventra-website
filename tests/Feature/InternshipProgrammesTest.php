<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class InternshipProgrammesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();
    }

    public function test_overview_lists_all_four_programmes_with_links_to_their_pages(): void
    {
        $page = $this->get(route('internships'))->assertOk();

        foreach (['france', 'hong-kong', 'thailand', 'other-seasonal-opportunities'] as $slug) {
            $page->assertSee(route('internships.show', $slug), false);
        }
        $page->assertSeeInOrder(['France', 'Hong Kong', 'Thailand', 'Seasonal Opportunities']);
    }

    public function test_overview_shows_side_by_side_rows_that_link_to_each_programme(): void
    {
        $html = $this->get(route('internships'))->assertOk()->assertDontSee('data-enquiry="trip"', false)->getContent();

        $this->assertSame(4, substr_count($html, '<article class="package-row'));
        $this->assertSame(2, substr_count($html, 'spotlight-collage is-mirrored'));
        $this->assertSame(4, substr_count($html, 'View Programme<span'));
    }

    public function test_the_long_introduction_is_shortened_but_a_rewritten_one_is_kept(): void
    {
        $migration = require database_path('migrations/2026_12_16_160000_shorten_internships_intro.php');
        $page = Page::query()->updateOrCreate(['slug' => 'internships'], ['content' => ['intro' => ['title' => 'Choose', 'intro' => 'Explore paid hospitality internships in France, Hong Kong and Thailand, as well as other seasonal opportunities. Open a programme to see its details and apply online.']]]);

        $migration->up();
        $this->assertStringStartsWith('Gain paid work experience', $page->fresh()->content['intro']['intro']);

        $page->update(['content' => ['intro' => ['title' => 'Choose', 'intro' => 'Our own words.']]]);
        $migration->up();
        $this->assertSame('Our own words.', $page->fresh()->content['intro']['intro']);
    }

    public function test_main_menu_shows_paid_hospitality_internships_with_each_programme(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Paid Hospitality Internships')
            ->assertSee(route('internships.show', 'hong-kong'), false)
            ->assertSee(route('internships.show', 'other-seasonal-opportunities'), false);
    }

    /**
     * @return array<string, array{string, list<string>}>
     */
    public static function programmePages(): array
    {
        return [
            'france' => ['france', ['Approximately US$810', 'Kitchen / Culinary', 'Food and Beverage Service', 'Submit Application']],
            'hong kong' => ['hong-kong', ['US$1,960', 'Front Office', 'Housekeeping', 'Submit Application']],
            'thailand' => ['thailand', ['US$450', 'Free meals while on duty.', 'Culinary Arts', 'Submit Application']],
            'other seasonal opportunities' => ['other-seasonal-opportunities', ['Agriculture', 'Tell us what opportunity you are looking for', 'Submit Enquiry']],
        ];
    }

    /**
     * @param  list<string>  $expected
     */
    #[DataProvider('programmePages')]
    public function test_each_programme_page_shows_its_details_and_its_form(string $slug, array $expected): void
    {
        $page = $this->get(route('internships.show', $slug))->assertOk()->assertSee('href="#apply"', false)->assertSee('id="apply"', false);

        foreach ($expected as $text) {
            $page->assertSee($text);
        }
    }

    public function test_unknown_programme_is_not_found(): void
    {
        $this->get(route('internships.show', 'atlantis'))->assertNotFound();
    }

    public function test_internship_application_is_saved_with_all_its_details(): void
    {
        $this->postJson(route('enquiries.store'), [
            'form_type' => 'internship',
            'interest' => 'Paid Hospitality Internship – France',
            'full_name' => 'Jane Applicant',
            'date_of_birth' => '2003-05-14',
            'nationality' => 'Uganda',
            'phone' => '+256 700 000 000',
            'email' => 'jane@example.com',
            'placement' => 'Kitchen / Culinary',
            'institution' => 'Kampala Hotel School',
            'education_level' => 'Diploma',
        ])->assertCreated();

        $enquiry = Enquiry::sole();
        $this->assertSame('internship application', $enquiry->form_type);
        $this->assertSame('Paid Hospitality Internship – France', $enquiry->programme_interest);
        foreach (['Date of birth: 2003-05-14', 'Preferred internship placement: Kitchen / Culinary', 'School or institution: Kampala Hotel School', 'Level of education: Diploma'] as $line) {
            $this->assertStringContainsString($line, $enquiry->message);
        }
    }

    public function test_internship_application_needs_every_field_and_a_past_date_of_birth(): void
    {
        $this->postJson(route('enquiries.store'), [
            'form_type' => 'internship',
            'full_name' => 'Jane Applicant',
            'phone' => '+256 700 000 000',
            'date_of_birth' => now()->addDay()->toDateString(),
        ])->assertUnprocessable()->assertJsonValidationErrors(['email', 'date_of_birth', 'nationality', 'placement', 'institution', 'education_level']);

        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_seasonal_enquiry_is_saved_and_needs_a_message(): void
    {
        $fields = [
            'form_type' => 'seasonal',
            'interest' => 'Seasonal Opportunities',
            'full_name' => 'Sam Seasonal',
            'nationality' => 'Kenya',
            'phone' => '+254 700 000 000',
            'email' => 'sam@example.com',
            'area_of_interest' => 'Agriculture',
        ];

        $this->postJson(route('enquiries.store'), $fields)->assertUnprocessable()->assertJsonValidationErrors('message');

        $this->postJson(route('enquiries.store'), $fields + ['message' => 'Fruit picking in summer'])->assertCreated();

        $enquiry = Enquiry::sole();
        $this->assertSame('seasonal opportunity enquiry', $enquiry->form_type);
        $this->assertStringContainsString('Area of interest: Agriculture', $enquiry->message);
        $this->assertStringContainsString('Fruit picking in summer', $enquiry->message);
    }

    public function test_sitemap_lists_each_programme_page(): void
    {
        $this->get(route('sitemap'))->assertOk()->assertSee(route('internships.show', 'thailand'), false);
    }
}
