<?php

namespace App\Cms;

use App\Models\Page;

/**
 * The little site icon (favicon) shown in browser tabs, bookmarks, phone home screens and Google results.
 *
 * Without an upload the standard Aventra icons in public/ are used. When an icon is uploaded under
 * Site-wide settings → Logo and footer, it is resized once into every size browsers and Google ask for.
 */
class SiteIcon
{
    /**
     * The square sizes made from an uploaded icon (Google prefers multiples of 48).
     */
    public const SIZES = [16, 32, 48, 96, 180, 192, 512];

    /**
     * The standard icons that ship with the site, by size.
     *
     * @var array<int, string>
     */
    private const BUILT_IN = [
        16 => 'favicon-16x16.png',
        32 => 'favicon-32x32.png',
        48 => 'favicon-48x48.png',
        96 => 'favicon-96x96.png',
        180 => 'apple-touch-icon.png',
        192 => 'android-chrome-192x192.png',
        512 => 'android-chrome-512x512.png',
    ];

    private const DIRECTORY = 'images/uploads/site-icons';

    public function __construct(private ?string $upload) {}

    public static function current(): self
    {
        $upload = Page::site()->section('brand')['favicon'] ?? null;

        return new self(is_string($upload) && $upload !== '' ? $upload : null);
    }

    public function isCustom(): bool
    {
        return $this->upload !== null && is_file(public_path($this->upload));
    }

    /**
     * The public URL of the icon at one of SIZES, with a version so browsers fetch a new icon after it changes.
     */
    public function url(int $size): string
    {
        if (! $this->isCustom()) {
            return asset(self::BUILT_IN[$size]).'?v=2';
        }

        $path = $this->resized($size) ?? $this->upload;

        return asset($path).'?v='.substr(md5_file(public_path($path)) ?: '1', 0, 8);
    }

    /**
     * The .ico file browsers fall back to, or null when a custom icon is set (its PNG sizes are used instead).
     */
    public function icoUrl(): ?string
    {
        return $this->isCustom() ? null : asset('favicon.ico').'?v=2';
    }

    /**
     * The uploaded icon resized to a transparent square of the given size, made on first use.
     * Returns null when the server cannot resize images, so the original upload is used as is.
     */
    private function resized(int $size): ?string
    {
        $name = pathinfo($this->upload, PATHINFO_FILENAME);
        $path = self::DIRECTORY."/{$name}-{$size}.png";

        if (is_file(public_path($path))) {
            return $path;
        }

        if (! function_exists('imagecreatefromstring')) {
            return null;
        }

        $source = @imagecreatefromstring((string) file_get_contents(public_path($this->upload)));

        if ($source === false) {
            return null;
        }

        $width = imagesx($source);
        $height = imagesy($source);
        $scale = $size / max($width, $height);
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));

        // Fit the whole picture inside the square, centred, on a transparent background
        $icon = imagecreatetruecolor($size, $size);
        imagealphablending($icon, false);
        imagesavealpha($icon, true);
        imagefill($icon, 0, 0, imagecolorallocatealpha($icon, 0, 0, 0, 127));
        imagealphablending($icon, true);
        imagecopyresampled($icon, $source, intdiv($size - $newWidth, 2), intdiv($size - $newHeight, 2), 0, 0, $newWidth, $newHeight, $width, $height);
        imagesavealpha($icon, true);

        if (! is_dir(public_path(self::DIRECTORY))) {
            mkdir(public_path(self::DIRECTORY), 0755, true);
        }

        $saved = imagepng($icon, public_path($path));
        imagedestroy($icon);
        imagedestroy($source);

        return $saved ? $path : null;
    }
}
