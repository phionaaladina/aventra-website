<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

/**
 * The admin home: a greeting, enquiry figures, charts (over time, by type, top subjects, replies) and shortcuts
 * (App\Filament\Widgets). Signing out is in the account menu at the top right.
 */
class Dashboard extends BaseDashboard
{
    public function getColumns(): int|array
    {
        return ['default' => 1, 'lg' => 3];
    }

    public function getSubheading(): ?string
    {
        $firstName = str(auth()->user()?->name ?? '')->before(' ')->toString();
        $greeting = match (true) {
            now()->hour < 12 => 'Good morning',
            now()->hour < 17 => 'Good afternoon',
            default => 'Good evening',
        };

        return $greeting.($firstName !== '' ? ", {$firstName}" : '').'. Here is what is happening on the website.';
    }
}
