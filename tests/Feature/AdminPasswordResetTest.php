<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\AdminPasswordReset;
use Filament\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Filament\Auth\Pages\PasswordReset\RequestPasswordReset;
use Filament\Auth\Pages\PasswordReset\ResetPassword;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_sign_in_page_links_to_forgot_password(): void
    {
        $this->get(Filament::getLoginUrl())
            ->assertOk()
            ->assertSee(Filament::getRequestPasswordResetUrl());
    }

    public function test_an_admin_is_emailed_a_reset_link(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['email' => 'admin@example.com']);

        Livewire::test(RequestPasswordReset::class)
            ->fillForm(['email' => 'admin@example.com'])
            ->call('request')
            ->assertHasNoFormErrors();

        Notification::assertSentTo($admin, AdminPasswordReset::class, fn (AdminPasswordReset $email): bool => $email->connection === 'sync');
    }

    public function test_the_reset_email_is_sent_straight_away_not_left_waiting_in_the_queue(): void
    {
        // As on the hosting: queued work waits in the database for a worker that never runs
        config(['queue.default' => 'database']);
        Mail::fake();
        User::factory()->create(['email' => 'admin@example.com']);

        Livewire::test(RequestPasswordReset::class)
            ->fillForm(['email' => 'admin@example.com'])
            ->call('request');

        $this->assertSame(0, DB::table('jobs')->count());
        $this->assertInstanceOf(AdminPasswordReset::class, app(ResetPasswordNotification::class, ['token' => 'abc']));
    }

    public function test_an_unknown_email_is_not_sent_anything(): void
    {
        Notification::fake();

        Livewire::test(RequestPasswordReset::class)
            ->fillForm(['email' => 'nobody@example.com'])
            ->call('request');

        Notification::assertNothingSent();
    }

    public function test_the_link_lets_the_admin_choose_a_new_password(): void
    {
        $admin = User::factory()->create(['email' => 'admin@example.com']);
        $token = Password::broker()->createToken($admin);

        Livewire::test(ResetPassword::class, ['email' => 'admin@example.com', 'token' => $token])
            ->fillForm(['password' => 'new-secret-123', 'passwordConfirmation' => 'new-secret-123'])
            ->call('resetPassword')
            ->assertHasNoFormErrors();

        $this->assertTrue(Hash::check('new-secret-123', $admin->fresh()->password));
    }
}
