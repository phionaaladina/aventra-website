<?php

namespace Database\Factories;

use App\Models\Enquiry;
use App\Models\EnquiryReply;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EnquiryReply>
 */
class EnquiryReplyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'enquiry_id' => Enquiry::factory(),
            'user_id' => User::factory(),
            'subject' => 'Your enquiry with Aventra',
            'body' => fake()->paragraph(),
        ];
    }
}
