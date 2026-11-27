<?php

namespace App\Filament\Widgets;

use App\Models\Enquiry;
use Filament\Widgets\ChartWidget;

/**
 * Bar chart of the five subjects people asked about most in the last 30 days (Safaris, Air Ticketing...).
 */
class TopEnquirySubjects extends ChartWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = ['default' => 'full', 'lg' => 2];

    protected ?string $heading = 'Most asked about';

    protected ?string $description = 'Top five subjects in the last 30 days';

    protected ?string $pollingInterval = null;

    protected ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $subjects = Enquiry::query()
            ->where('created_at', '>=', now()->subDays(30))
            ->whereNotNull('programme_interest')
            ->where('programme_interest', '!=', '')
            ->selectRaw('programme_interest, count(*) as total')
            ->groupBy('programme_interest')
            ->orderByDesc('total')
            ->limit(5)
            ->pluck('total', 'programme_interest');

        return [
            'datasets' => [
                [
                    'label' => 'Enquiries',
                    'data' => $subjects->values()->all(),
                    'backgroundColor' => ['#168f98', '#086365', '#efc33a', '#81b29a', '#6c8ead'],
                    'borderRadius' => 8,
                    'barThickness' => 22,
                ],
            ],
            'labels' => $subjects->keys()->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins' => ['legend' => ['display' => false]],
            'scales' => ['x' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]], 'y' => ['grid' => ['display' => false]]],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
