<?php

namespace App\Cms;

use Illuminate\Support\HtmlString;

/**
 * How a photo or video sits in its frame on the site, as set with the "Adjust" sliders in the admin.
 *
 * For a field named "image" the settings are stored beside it as "image_x" and "image_y" (focus point, 0–100 %
 * from the left and from the top), "image_zoom" (100–250 %) and, for videos, "image_speed" (0.5–1.5×).
 */
class Media
{
    public const MIN_ZOOM = 100;

    public const MAX_ZOOM = 250;

    public const MIN_SPEED = 0.5;

    public const MAX_SPEED = 1.5;

    /**
     * The focus point and zoom of a photo or video, or null when it is shown as it comes (centred, not zoomed).
     *
     * @param  array<string, mixed>  $data
     * @param  string|null  $legacyPosition  An older "focus point" field (e.g. "center 8%") used until the sliders are set
     * @return array{x: float, y: float, zoom: float}|null
     */
    public static function frame(array $data, string $key, ?string $legacyPosition = null): ?array
    {
        $x = $data["{$key}_x"] ?? null;
        $y = $data["{$key}_y"] ?? null;
        $zoom = $data["{$key}_zoom"] ?? null;

        if (! is_numeric($x) || ! is_numeric($y)) {
            $legacy = self::parsePosition($legacyPosition !== null ? ($data[$legacyPosition] ?? null) : null);
            [$x, $y] = $legacy ?? [null, null];
        }

        if ($x === null && ! is_numeric($zoom)) {
            return null;
        }

        return [
            'x' => self::clamp((float) ($x ?? 50), 0, 100),
            'y' => self::clamp((float) ($y ?? 50), 0, 100),
            'zoom' => self::clamp(is_numeric($zoom) ? (float) $zoom : self::MIN_ZOOM, self::MIN_ZOOM, self::MAX_ZOOM),
        ];
    }

    /**
     * The style attribute that places a photo or video in its frame (empty when nothing has been adjusted).
     *
     * @param  array<string, mixed>  $data
     */
    public static function style(array $data, string $key, ?string $legacyPosition = null): HtmlString
    {
        $css = self::css(self::frame($data, $key, $legacyPosition));

        return new HtmlString($css === '' ? '' : ' style="'.$css.'" data-framed');
    }

    /**
     * @param  array{x: float, y: float, zoom: float}|null  $frame
     */
    public static function css(?array $frame): string
    {
        if ($frame === null) {
            return '';
        }

        $css = "--fx: {$frame['x']}; --fy: {$frame['y']}; object-position: {$frame['x']}% {$frame['y']}%;";

        if ($frame['zoom'] > self::MIN_ZOOM) {
            $css .= ' --zoom: '.round($frame['zoom'] / 100, 3).';';
        }

        return $css;
    }

    /**
     * Playback speed of a video (1 = normal).
     *
     * @param  array<string, mixed>  $data
     */
    public static function speed(array $data, string $key): float
    {
        $speed = $data["{$key}_speed"] ?? null;

        return is_numeric($speed) ? self::clamp((float) $speed, self::MIN_SPEED, self::MAX_SPEED) : 1.0;
    }

    /**
     * The data-speed attribute that app.js reads to set a video's playback speed (empty at normal speed).
     *
     * @param  array<string, mixed>  $data
     */
    public static function speedAttribute(array $data, string $key): HtmlString
    {
        $speed = self::speed($data, $key);

        return new HtmlString($speed === 1.0 ? '' : ' data-speed="'.$speed.'"');
    }

    /**
     * The <source> tags for a video: a smaller phone copy first (videos/x.mp4 → videos/x.mobile.mp4) when one
     * sits beside it, then a lighter full-size copy (x.web.mp4) or, without one, the video itself.
     */
    public static function videoSources(string $path): HtmlString
    {
        $mobilePath = preg_replace('/\.mp4$/i', '.mobile.mp4', $path);
        $sources = '';

        if ($mobilePath !== $path && is_file(public_path($mobilePath))) {
            $sources .= '<source src="'.e(asset($mobilePath)).'" type="video/mp4" media="(max-width: 767px)">';
        }

        $lightPath = preg_replace('/\.mp4$/i', '.web.mp4', $path);
        $mainPath = is_file(public_path($lightPath)) ? $lightPath : $path;

        return new HtmlString($sources.'<source src="'.e(asset($mainPath)).'" type="video/mp4">');
    }

    /**
     * Turns a CSS position such as "center 8%", "25% center" or "60% 35%" into [x, y] percentages.
     *
     * @return array{0: float, 1: float}|null
     */
    public static function parsePosition(mixed $position): ?array
    {
        if (! is_string($position) || trim($position) === '') {
            return null;
        }

        $words = ['left' => 0, 'top' => 0, 'center' => 50, 'right' => 100, 'bottom' => 100];
        $parts = preg_split('/\s+/', strtolower(trim($position)));
        $values = [];

        foreach (array_slice($parts, 0, 2) as $part) {
            if (array_key_exists($part, $words)) {
                $values[] = (float) $words[$part];
            } elseif (preg_match('/^(-?\d+(?:\.\d+)?)%$/', $part, $match)) {
                $values[] = (float) $match[1];
            } else {
                return null;
            }
        }

        if (count($values) === 1) {
            $values[] = 50.0;
        }

        // "top 20%" style (vertical keyword first) is not used on this site; keep the usual x y order
        return [self::clamp($values[0], 0, 100), self::clamp($values[1], 0, 100)];
    }

    private static function clamp(float $value, float $min, float $max): float
    {
        return max($min, min($max, $value));
    }
}
