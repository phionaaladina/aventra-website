<?php

namespace Tests\Feature;

use App\Cms\Media;
use App\Cms\Pages\HomePage;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PageContentTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string, string}>
     */
    public static function pagesWithStartingContent(): array
    {
        return [
            'home' => ['home', 'Popular Trips'],
            'about' => ['about', 'Our Core Values'],
            'services' => ['services', 'Visa Application Assistance'],
            'tours' => ['tours', 'Holiday Packages'],
            'safaris' => ['safaris', 'Regional Safaris'],
            'study abroad' => ['study-abroad', 'China Fully Funded Scholarships'],
            'paid hospitality internships' => ['internships', 'Choose your internship programme'],
            'study abroad uk scholarships' => ['study-abroad', 'UK Partial Scholarships'],
            'faqs' => ['faqs', 'Is visa approval guaranteed?'],
            'contact' => ['contact', 'Send a general message'],
        ];
    }

    #[DataProvider('pagesWithStartingContent')]
    public function test_page_shows_its_starting_content_before_an_admin_saves_anything(string $routeName, string $expectedText): void
    {
        $this->get(route($routeName))
            ->assertOk()
            ->assertSee($expectedText);
    }

    public function test_example_testimonials_start_hidden_so_the_invitation_shows(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('id="testimonials"', false)
            ->assertSee('Share Your Experience')
            ->assertDontSee('Brenda K.');
    }

    public function test_only_testimonials_switched_on_appear_on_the_website(): void
    {
        Page::factory()->slug('home')->create([
            'content' => [
                'testimonials' => ['items' => [
                    ['quote' => 'Our visa was sorted quickly and clearly.', 'name' => 'Sarah N.', 'detail' => 'Visa assistance · Canada', 'visible' => true],
                    ['quote' => 'Hidden for now.', 'name' => 'Peter O.', 'detail' => 'Tour package', 'visible' => false],
                ]],
            ],
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder(['Our visa was sorted quickly and clearly.', 'Sarah N.', 'Visa assistance · Canada'])
            ->assertDontSee('Peter O.')
            ->assertDontSee('Share Your Experience');
    }

    public function test_saved_section_content_replaces_the_starting_content(): void
    {
        Page::factory()->slug('faqs')->create([
            'content' => [
                'faqs' => ['items' => [['question' => 'Do you arrange group tours?', 'answer' => 'Yes, for any group size.']]],
            ],
        ]);

        $this->get(route('faqs'))
            ->assertOk()
            ->assertSee('Do you arrange group tours?')
            ->assertDontSee('Is visa approval guaranteed?');
    }

    public function test_fields_missing_from_a_saved_section_fall_back_to_the_starting_content(): void
    {
        Page::factory()->slug('about')->create([
            'content' => ['values' => ['title' => 'What we stand for']],
        ]);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('What we stand for')
            ->assertSee('Integrity');
    }

    public function test_site_wide_contact_details_are_shown_on_every_page(): void
    {
        $contact = ['phone' => '+256 700 111 222', 'email' => 'hello@example.com', 'whatsapp' => '256700111222'];
        Page::factory()->slug(Page::SITE)->create(['content' => ['contact' => $contact]]);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('+256 700 111 222')
            ->assertSee('href="tel:+256700111222"', false)
            ->assertSee('hello@example.com')
            ->assertSee('https://wa.me/256700111222', false)
            ->assertDontSee('+256 786 306 670');
    }

    public function test_footer_shows_the_office_address_with_floor_and_room_number(): void
    {
        $page = $this->get(route('home'))->assertOk()->getContent();
        $footer = substr($page, strpos($page, '<footer'));

        $this->assertStringContainsString('Aponye Complex, Ntinda · First Floor, Room 228', $footer);
    }

    public function test_home_banner_has_no_flight_card_but_the_flight_pop_up_is_still_on_the_page(): void
    {
        $page = $this->get(route('home'))->assertOk()->getContent();
        $hero = substr($page, strpos($page, 'class="home-hero"'));
        $hero = substr($hero, 0, strpos($hero, '</section>'));

        $this->assertStringNotContainsString('hero-flight', $hero, 'The banner should not show the flight enquiry card.');
        $this->assertStringNotContainsString('<form', $hero, 'The banner should not show the flight form open.');
        $this->assertStringContainsString('id="enquiry-flight"', $page, 'The flight pop-up should be on the page.');
        $this->assertDoesNotMatchRegularExpression('/name="origin"[^>]*value="[^"]+"/s', $page, 'The flight form should not pre-fill a departure airport.');
        $this->assertStringNotContainsString('class="flight-quote"', $page, 'The home page should not show the full-width flight bar.');
    }

    public function test_home_page_has_a_closed_boarding_pass_flight_card_after_the_services(): void
    {
        $page = $this->get(route('home'))->assertOk()->getContent();
        $section = substr($page, strpos($page, 'id="flights"'));
        $section = substr($section, 0, strpos($section, '</section>'));

        $this->assertStringContainsString('Flights from anywhere, to anywhere', $section);
        $this->assertStringContainsString('data-enquiry="flight"', $section);
        $this->assertStringNotContainsString('name="origin"', $section, 'The section should be a closed card, not an open form.');
        $this->assertStringContainsString('Get My Flight Quote', $section);
        $this->assertTrue(strpos($page, 'id="flights"') > strpos($page, 'Our Travel Services'), 'The flight section should come after Our Travel Services.');
    }

    public function test_first_home_banner_clip_plays_as_the_page_opens_and_only_the_first_two_download_straight_away(): void
    {
        $page = $this->get(route('home'))->assertOk()->getContent();

        preg_match_all('/<video[^>]*data-slide-video="(\d+)"[^>]*>/', $page, $clips, PREG_SET_ORDER);

        $this->assertNotEmpty($clips);
        foreach ($clips as [$tag, $index]) {
            $this->assertStringContainsString((int) $index === 0 ? 'preload="auto"' : 'preload="none"', $tag);
            if ($index === '0') {
                $this->assertStringContainsString(' autoplay ', $tag);
                $this->assertStringContainsString('is-shown', $tag);
            } else {
                $this->assertStringNotContainsString('autoplay', $tag);
            }
        }
    }

    public function test_phones_get_the_smaller_copy_of_a_video_when_one_sits_beside_it(): void
    {
        $this->assertSame(
            '<source src="'.asset('videos/hero.mobile.mp4').'" type="video/mp4" media="(max-width: 767px)"><source src="'.asset('videos/hero.mp4').'" type="video/mp4">',
            (string) Media::videoSources('videos/hero.mp4'),
        );
        $this->assertSame(
            '<source src="'.asset('videos/airport.mp4').'" type="video/mp4">',
            (string) Media::videoSources('videos/airport.mp4'),
        );
    }

    public function test_bwindi_safari_shows_the_mother_gorilla_with_her_baby(): void
    {
        $page = $this->get(route('safaris'))->assertOk()->getContent();
        $card = substr($page, strpos($page, 'Bwindi Impenetrable National Park'));
        $card = substr($card, 0, strpos($card, 'Enquire About This Safari'));
        $before = substr($page, 0, strpos($page, 'Bwindi Impenetrable National Park'));

        $this->assertStringContainsString('images/gorilla.jpeg', substr($before, -1500).$card);
        $this->assertStringContainsString('object-position: 50% 18%', substr($before, -1500), 'The tall photo should be cropped from near the top so the mother’s head shows.');
    }

    public function test_hotel_row_shows_a_slideshow_of_all_four_hotel_photos(): void
    {
        $page = $this->get(route('services'))->assertOk()->getContent();
        $row = substr($page, strpos($page, 'id="hotels"'));
        $row = substr($row, 0, strpos($row, '</article>'));

        $this->assertStringContainsString('data-img-swap', $row);
        $this->assertSame(3, substr_count($row, 'img-swap-alt'));

        foreach (['hosp1.jpeg', 'hosp2.jpeg', 'hosp3.jpeg', 'hosp4-web.jpeg'] as $photo) {
            $this->assertStringContainsString(asset('images/'.$photo), $row);
        }
    }

    public function test_airport_transfers_row_plays_the_airport_video(): void
    {
        $page = $this->get(route('services'))->assertOk()->getContent();
        $row = substr($page, strpos($page, 'id="airport-transfers"'));
        $row = substr($row, 0, strpos($row, '</article>'));

        $this->assertStringContainsString(asset('videos/airport.mp4'), $row);
        $this->assertStringContainsString('data-bg-video', $row);
        $this->assertStringContainsString(asset('images/airport.jpg'), $row, 'The car photo should stay as the small round photo.');
    }

    public function test_flight_bar_opens_the_flight_pop_up_under_the_services_banner(): void
    {
        foreach (['services' => 'services-flight'] as $route => $prefix) {
            $page = $this->get(route($route))->assertOk()->getContent();
            $main = substr($page, strpos($page, '<main'));
            $bar = substr($main, strpos($main, 'class="flight-quote"'));
            $bar = substr($bar, 0, strpos($bar, '</section>'));

            $this->assertSame(1, substr_count(substr($main, 0, strpos($main, 'class="flight-quote"')), '</section>'), "The flight bar should come straight after the {$route} banner.");
            $this->assertStringNotContainsString('<form', $bar, "The {$route} flight bar should not show the form open.");
            $this->assertStringContainsString('data-enquiry="flight"', $bar);
            $this->assertStringNotContainsString('wa.me', $bar, "The {$route} flight bar should only offer the flight form.");
            $this->assertStringContainsString('id="enquiry-flight"', $page, 'The flight pop-up should be on the page.');
        }
    }

    public function test_home_banner_headline_plays_its_own_video_when_it_has_one(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder([
                'data-slide-video="0"', asset('videos/elephant.mp4'),
                'data-slide-video="1"', asset('videos/plane.mp4'),
                'data-slide-video="2"', asset('videos/tour.mp4'),
                'data-slide-video="3"', asset('videos/gorillavideo.mp4'),
                'data-slide-video="4"', asset('videos/study2.mp4'),
            ], false);
    }

    public function test_home_page_features_gorilla_trekking_with_the_video_and_mother_and_baby_photo(): void
    {
        $page = $this->get(route('home'))->assertOk()->getContent();
        $feature = substr($page, strpos($page, 'id="gorilla-trekking"'));
        $feature = substr($feature, 0, strpos($feature, '</section>'));

        $this->assertStringContainsString('Come face to face with mountain gorillas', $feature);
        $this->assertStringContainsString(asset('videos/gorillavideo.mp4'), $feature);
        $this->assertStringContainsString(asset('images/gorilla.jpeg'), $feature);
        $this->assertStringContainsString('data-kind="Gorilla trekking"', $feature);
        $this->assertStringContainsString('data-slide-photo="3"', $page, 'The gorilla headline in the banner should show the mother and baby photo card.');
        $this->assertStringNotContainsString('hero-eyebrow', $feature);
    }

    public function test_social_media_links_are_shown_in_the_footer_and_on_the_contact_page(): void
    {
        $instagram = 'href="https://www.instagram.com/aventra_international_agency/"';

        $this->get(route('about'))->assertOk()->assertSee($instagram, false)->assertDontSee('Follow us');

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('Follow us')
            ->assertSee('aria-label="Aventra on Pinterest"', false)
            ->assertSee('href="https://pin.it/3NnGcPATh"', false);

        $this->assertSame(2, substr_count($this->get(route('contact'))->getContent(), $instagram));
    }

    public function test_social_media_icon_with_an_empty_link_is_hidden(): void
    {
        Page::factory()->slug(Page::SITE)->create(['content' => ['socials' => ['snapchat' => '', 'x' => 'https://x.com/aventra_new']]]);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Aventra on Snapchat')
            ->assertSee('href="https://x.com/aventra_new"', false)
            ->assertSee('Aventra on Instagram');
    }

    public function test_page_uses_its_saved_search_engine_title_or_the_standard_one(): void
    {
        $this->get(route('home'))->assertSee('<title>'.e((new HomePage)->metaTitle()).'</title>', false);

        Page::factory()->slug('home')->create(['meta_title' => 'Aventra | Travel from Kampala']);

        $this->get(route('home'))->assertSee('<title>Aventra | Travel from Kampala</title>', false);
    }

    public function test_admin_text_is_escaped_when_shown_on_the_website(): void
    {
        Page::factory()->slug('about')->create([
            'content' => ['values' => ['title' => '<script>alert(1)</script>']],
        ]);

        $this->get(route('about'))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_button_with_an_unknown_link_goes_to_the_home_page(): void
    {
        Page::factory()->slug('home')->create([
            'content' => ['hero' => ['slides' => [['title' => 'Fly with us', 'button' => 'Book now', 'link' => 'not-a-page']]]],
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Fly with us')
            ->assertSee('href="'.route('home').'"', false);
    }

    public function test_page_banners_show_no_home_and_page_name_line(): void
    {
        foreach ([route('tours'), route('safaris'), route('internships'), route('internships.show', 'france'), route('contact')] as $url) {
            $this->get($url)->assertOk()->assertDontSee('aria-label="Breadcrumb"', false);
        }
    }
}
