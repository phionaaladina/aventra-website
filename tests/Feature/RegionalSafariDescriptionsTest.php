<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegionalSafariDescriptionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_update_fills_in_the_short_descriptions_but_keeps_ones_the_client_rewrote(): void
    {
        $page = Page::factory()->slug('safaris')->create(['content' => ['regional' => ['items' => [
            ['name' => 'Kenya', 'text' => 'Discover Kenya’s iconic savannah landscapes, extraordinary wildlife and the spectacular Great Wildebeest Migration in one of Africa’s most celebrated safari destinations.'],
            ['name' => 'Rwanda', 'text' => 'Written by the client.'],
            ['name' => 'Tanzania', 'text' => null],
        ]]]]);

        (require database_path('migrations/2026_12_16_120000_shorten_regional_safari_descriptions.php'))->up();

        $this->assertSame([
            'Iconic savannah, big cats and the Great Wildebeest Migration.',
            'Written by the client.',
            'Golden plains, lions, elephants and the Great Wildebeest Migration.',
        ], array_column($page->refresh()->content['regional']['items'], 'text'));
    }
}
