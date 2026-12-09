<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\WritingStyle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WritingStyle>
 */
class WritingStyleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(3, true),
            'traits' => fake()->paragraph(),
            'is_active' => true,
            'created_by' => User::factory(),
        ];
    }
}
