<?php

namespace Database\Factories;

use App\Models\EditorialBriefMedia;
use App\Models\EditorialBriefMediaAsset;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EditorialBriefMediaAsset>
 */
class EditorialBriefMediaAssetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'editorial_brief_media_id' => EditorialBriefMedia::factory(),
            'type' => 'IMAGE',
            'url' => fake()->imageUrl(),
            'title' => fake()->sentence(4),
            'caption' => fake()->sentence(),
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
