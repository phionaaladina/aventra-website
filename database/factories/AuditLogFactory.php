<?php

namespace Database\Factories;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AuditLog>
 */
class AuditLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'event' => 'signed_in',
            'description' => 'Signed in to the admin',
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
        ];
    }

    /**
     * An email the site sent on its own (no staff member involved).
     */
    public function emailSent(string $to = 'client@example.com', string $subject = 'Thank you for your enquiry'): static
    {
        return $this->state(fn (): array => [
            'user_id' => null,
            'event' => 'email_sent',
            'description' => "Email to {$to}: {$subject}",
        ]);
    }
}
