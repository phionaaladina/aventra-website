<?php

namespace Tests\Feature;

use App\Filament\Pages\Dashboard;
use App\Filament\Resources\AuditLogs\AuditLogResource;
use App\Filament\Resources\AuditLogs\Pages\ListAuditLogs;
use App\Filament\Widgets\RecentActivity;
use App\Models\AuditLog;
use App\Models\Enquiry;
use App\Models\Page;
use App\Models\User;
use Filament\Auth\Pages\Login;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_signing_in_is_recorded_with_who_signed_in(): void
    {
        $admin = User::factory()->create(['email' => 'admin@example.com', 'password' => 'secret-password']);

        Livewire::test(Login::class)
            ->fillForm(['email' => 'admin@example.com', 'password' => 'secret-password'])
            ->call('authenticate');

        $entry = AuditLog::query()->where('event', 'signed_in')->sole();
        $this->assertTrue($entry->user->is($admin));
    }

    public function test_a_failed_sign_in_is_recorded_without_the_password(): void
    {
        User::factory()->create(['email' => 'admin@example.com', 'password' => 'secret-password']);

        Livewire::test(Login::class)
            ->fillForm(['email' => 'admin@example.com', 'password' => 'wrong-guess'])
            ->call('authenticate');

        $entry = AuditLog::query()->where('event', 'sign_in_failed')->sole();
        $this->assertNull($entry->user_id);
        $this->assertStringContainsString('admin@example.com', $entry->description);
        $this->assertStringNotContainsString('wrong-guess', json_encode($entry->toArray()));
    }

    public function test_every_email_sent_is_recorded_with_recipient_and_subject_but_not_its_contents(): void
    {
        Mail::raw('Your code is 123456', function ($message): void {
            $message->to('client@example.com')->subject('Here is your sign-in code');
        });

        $entry = AuditLog::query()->where('event', 'email_sent')->sole();
        $this->assertSame('Email to client@example.com: Here is your sign-in code', $entry->description);
        $this->assertStringNotContainsString('123456', json_encode($entry->toArray()));
    }

    public function test_editing_website_content_records_the_page_and_sections_changed(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);
        $page = Page::forSlug('home');
        $page->content = ['trips' => ['title' => 'Favourite Trips']];
        $page->save();

        $entry = AuditLog::query()->where('event', 'content_edited')->sole();
        $this->assertTrue($entry->user->is($admin));
        $this->assertSame('Edited Home: 5. Popular Trips', $entry->description);
    }

    public function test_enquiries_and_staff_changes_are_recorded(): void
    {
        $this->actingAs(User::factory()->create());

        $enquiry = Enquiry::factory()->create(['full_name' => 'Jane Traveller']);
        $enquiry->delete();
        $colleague = User::factory()->create(['name' => 'Sam Staff']);
        $colleague->update(['has_email_authentication' => true]);
        $colleague->update(['remember_token' => 'ignored']);

        $this->assertSame([
            'staff_added',
            'enquiry_received',
            'enquiry_deleted',
            'staff_added',
            'staff_edited',
        ], AuditLog::query()->orderBy('id')->pluck('event')->all());
        $this->assertSame('Staff account Sam Staff: turned the sign-in code on', AuditLog::query()->where('event', 'staff_edited')->value('description'));
    }

    public function test_the_audit_log_page_lists_entries_and_cannot_change_them(): void
    {
        $this->actingAs(User::factory()->create());
        $entry = AuditLog::factory()->emailSent('office@example.com', 'New enquiry')->create();

        $this->get(AuditLogResource::getUrl())->assertOk()->assertSee('Audit log');

        Livewire::test(ListAuditLogs::class)
            ->assertCanSeeTableRecords([$entry])
            ->assertSee('Email to office@example.com: New enquiry');

        $this->assertFalse(AuditLogResource::canCreate());
        $this->assertFalse(AuditLogResource::canEdit($entry));
        $this->assertFalse(AuditLogResource::canDelete($entry));
    }

    public function test_the_dashboard_shows_recent_activity(): void
    {
        $this->actingAs(User::factory()->create());
        AuditLog::factory()->emailSent('office@example.com', 'New enquiry')->create();

        $this->get(Dashboard::getUrl())->assertSeeLivewire(RecentActivity::class);

        Livewire::test(RecentActivity::class)
            ->assertSee('Email to office@example.com: New enquiry')
            ->assertSee('View full audit log');
    }
}
