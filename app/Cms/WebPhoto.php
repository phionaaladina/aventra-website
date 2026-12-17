<?php

namespace App\Cms;

use GdImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

/**
 * Light WebP copies of the site's photos in a few widths, so each phone or computer downloads only what it needs.
 *
 * The copies live in images/fast, named after the photo and their width (images/x.jpg → images/fast/x.jpg-960.webp).
 * They are made when a photo is uploaded in the admin and by "php artisan photos:optimise" (part of "php artisan
 * optimize"). A photo without copies is simply shown as it was uploaded.
 */
class WebPhoto
{
    public const WIDTHS = [480, 960, 1600];

    public const DIRECTORY = 'images/fast';

    /**
     * How wide a photo is shown, as the "sizes" attribute browsers use to pick a copy. A little under the real width on
     * phones, whose very sharp screens would otherwise fetch a copy larger than anyone can see.
     */
    private const SIZES = [
        'full' => '(min-width: 768px) 100vw, 75vw',
        'half' => '(min-width: 768px) 50vw, 62vw',
        'small' => '(min-width: 768px) 220px, 33vw',
        'logo' => '200px',
    ];

    /**
     * The second quality is for photos so full of detail (leaves, crowds) that the first leaves them heavy.
     */
    private const QUALITIES = [74, 55];

    private const HEAVY_BYTES_PER_PIXEL_OF_WIDTH = 160;

    /**
     * The src, srcset and sizes attributes of a photo. "src" stays the photo itself, for very old browsers.
     *
     * @param  string  $size  One of the SIZES keys
     */
    public static function attributes(?string $path, string $size = 'half'): HtmlString
    {
        $attributes = 'src="'.e(asset((string) $path)).'"';
        $sources = [];

        foreach (self::copies((string) $path) as $copy => $width) {
            $sources[] = asset($copy)." {$width}w";
        }

        if ($sources !== []) {
            $attributes .= ' srcset="'.e(implode(', ', $sources)).'" sizes="'.self::SIZES[$size].'"';
        }

        return new HtmlString($attributes);
    }

    /**
     * The address of one light copy, for places that take a single picture (the still behind a video).
     */
    public static function url(string $path, int $minimumWidth = 960): string
    {
        $copies = self::copies($path);
        $wideEnough = array_filter($copies, fn (int $width): bool => $width >= $minimumWidth);

        return asset(array_key_first($wideEnough) ?? array_key_last($copies) ?? $path);
    }

    /**
     * Make the copies of a photo that are missing or older than the photo. Returns how many were made.
     */
    public static function make(string $path): int
    {
        $source = Storage::disk('site')->path($path);
        $info = is_file($source) ? @getimagesize($source) : false;

        if ($info === false || ! function_exists('imagewebp') || ! in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            return 0;
        }

        if (self::copies($path) !== [] || ! self::hasMemoryFor($info[0], $info[1])) {
            return 0;
        }

        $photo = @imagecreatefromstring((string) file_get_contents($source));

        if ($photo === false) {
            return 0;
        }

        imagepalettetotruecolor($photo);
        $photo = self::upright($photo, $info[2] === IMAGETYPE_JPEG ? self::orientation($source) : 1);
        $fullWidth = imagesx($photo);
        $madeCount = 0;

        foreach (array_unique(array_map(fn (int $width): int => min($width, $fullWidth), self::WIDTHS)) as $width) {
            $copy = self::resized($photo, $width);
            $target = Storage::disk('site')->path(self::name($path, $width));

            if (! is_dir(dirname($target))) {
                mkdir(dirname($target), 0755, true);
            }

            // Written under another name first, so a visitor never gets half a photo
            $isSaved = imagewebp($copy, "{$target}.part", self::QUALITIES[0]);

            if ($isSaved && filesize("{$target}.part") > $width * self::HEAVY_BYTES_PER_PIXEL_OF_WIDTH) {
                $isSaved = imagewebp($copy, "{$target}.part", self::QUALITIES[1]);
            }

            if ($isSaved && rename("{$target}.part", $target)) {
                $madeCount++;
            }
        }

        return $madeCount;
    }

    /**
     * The up-to-date copies of a photo, smallest first, as path => width.
     *
     * @return array<string, int>
     */
    private static function copies(string $path): array
    {
        $source = Storage::disk('site')->path($path);

        if ($path === '' || ! is_file($source)) {
            return [];
        }

        $copies = [];

        foreach (glob(Storage::disk('site')->path(self::DIRECTORY.'/'.self::relative($path)).'-*.webp') ?: [] as $file) {
            if (preg_match('/-(\d+)\.webp$/', $file, $match) && filemtime($file) >= filemtime($source)) {
                $copies[self::name($path, (int) $match[1])] = (int) $match[1];
            }
        }

        asort($copies);

        return $copies;
    }

    private static function name(string $path, int $width): string
    {
        return self::DIRECTORY.'/'.self::relative($path)."-{$width}.webp";
    }

    private static function relative(string $path): string
    {
        return preg_replace('#^images/#', '', ltrim($path, '/'));
    }

    private static function resized(GdImage $photo, int $width): GdImage
    {
        $height = max(1, (int) round(imagesy($photo) * $width / imagesx($photo)));
        $copy = imagecreatetruecolor($width, $height);
        imagealphablending($copy, false);
        imagesavealpha($copy, true);
        imagecopyresampled($copy, $photo, 0, 0, 0, 0, $width, $height, imagesx($photo), imagesy($photo));

        return $copy;
    }

    /**
     * Phones save photos sideways with a note saying which way is up; WebP copies need to be turned for real.
     */
    private static function upright(GdImage $photo, int $orientation): GdImage
    {
        $angle = [3 => 180, 6 => 270, 8 => 90][$orientation] ?? 0;

        return $angle === 0 ? $photo : (imagerotate($photo, $angle, 0) ?: $photo);
    }

    /**
     * The EXIF orientation of a JPEG (1 = upright), read directly because not every server has PHP's exif extension.
     */
    private static function orientation(string $file): int
    {
        $head = (string) file_get_contents($file, length: 65536);
        $start = strpos($head, "Exif\0\0");

        if ($start === false) {
            return 1;
        }

        $tiff = substr($head, $start + 6);
        $isLittleEndian = str_starts_with($tiff, 'II');
        $number = fn (int $offset, int $length): int => (int) (unpack($length === 2 ? ($isLittleEndian ? 'v' : 'n') : ($isLittleEndian ? 'V' : 'N'), str_pad(substr($tiff, $offset, $length), $length, "\0"))[1]);
        $directory = $number(4, 4);

        for ($entry = 0; $entry < min($number($directory, 2), 64); $entry++) {
            $offset = $directory + 2 + $entry * 12;

            if ($number($offset, 2) === 0x0112) {
                return $number($offset + 8, 2);
            }
        }

        return 1;
    }

    /**
     * Whether opening a photo of this size (and turning it) fits in PHP's memory limit. One that does not is shown as uploaded.
     */
    private static function hasMemoryFor(int $width, int $height): bool
    {
        $limit = ini_parse_quantity((string) ini_get('memory_limit'));

        return $limit <= 0 || memory_get_usage() + $width * $height * 10 + 20_000_000 < $limit;
    }
}
