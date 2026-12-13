<?php

namespace App\Http\Controllers;

use App\Cms\SiteIcon;
use Illuminate\Http\JsonResponse;

class WebManifestController extends Controller
{
    /**
     * site.webmanifest: the name and icons used when the site is added to a phone's home screen.
     */
    public function __invoke(): JsonResponse
    {
        $icon = SiteIcon::current();

        return response()->json([
            'name' => 'Aventra',
            'short_name' => 'Aventra',
            'icons' => collect([192, 512])->map(fn (int $size): array => [
                'src' => $icon->url($size),
                'sizes' => "{$size}x{$size}",
                'type' => 'image/png',
            ])->all(),
            'theme_color' => '#168f98',
            'background_color' => '#ffffff',
            'display' => 'standalone',
        ], options: JSON_UNESCAPED_SLASHES)->header('Content-Type', 'application/manifest+json');
    }
}
