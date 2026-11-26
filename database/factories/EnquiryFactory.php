<?php

namespace Database\Factories;

use App\EnquiryForm;
use App\Models\Enquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Enquiry>
 */
class EnquiryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'form_type' => EnquiryForm::General->storedName(),
            'full_name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->numerify('+256 7## ### ###'),
            'programme_interest' => fake()->randomElement(['Safaris', 'Air Ticketing', 'Study Abroad', 'Visa Application Assistance']),
            'message' => fake()->sentence(),
        ];
    }

    /**
     * An enquirer who left only a phone number.
     */
    public function withoutEmail(): static
    {
        return $this->state(fn (): array => ['email' => null]);
    }

    /**
     * An enquiry from one of the website's forms (flight, visa, study...).
     */
    public function fromForm(EnquiryForm $form): static
    {
        return $this->state(fn (): array => ['form_type' => $form->storedName()]);
    }
}
