<?php

namespace Tests\Feature;

use App\Filament\Pages\Dashboard;
use App\Filament\Widgets\EnquiriesByForm;
use App\Filament\Widgets\EnquiryStats;
use App\Filament\Widgets\LatestEnquiries;
use App\Filament\Widgets\QuickLinks;
use App\Models\Enquiry;
use App\Models\User;
use Filament\Widgets\AccountWidget;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_greets_the_admin_and_shows_the_summary_widgets_without_the_sign_out_card(): void
    {
        $this->actingAs(User::factory()->create(['name' => 'Aventra Admin']));

        $this->get(Dashboard::getUrl())
            ->assertOk()
            ->assertSee('Aventra.')
            ->assertSee('Here is what is happening on the website.')
            ->assertSeeLivewire(QuickLinks::class)
            ->assertSeeLivewire(EnquiryStats::class)
            ->assertSeeLivewire(LatestEnquiries::class)
            ->assertSeeLivewire(EnquiriesByForm::class)
            ->assertDontSeeLivewire(AccountWidget::class);
    }

    public function test_enquiry_stats_count_recent_enquiries_and_name_the_most_asked_about_subject(): void
    {
        $this->actingAs(User::factory()->create());
        $this->createEnquiry('Safaris');
        $this->createEnquiry('Safaris');
        $this->createEnquiry('Air Ticketing');
        $this->createEnquiry('Study Abroad', receivedAt: now()->subDays(40));

        Livewire::test(EnquiryStats::class)
            ->assertSee('New today')
            ->assertSee('Most asked about')
            ->assertSee('Safaris')
            ->assertSee('2 in the last 30 days');
    }

    public function test_latest_enquiries_lists_the_newest_enquiries_first(): void
    {
        $this->actingAs(User::factory()->create());
        $this->createEnquiry('Study Abroad', name: 'Older Enquirer', receivedAt: now()->subDays(3));
        $this->createEnquiry('Safaris', name: 'Newest Enquirer');

        Livewire::test(LatestEnquiries::class)
            ->assertSeeInOrder(['Newest Enquirer', 'Older Enquirer']);
    }

    private function createEnquiry(string $interest, string $name = 'Jane Traveller', ?\DateTimeInterface $receivedAt = null): Enquiry
    {
        $enquiry = Enquiry::query()->create([
            'form_type' => 'general enquiry',
            'full_name' => $name,
            'email' => 'jane@example.com',
            'programme_interest' => $interest,
            'message' => 'Please send me details.',
        ]);

        if ($receivedAt) {
            $enquiry->forceFill(['created_at' => $receivedAt])->save();
        }

        return $enquiry;
    }
}
