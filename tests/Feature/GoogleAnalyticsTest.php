<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class GoogleAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('publicPages')]
    public function test_pages_on_the_live_address_carry_the_tracking_code_once(string $path): void
    {
        $html = $this->get("https://aventraug.com{$path}")->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, 'https://www.googletagmanager.com/gtag/js?id=G-Y7WSC31D1D'));
        $this->assertStringContainsString("gtag('config', \"G-Y7WSC31D1D\")", $html);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function publicPages(): array
    {
        return ['home' => ['/'], 'safaris' => ['/safaris'], 'internships' => ['/paid-hospitality-internships'], 'contact' => ['/contact']];
    }

    public function test_the_test_site_and_local_copies_are_not_tracked(): void
    {
        $this->get('https://aventratest.unihubug.com/')->assertOk()->assertDontSee('googletagmanager');
        $this->get('http://localhost/')->assertOk()->assertDontSee('googletagmanager');
    }

    public function test_the_dashboard_is_not_tracked(): void
    {
        $this->get('https://aventraug.com/admin/login')->assertOk()->assertDontSee('googletagmanager');
    }
}
