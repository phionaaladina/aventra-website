<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\EditSection;
use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Models\Enquiry;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\Widget;

/**
 * Shortcuts on the dashboard to the jobs done most often: reading enquiries and editing the busiest content.
 */
class QuickLinks extends Widget
{
    protected static ?int $sort = 6;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.quick-links';

    /**
     * @return list<array{label: string, description: string, icon: Heroicon, url: string, newTab: bool, badge: ?string}>
     */
    public function getLinks(): array
    {
        $newThisWeek = Enquiry::query()->where('created_at', '>=', now()->subDays(7))->count();

        return [
            [
                'label' => 'Read enquiries',
                'description' => 'Messages from the website forms',
                'icon' => Heroicon::OutlinedInboxArrowDown,
                'url' => EnquiryResource::getUrl('index'),
                'newTab' => false,
                'badge' => $newThisWeek > 0 ? "{$newThisWeek} new this week" : null,
            ],
            [
                'label' => 'Home page banner',
                'description' => 'Headlines, videos and photo cards',
                'icon' => Heroicon::OutlinedFilm,
                'url' => EditSection::getUrl(['page' => 'home', 'section' => 'hero']),
                'newTab' => false,
                'badge' => null,
            ],
            [
                'label' => 'Our Services',
                'description' => 'Service rows, photos and videos',
                'icon' => Heroicon::OutlinedBriefcase,
                'url' => EditSection::getUrl(['page' => 'services', 'section' => 'services']),
                'newTab' => false,
                'badge' => null,
            ],
            [
                'label' => 'Contact details',
                'description' => 'Phone, WhatsApp, email and address',
                'icon' => Heroicon::OutlinedPhone,
                'url' => EditSection::getUrl(['page' => 'site', 'section' => 'contact']),
                'newTab' => false,
                'badge' => null,
            ],
            [
                'label' => 'Pop-up forms',
                'description' => 'Headings on the enquiry forms',
                'icon' => Heroicon::OutlinedChatBubbleLeftRight,
                'url' => EditSection::getUrl(['page' => 'site', 'section' => 'enquiry_forms']),
                'newTab' => false,
                'badge' => null,
            ],
            [
                'label' => 'View the website',
                'description' => 'Opens in a new tab',
                'icon' => Heroicon::OutlinedGlobeAlt,
                'url' => route('home'),
                'newTab' => true,
                'badge' => null,
            ],
        ];
    }
}
