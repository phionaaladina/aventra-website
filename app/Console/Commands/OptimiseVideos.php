<?php

namespace App\Console\Commands;

use App\Cms\VideoFastStart;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Symfony\Component\Finder\Finder;

#[Signature('videos:optimise {directory? : Folder to scan, public/videos by default}')]
#[Description('Makes every MP4 start playing straight away (moves its index to the front, no re-encoding)')]
class OptimiseVideos extends Command
{
    public function handle(): int
    {
        $directory = $this->argument('directory') ?? public_path('videos');
        if (! is_dir($directory)) {
            $this->error("Folder not found: {$directory}");

            return self::FAILURE;
        }

        $fixedCount = 0;
        foreach (Finder::create()->files()->in($directory)->name('/\.mp4$/i') as $file) {
            if (! VideoFastStart::needsFix($file->getPathname())) {
                continue;
            }
            if (VideoFastStart::apply($file->getPathname())) {
                $fixedCount++;
                $this->line("Fixed: {$file->getRelativePathname()}");
            } else {
                $this->warn("Could not fix: {$file->getRelativePathname()}");
            }
        }

        $this->info($fixedCount === 0 ? 'All videos already start straight away.' : "{$fixedCount} video(s) now start straight away.");

        return self::SUCCESS;
    }
}
