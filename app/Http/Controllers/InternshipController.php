<?php

namespace App\Http\Controllers;

use App\Cms\Internships;
use App\Models\Page;
use Illuminate\Contracts\View\View;

class InternshipController extends Controller
{
    /**
     * One Paid Hospitality Internship programme: its details and its application form.
     */
    public function show(string $programme): View
    {
        $details = Internships::find($programme) ?? abort(404);

        return view('internship', [
            'page' => Page::forSlug('internships'),
            'programme' => $details,
            'otherProgrammes' => Internships::programmes()->reject(fn (array $other): bool => $other['slug'] === $details['slug']),
            'metaTitle' => "Paid Hospitality Internship: {$details['country']} | Aventra International Agency",
            'metaDescription' => str($details['summary'] ?? $details['text'])->limit(155)->toString(),
        ]);
    }
}
