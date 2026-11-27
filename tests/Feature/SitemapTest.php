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

    public function test_production_links_use_https(): void
    {
        $this->app['env'] = 'production';
        $this->app->getProvider(AppServiceProvider::class)->boot();

        $this->assertStringStartsWith('https://', route('home'));
    }
}
