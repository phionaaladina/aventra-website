<?php

namespace App\Filament\Widgets;

use App\Models\Enquiry;
use Filament\Widgets\ChartWidget;

/**
 * Doughnut of last-30-day enquiries: replied by email, still awaiting a reply, and phone-only
 * (those are answered by call or WhatsApp, so they are shown apart).
 */
class EnquiryReplyStatus extends ChartWidget
{
    protected static ?int $sort = 5;

    protected ?string $heading = 'Replies';

    protected ?string $description = 'Last 30 days';

    protected ?string $pollingInterval = null;

    protected ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $recent = Enquiry::query()->where('created_at', '>=', now()->subDays(30));
        $hasEmail = fn ($query) => $query->whereNotNull('email')->where('email', '!=', '');

        $replied = (clone $recent)->where($hasEmail)->has('replies')->count();
        $awaiting = (clone $recent)->where($hasEmail)->doesntHave('replies')->count();
        $phoneOnly = (clone $recent)->where(fn ($query) => $query->whereNull('email')->orWhere('email', ''))->count();

        return [
            'datasets' => [
                [
                    'label' => 'Enquiries',
                    'data' => [$replied, $awaiting, $phoneOnly],
                    'backgroundColor' => ['#168f98', '#efc33a', '#c9d6d3'],
                    'borderWidth' => 0,
                ],
            ],
            'labels' => ['Replied by email', 'Awaiting a reply', 'Phone only (call or WhatsApp)'],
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
