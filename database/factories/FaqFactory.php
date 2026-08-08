<?php

namespace Database\Factories;

use App\Models\Certificate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Faq>
 */
class FaqFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'certificate_id' => Certificate::factory(),
            'exam_id' => null,
            'question' => fake()->sentence(8).'?',
            'answer' => '<p>'.fake()->paragraph(3).'</p>',
            'sort_order' => fake()->numberBetween(0, 20),
            'status' => true,
        ];
    }
}
