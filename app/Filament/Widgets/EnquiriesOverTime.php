<?php

namespace App\Filament\Widgets;

use App\Models\Enquiry;
use Carbon\CarbonInterface;
use Filament\Widgets\ChartWidget;

/**
 * Line chart of enquiries per day (or per week for the 90-day view), with a period picker.
 */
class EnquiriesOverTime extends ChartWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = ['default' => 'full', 'lg' => 2];

    protected ?string $heading = 'Enquiries over time';

    protected ?string $pollingInterval = null;

    protected ?string $maxHeight = '260px';

    public ?string $filter = '30';

    protected function getFilters(): ?array
    {
        return [
            '7' => 'Last 7 days',
            '30' => 'Last 30 days',
            '90' => 'Last 90 days',
        ];
    }

    public function getDescription(): ?string
    {
        return 'How many enquiries came in, '.($this->days() === 90 ? 'week by week' : 'day by day').'.';
    }

    protected function getData(): array
    {
        $days = $this->days();
        $byWeek = $days === 90;
        $start = today()->subDays($days - 1);
        $bucket = fn (CarbonInterface $date): string => $byWeek ? $date->copy()->startOfWeek()->toDateString() : $date->toDateString();

        $counts = Enquiry::query()
            ->where('created_at', '>=', $start)
            ->pluck('created_at')
            ->countBy($bucket);

        $periods = collect(range(0, $days - 1))
            ->map(fn (int $offset): CarbonInterface => $start->copy()->addDays($offset))
            ->unique($bucket)
            ->values();

        return [
            'datasets' => [
                [
                    'label' => 'Enquiries',
                    'data' => $periods->map(fn (CarbonInterface $date): int => $counts->get($bucket($date), 0))->all(),
                    'borderColor' => '#168f98',
                    'backgroundColor' => '#168f9826',
                    'pointBackgroundColor' => '#efc33a',
                    'pointBorderColor' => '#168f98',
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
            'labels' => $periods->map(fn (CarbonInterface $date): string => ($byWeek ? 'w/c ' : '').$date->format('j M'))->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['display' => false]],
            'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    /**
     * The chosen period, limited to the offered choices (the filter value comes from the browser).
     */
    private function days(): int
    {
        return match ($this->filter) {
            '7' => 7,
            '90' => 90,
            default => 30,
        };
    }
}
