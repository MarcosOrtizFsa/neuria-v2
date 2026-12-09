<?php

namespace Database\Factories;

use App\Models\EditorialBrief;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EditorialBrief>
 */
class EditorialBriefFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'requested_by' => User::factory(),
            'context_task' => fake()->paragraphs(3, true),
            'text_type' => 'NOTICIA',
            'tones' => ['NEUTRAL'],
            'language_level' => 'DIRECTO',
            'length_format' => 'MEDIUM',
            'paragraph_format' => 'SHORT_PARAGRAPHS',
            'citation_style' => 'NONE',
            'status' => 'PENDIENTE',
        ];
    }
}
