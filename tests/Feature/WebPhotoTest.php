<?php

namespace Tests\Feature;

use App\Cms\WebPhoto;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebPhotoTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('site');
    }

    public function test_a_photo_gets_light_copies_that_browsers_can_pick_from(): void
    {
        $this->storePhoto('beach.jpg', 1200, 800);

        $this->assertSame(3, WebPhoto::make('images/beach.jpg'));
        $this->assertSame(0, WebPhoto::make('images/beach.jpg'), 'Copies that are up to date are not made again.');

        $this->assertSame([960, 640], array_slice(getimagesize(Storage::disk('site')->path('images/fast/beach.jpg-960.webp')), 0, 2));

        $attributes = (string) WebPhoto::attributes('images/beach.jpg', 'full');
        $this->assertStringStartsWith('src="'.asset('images/beach.jpg').'" srcset="', $attributes);
        $this->assertStringContainsString(asset('images/fast/beach.jpg-480.webp').' 480w, '.asset('images/fast/beach.jpg-960.webp').' 960w, '.asset('images/fast/beach.jpg-1200.webp').' 1200w', $attributes);
        $this->assertSame(asset('images/fast/beach.jpg-960.webp'), WebPhoto::url('images/beach.jpg'));
        $this->assertStringContainsString('sizes="(min-width: 768px) 100vw, 75vw"', $attributes);
    }

    public function test_copies_are_never_larger_than_the_photo(): void
    {
        $this->storePhoto('small.jpg', 300, 200);

        $this->assertSame(1, WebPhoto::make('images/small.jpg'));
        Storage::disk('site')->assertExists('images/fast/small.jpg-300.webp');
    }

    public function test_a_replaced_photo_gets_new_copies(): void
    {
        $this->storePhoto('beach.jpg', 300, 200);
        WebPhoto::make('images/beach.jpg');

        touch(Storage::disk('site')->path('images/beach.jpg'), time() + 60);
        clearstatcache();

        $this->assertSame('src="'.asset('images/beach.jpg').'"', (string) WebPhoto::attributes('images/beach.jpg'));
        $this->assertSame(1, WebPhoto::make('images/beach.jpg'));
    }

    public function test_a_photo_without_copies_is_shown_as_uploaded(): void
    {
        Storage::disk('site')->put('images/logo.svg', '<svg xmlns="http://www.w3.org/2000/svg"/>');

        $this->assertSame(0, WebPhoto::make('images/logo.svg'));
        $this->assertSame('src="'.asset('images/logo.svg').'"', (string) WebPhoto::attributes('images/logo.svg'));
    }

    public function test_the_command_covers_uploaded_photos(): void
    {
        $this->storePhoto('uploads/lion.png', 600, 400);

        $this->artisan('photos:optimise')->expectsOutput('2 light photo copies made.')->assertSuccessful();
        Storage::disk('site')->assertExists(['images/fast/uploads/lion.png-480.webp', 'images/fast/uploads/lion.png-600.webp']);
    }

    private function storePhoto(string $name, int $width, int $height): void
    {
        Storage::disk('site')->put("images/{$name}", UploadedFile::fake()->image(basename($name), $width, $height)->getContent());
    }
}
