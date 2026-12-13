<?php

namespace Tests\Feature;

use App\Filament\Pages\EditSection;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Livewire\Livewire;
use Tests\TestCase;

class SiteIconTest extends TestCase
{
    use RefreshDatabase;

    private const UPLOAD = 'images/uploads/test-site-icon.png';

    protected function tearDown(): void
    {
        File::delete(public_path(self::UPLOAD));
        File::delete(File::glob(public_path('images/uploads/site-icons/test-site-icon-*.png')));

        parent::tearDown();
    }

    public function test_without_an_upload_the_standard_icons_are_used(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('favicon.ico?v=2', false)
            ->assertSee('favicon-48x48.png?v=2', false)
            ->assertSee('apple-touch-icon.png?v=2', false)
            ->assertSee(route('manifest'), false);

        $this->get(route('manifest'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/manifest+json')
            ->assertJsonPath('icons.0.sizes', '192x192')
            ->assertJsonPath('icons.1.src', asset('android-chrome-512x512.png').'?v=2');
    }

    public function test_an_uploaded_icon_is_resized_into_square_icons_and_used_everywhere(): void
    {
        $this->makeUpload(width: 600, height: 300);
        Page::factory()->slug(Page::SITE)->create(['content' => ['brand' => ['favicon' => self::UPLOAD]]]);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('favicon.ico', false)
            ->assertSee('images/uploads/site-icons/test-site-icon-48.png?v=', false)
            ->assertSee('images/uploads/site-icons/test-site-icon-180.png?v=', false);

        foreach ([16, 32, 48, 96, 180] as $size) {
            [$width, $height] = getimagesize(public_path("images/uploads/site-icons/test-site-icon-{$size}.png"));
            $this->assertSame([$size, $size], [$width, $height]);
        }

        $this->get(route('manifest'))->assertJsonPath('icons.0.src', fn (string $src): bool => str_contains($src, 'test-site-icon-192.png'));
    }

    public function test_the_icon_can_be_uploaded_from_the_logo_settings(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(EditSection::class, ['page' => Page::SITE, 'section' => 'brand'])
            ->assertFormFieldExists('content.brand.favicon');
    }

    private function makeUpload(int $width, int $height): void
    {
        $image = imagecreatetruecolor($width, $height);
        imagefill($image, 0, 0, imagecolorallocate($image, 22, 143, 152));
        imagepng($image, public_path(self::UPLOAD));
        imagedestroy($image);
    }
}
