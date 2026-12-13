<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\AdminSignInCode;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class SignInCodeTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_with_the_sign_in_code_on_are_emailed_a_code_straight_away(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['email' => 'admin@example.com', 'password' => 'secret-password', 'has_email_authentication' => true]);

        Livewire::test(Login::class)
            ->fillForm(['email' => 'admin@example.com', 'password' => 'secret-password'])
            ->call('authenticate');

        $this->assertGuest();
        Notification::assertSentTo($admin, AdminSignInCode::class, fn (AdminSignInCode $email): bool => $email->connection === 'sync');
    }

    public function test_the_code_email_is_not_left_waiting_in_the_queue(): void
    {
        // As on the hosting: queued work waits in the database for a worker that never runs
        config(['queue.default' => 'database']);
        User::factory()->create(['email' => 'admin@example.com', 'password' => 'secret-password', 'has_email_authentication' => true]);

        Livewire::test(Login::class)
            ->fillForm(['email' => 'admin@example.com', 'password' => 'secret-password'])
            ->call('authenticate');

        $this->assertSame(0, DB::table('jobs')->count());
    }

    public function test_staff_without_the_sign_in_code_sign_in_with_their_password_only(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['email' => 'admin@example.com', 'password' => 'secret-password']);

        Livewire::test(Login::class)
            ->fillForm(['email' => 'admin@example.com', 'password' => 'secret-password'])
            ->call('authenticate');

        $this->assertAuthenticatedAs($admin);
        Notification::assertNothingSent();
    }

    public function test_staff_can_manage_the_sign_in_code_from_their_profile(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(Filament::getProfileUrl())
            ->assertOk()
            ->assertSee('Email verification codes');
    }
}
