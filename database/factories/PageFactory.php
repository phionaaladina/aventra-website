<?php

namespace Database\Factories;

use App\Cms\Blueprints;
use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->randomElement(array_keys(Blueprints::all())),
            'meta_title' => null,
            'meta_description' => null,
            'content' => null,
        ];
    }

    public function slug(string $slug): static
    {
        return $this->state(fn () => ['slug' => $slug]);
    }
}
