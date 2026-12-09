<?php

namespace Database\Factories;

use App\Models\EditorialBrief;
use App\Models\EditorialBriefMedia;
use App\Models\MediaOutlet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EditorialBriefMedia>
 */
class EditorialBriefMediaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'editorial_brief_id' => EditorialBrief::factory(),
            'media_outlet_id' => MediaOutlet::factory(),
            'title' => fake()->sentence(),
            'summary' => fake()->paragraph(),
            'body' => fake()->paragraphs(5, true),
            'status' => 'BORRADOR',
        ];
    }
}
