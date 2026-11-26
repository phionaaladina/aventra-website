<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Models\Enquiry;
use Carbon\CarbonInterface;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Collection;

/**
 * Dashboard summary of website enquiries: today, the last 7 days (with a daily trend), those still awaiting an email reply,
 * and what people asked about most in the last 30 days. Each figure links to the enquiries list.
 */
class EnquiryStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected ?string $pollingInterval = '60s';

    protected function getStats(): array
    {
        $enquiriesUrl = EnquiryResource::getUrl('index');
        $today = $this->countBetween(today(), now());
        $yesterday = $this->countBetween(today()->subDay(), today());
        $lastSevenDays = $this->countBetween(today()->subDays(6), now());
        $previousSevenDays = $this->countBetween(today()->subDays(13), today()->subDays(6));
        $thisMonth = $this->countBetween(now()->startOfMonth(), now());
        $topSubject = $this->mostAskedAbout();
        $awaitingReply = Enquiry::query()
            ->where('created_at', '>=', now()->subDays(30))
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->doesntHave('replies')
            ->count();

        return [
            Stat::make('New today', $today)
                ->description($yesterday === 1 ? '1 yesterday' : "{$yesterday} yesterday")
                ->descriptionIcon(Heroicon::OutlinedClock)
                ->color($today > 0 ? 'primary' : 'gray')
                ->url($enquiriesUrl),
            Stat::make('Last 7 days', $lastSevenDays)
                ->description($this->compareWithPrevious($lastSevenDays, $previousSevenDays))
                ->descriptionIcon($lastSevenDays >= $previousSevenDays ? Heroicon::ArrowTrendingUp : Heroicon::ArrowTrendingDown)
                ->chart($this->dailyCounts(7)->all())
                ->color($lastSevenDays >= $previousSevenDays ? 'success' : 'warning')
                ->url($enquiriesUrl),
            Stat::make('Awaiting an email reply', $awaitingReply)
                ->description("{$thisMonth} enquiries so far in ".now()->format('F'))
                ->descriptionIcon(Heroicon::OutlinedEnvelope)
                ->color($awaitingReply > 0 ? 'warning' : 'success')
                ->url($enquiriesUrl),
            Stat::make('Most asked about', $topSubject['label'] ?? 'No enquiries yet')
                ->description($topSubject ? "{$topSubject['count']} in the last 30 days" : 'Last 30 days')
                ->descriptionIcon(Heroicon::OutlinedSparkles)
                ->url($enquiriesUrl),
        ];
    }

    private function countBetween(CarbonInterface $from, CarbonInterface $until): int
    {
        return Enquiry::query()->where('created_at', '>=', $from)->where('created_at', '<', $until)->count();
    }

    /**
     * Enquiries per day, oldest first, ending today.
     *
     * @return Collection<int, int>
     */
    private function dailyCounts(int $days): Collection
    {
        $counts = Enquiry::query()
            ->where('created_at', '>=', today()->subDays($days - 1))
            ->pluck('created_at')
            ->countBy(fn (CarbonInterface $receivedAt): string => $receivedAt->toDateString());

        return collect(range($days - 1, 0))
            ->map(fn (int $daysAgo): int => $counts->get(today()->subDays($daysAgo)->toDateString(), 0));
    }

    private function compareWithPrevious(int $current, int $previous): string
    {
        $difference = $current - $previous;

        return match (true) {
            $difference > 0 => "{$difference} more than the week before",
            $difference < 0 => abs($difference).' fewer than the week before',
            default => 'Same as the week before',
        };
    }

    /**
     * @return array{label: string, count: int}|null
     */
    private function mostAskedAbout(): ?array
    {
        $top = Enquiry::query()
            ->where('created_at', '>=', now()->subDays(30))
            ->whereNotNull('programme_interest')
            ->where('programme_interest', '!=', '')
            ->selectRaw('programme_interest, count(*) as total')
            ->groupBy('programme_interest')
            ->orderByDesc('total')
            ->first();

        return $top ? ['label' => $top->programme_interest, 'count' => (int) $top->total] : null;
    }
}
