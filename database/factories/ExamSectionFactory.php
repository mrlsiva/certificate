<?php

namespace Database\Factories;

use App\Models\Exam;
use App\Models\ExamSection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExamSection>
 */
class ExamSectionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'exam_id' => Exam::factory(),
            'title' => fake()->randomElement(['What You Will Learn', 'Exam Pattern', 'Eligibility Criteria', 'Career Benefits', 'Study Materials Included']),
            'description' => '<p>'.implode('</p><p>', fake()->paragraphs(2)).'</p>',
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }
}
