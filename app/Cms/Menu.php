<?php

namespace App\Cms;

use App\Models\Page;
use Closure;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;

/**
 * The menu at the top of every page (edited under Site-wide settings → Top menu).
 */
class Menu
{
    /**
     * The most menu items, and letters in them all together, that fit beside the logo on a laptop screen.
     */
    private const MAX_ITEMS = 7;

    private const MAX_LETTERS = 90;

    /**
     * @return list<Repeater|TextInput|Select>
     */
    public static function fields(): array
    {
        return [
            Fields::cards('items', 'Menu items', 'Menu item', [
                Fields::text('label', 'Words in the menu', required: true)->maxLength(30),
                Fields::link('link', 'Goes to'),
                Select::make('dropdown')
                    ->label('Dropdown under it')
                    ->options([
                        'none' => 'No dropdown',
                        'list' => 'My own list of links',
                        'programmes' => 'The internship programmes (always up to date)',
                    ])
                    ->default('none')
                    ->selectablePlaceholder(false)
                    ->required()
                    ->live()
                    ->columnSpanFull(),
                Fields::cards('children', 'Dropdown links', 'Link', [
                    Fields::text('label', 'Words', required: true)->maxLength(60),
                    Fields::link('link', 'Goes to'),
                ], 'label')->visible(fn (Get $get): bool => $get('dropdown') === 'list'),
            ], 'label')
                ->helperText('Up to '.self::MAX_ITEMS.' items fit in the menu. Keep the words short.')
                ->minItems(1)
                ->maxItems(self::MAX_ITEMS)
                ->rule(fn (): Closure => function (string $attribute, mixed $value, Closure $fail): void {
                    $letters = collect((array) $value)->sum(fn (mixed $item): int => mb_strlen((string) ($item['label'] ?? '')));

                    if ($letters > self::MAX_LETTERS) {
                        $fail("The menu words are too long together ({$letters} letters, the most that fits is ".self::MAX_LETTERS.'). Shorten some of them.');
                    }
                }),
            Fields::text('button_label', 'Button at the end of the menu', required: true)->maxLength(16),
            Fields::link('button_link', 'Button goes to'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        $links = fn (array $children): array => collect($children)
            ->map(fn (string $label, string $link): array => ['label' => $label, 'link' => $link])
            ->values()
            ->all();

        return [
            'items' => [
                ['label' => 'Home', 'link' => 'home', 'dropdown' => 'none', 'children' => []],
                ['label' => 'Our Services', 'link' => 'services', 'dropdown' => 'list', 'children' => $links([
                    'services#air-ticketing' => 'Air Ticketing',
                    'services#visas' => 'Visa Application Assistance',
                    'services#tour-packages' => 'Tour Packages',
                    'services#safaris' => 'Safaris',
                    'services#hotels' => 'Hotel Bookings',
                    'services#airport-transfers' => 'Airport Transfers',
                ])],
                ['label' => 'Tour Packages', 'link' => 'tours', 'dropdown' => 'none', 'children' => []],
                ['label' => 'Safaris', 'link' => 'safaris', 'dropdown' => 'list', 'children' => $links([
                    'safaris#safaris' => 'Local Safaris',
                    'safaris#regional-safaris' => 'Regional Safaris',
                ])],
                ['label' => 'Study Abroad', 'link' => 'study-abroad', 'dropdown' => 'list', 'children' => $links([
                    'study-abroad#ielts' => 'IELTS',
                    'study-abroad#study' => 'Study Abroad',
                    'study-abroad#china-scholarships' => 'China Scholarships',
                    'study-abroad#uk-scholarships' => 'UK Partial Scholarships',
                    'study-abroad#scholarships-ielts' => 'Other Scholarships',
                ])],
                ['label' => 'Paid Hospitality Internships', 'link' => 'internships', 'dropdown' => 'programmes', 'children' => []],
                ['label' => 'About Us', 'link' => 'about', 'dropdown' => 'none', 'children' => []],
            ],
            'button_label' => 'Contact',
            'button_link' => 'contact',
        ];
    }

    /**
     * The menu as the header shows it.
     *
     * @return list<array{id: string, label: string, url: string, current: bool, children: list<array{label: string, url: string}>}>
     */
    public static function items(): array
    {
        return collect(Page::site()->items('menu', 'items'))
            ->filter(fn (array $item): bool => filled($item['label'] ?? null))
            ->values()
            ->map(fn (array $item, int $position): array => [
                'id' => 'menu-'.($position + 1),
                'label' => $item['label'],
                'url' => Links::url($item['link'] ?? null),
                'current' => Links::isCurrent($item['link'] ?? null),
                'children' => self::children($item),
            ])
            ->all();
    }

    /**
     * @param  array<string, mixed>  $item
     * @return list<array{label: string, url: string}>
     */
    private static function children(array $item): array
    {
        return match ($item['dropdown'] ?? 'none') {
            'programmes' => Internships::programmes()
                ->map(fn (array $programme): array => ['label' => $programme['country'], 'url' => route('internships.show', $programme['slug'])])
                ->all(),
            'list' => collect($item['children'] ?? [])
                ->filter(fn (array $child): bool => filled($child['label'] ?? null))
                ->map(fn (array $child): array => ['label' => $child['label'], 'url' => Links::url($child['link'] ?? null)])
                ->values()
                ->all(),
            default => [],
        };
    }
}
