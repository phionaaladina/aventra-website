<?php

namespace App\Filament\Widgets;

use App\Models\Enquiry;
use Filament\Widgets\ChartWidget;

/**
 * Doughnut of which enquiry forms were used in the last 30 days (flights, visas, study abroad...).
 */
class EnquiriesByForm extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Enquiries by type';

    protected ?string $description = 'Last 30 days';

    protected ?string $pollingInterval = null;

    protected ?string $maxHeight = '260px';

    /**
     * Brand teal and gold first, then supporting colours.
     *
     * @var list<string>
     */
    private const COLOURS = ['#168f98', '#efc33a', '#086365', '#e07a5f', '#81b29a', '#6c8ead', '#b5838d', '#9aa5a8', '#c08a3e', '#5e548e'];

    protected function getData(): array
    {
        $counts = Enquiry::query()
            ->where('created_at', '>=', now()->subDays(30))
            ->selectRaw('form_type, count(*) as total')
            ->groupBy('form_type')
            ->orderByDesc('total')
            ->pluck('total', 'form_type');

        return [
            'datasets' => [
                [
                    'label' => 'Enquiries',
                    'data' => $counts->values()->all(),
                    'backgroundColor' => array_slice(self::COLOURS, 0, max($counts->count(), 1)),
                    'borderWidth' => 0,
                ],
            ],
            'labels' => $counts->keys()->map(fn (string $formType): string => ucfirst(str_replace(' enquiry', '', $formType)))->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['position' => 'bottom']],
            'scales' => ['x' => ['display' => false], 'y' => ['display' => false]],
            'cutout' => '62%',
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
