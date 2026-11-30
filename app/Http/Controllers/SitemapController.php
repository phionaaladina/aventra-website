<?php

namespace App\Http\Controllers;

use App\Cms\Blueprints;
use App\Cms\Internships;
use App\Cms\PageBlueprint;
use App\Models\Page;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * sitemap.xml for search engines: every public website page, with when its content last changed.
     */
    public function __invoke(): Response
    {
        $lastChanged = Page::query()->pluck('updated_at', 'slug');

        $pages = collect(Blueprints::all())
            ->filter(fn (PageBlueprint $blueprint): bool => $blueprint->routeName() !== null)
            ->map(fn (PageBlueprint $blueprint): array => [
                'url' => route($blueprint->routeName()),
                'lastModified' => $lastChanged->get($blueprint->slug())?->toAtomString(),
                'priority' => $blueprint->slug() === 'home' ? '1.0' : '0.8',
            ])
            ->values();

        // Each Paid Hospitality Internship programme has its own page
        $pages = $pages->concat(Internships::programmes()->map(fn (array $programme): array => [
            'url' => route('internships.show', $programme['slug']),
            'lastModified' => $lastChanged->get('internships')?->toAtomString(),
            'priority' => '0.7',
        ]));

        return response()
            ->view('sitemap', ['pages' => $pages])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
