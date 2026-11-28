<?php

namespace Tests\Feature;

use App\Providers\AppServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_lists_every_public_page_for_search_engines(): void
    {
        $response = $this->get('/sitemap.xml')->assertOk();

        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));
        foreach (['home', 'about', 'services', 'tours', 'safaris', 'study-abroad', 'faqs', 'contact'] as $routeName) {
            $response->assertSee('<loc>'.route($routeName).'</loc>', escape: false);
        }
        $response->assertDontSee('/admin');
    }

    public function test_robots_file_points_search_engines_to_the_sitemap_and_away_from_the_admin(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));

        $this->assertStringContainsString('Disallow: /admin', $robots);
        $this->assertStringContainsString('Sitemap: https://aventraug.com/sitemap.xml', $robots);
    }

    public function test_links_use_https_when_the_site_address_is_https(): void
    {
        config(['app.url' => 'https://aventraug.com']);
        $this->app->getProvider(AppServiceProvider::class)->boot();

        $this->assertStringStartsWith('https://', route('home'));
    }

    public function test_test_copies_are_kept_out_of_google_but_the_live_site_is_not(): void
    {
        $this->get(route('home'))->assertSee('<meta name="robots" content="noindex, nofollow">', escape: false);

        $this->app['env'] = 'production';
        $this->get(route('home'))->assertDontSee('noindex', escape: false);
    }

    public function test_site_works_from_a_public_sub_folder_like_the_test_copy(): void
    {
        $page = $this->withServerVariables([
            'SCRIPT_NAME' => '/public/index.php',
            'SCRIPT_FILENAME' => public_path('index.php'),
            'PHP_SELF' => '/public/index.php',
        ])->get('/public/about')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('#href="https?://[^/"]+/public/services"#', $page, 'Menu links keep the /public folder.');
        $this->assertMatchesRegularExpression('#https?://[^/"]+/public/build/assets/#', $page, 'Styles and scripts load from the /public folder.');
        $this->assertMatchesRegularExpression('#action="https?://[^/"]+/public/enquiries"#', $page, 'Enquiry forms send to the /public folder.');
    }
}
