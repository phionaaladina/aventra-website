<?php

namespace Tests\Feature;

use App\Filament\Pages\Dashboard;
use App\Filament\Widgets\EnquiriesByForm;
use App\Filament\Widgets\EnquiriesOverTime;
use App\Filament\Widgets\EnquiryReplyStatus;
use App\Filament\Widgets\EnquiryStats;
use App\Filament\Widgets\QuickLinks;
use App\Filament\Widgets\TopEnquirySubjects;
use App\Models\Enquiry;
use App\Models\EnquiryReply;
use App\Models\User;
use Filament\Widgets\AccountWidget;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['name' => 'Aventra Admin']));
    }

    public function test_dashboard_greets_the_admin_and_shows_summaries_only(): void
    {
        $this->get(Dashboard::getUrl())
            ->assertOk()
            ->assertSee('Aventra.')
            ->assertSee('Here is what is happening on the website.')
            ->assertSeeLivewire(EnquiryStats::class)
            ->assertSeeLivewire(EnquiriesOverTime::class)
            ->assertSeeLivewire(EnquiriesByForm::class)
            ->assertSeeLivewire(TopEnquirySubjects::class)
            ->assertSeeLivewire(EnquiryReplyStatus::class)
            ->assertSeeLivewire(QuickLinks::class)
            ->assertDontSeeLivewire(AccountWidget::class);
    }

    public function test_left_menu_has_a_sign_out_button(): void
    {
        $this->get(Dashboard::getUrl())
            ->assertOk()
            ->assertSee('Signed in as Aventra Admin')
            ->assertSee(filament()->getLogoutUrl(), escape: false)
            ->assertSee('Sign out');
    }

    public function test_enquiry_stats_count_today_and_all_time(): void
    {
        Enquiry::factory()->count(2)->create();
        Enquiry::factory()->create(['created_at' => now()->subDays(40)]);

        Livewire::test(EnquiryStats::class)
            ->assertSee('New today')
            ->assertSee('All enquiries')
            ->assertSee('Awaiting an email reply');
    }

    public function test_top_subjects_chart_ranks_the_last_30_days_by_count(): void
    {
        Enquiry::factory()->count(2)->create(['programme_interest' => 'Safaris']);
        Enquiry::factory()->create(['programme_interest' => 'Air Ticketing']);
        Enquiry::factory()->create(['programme_interest' => 'Study Abroad', 'created_at' => now()->subDays(40)]);

        $data = $this->chartData(TopEnquirySubjects::class);

        $this->assertSame(['Safaris', 'Air Ticketing'], $data['labels']);
        $this->assertSame([2, 1], array_map('intval', $data['datasets'][0]['data']));
    }

    public function test_reply_chart_separates_replied_awaiting_and_phone_only_enquiries(): void
    {
        EnquiryReply::factory()->create();
        Enquiry::factory()->count(2)->create();
        Enquiry::factory()->withoutEmail()->create();

        $this->assertSame([1, 2, 1], $this->chartData(EnquiryReplyStatus::class)['datasets'][0]['data']);
    }

    public function test_enquiries_over_time_has_one_point_per_day_for_the_chosen_period(): void
    {
        Enquiry::factory()->create();

        $data = $this->chartData(EnquiriesOverTime::class, filter: '7');

        $this->assertCount(7, $data['labels']);
        $this->assertSame(1, end($data['datasets'][0]['data']));
    }

    /**
     * @param  class-string  $widget
     * @return array{labels: list<string>, datasets: list<array<string, mixed>>}
     */
    private function chartData(string $widget, ?string $filter = null): array
    {
        $component = Livewire::test($widget);
        if ($filter !== null) {
            $component->set('filter', $filter);
        }

        return (fn (): array => $this->getData())->call($component->instance());
    }
}
