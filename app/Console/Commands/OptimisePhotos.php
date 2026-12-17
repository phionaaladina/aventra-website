<?php

namespace App\Console\Commands;

use App\Cms\WebPhoto;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Finder\Finder;

#[Signature('photos:optimise')]
#[Description('Makes light WebP copies of the photos in public/images, so pages load faster (runs with "php artisan optimize")')]
class OptimisePhotos extends Command
{
    public function handle(): int
    {
        // Only for this command: opening a large photo needs far more memory than a page does
        ini_set('memory_limit', '1024M');

        $directory = Storage::disk('site')->path('images');
        $madeCount = 0;

        if (is_dir($directory)) {
            foreach (Finder::create()->files()->in($directory)->exclude('fast')->name('/\.(jpe?g|png|webp)$/i') as $file) {
                $madeCount += WebPhoto::make('images/'.str_replace('\\', '/', $file->getRelativePathname()));
            }
        }

        $this->info($madeCount === 0 ? 'All photos already have light copies.' : "{$madeCount} light photo copies made.");

        return self::SUCCESS;
    }
}
