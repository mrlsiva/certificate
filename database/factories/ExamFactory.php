<?php

namespace Database\Factories;

use App\Models\Certificate;
use App\Models\Exam;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Exam>
 */
class ExamFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->randomElement([
            'Exam 1: Foundation Level',
            'Exam 2: Associate Level',
            'Exam 3: Professional Level',
            'Exam 4: Expert Level',
            'Practice Test Bundle',
            'Full Certification Exam',
        ]).' - '.fake()->bothify('##??');

        $actualPrice = fake()->randomElement([199, 249, 299, 349, 399, 499]);
        $discountType = fake()->randomElement(['none', 'flat', 'percentage']);
        $discountValue = match ($discountType) {
            'flat' => fake()->randomElement([20, 50, 75, 100]),
            'percentage' => fake()->randomElement([10, 15, 20, 25]),
            default => null,
        };

        return [
            'certificate_id' => Certificate::factory(),
            'title' => $title,
            'short_description' => fake()->sentence(20),
            'description' => '<p>'.implode('</p><p>', fake()->paragraphs(4)).'</p>',
            'actual_price' => $actualPrice,
            'discount_type' => $discountType,
            'discount_value' => $discountValue,
            'offer_label' => fake()->optional(0.4)->randomElement(['Best Seller', 'Most Popular', 'Limited Offer']),
            'terms_conditions' => '<p>'.implode('</p><p>', fake()->paragraphs(2)).'</p>',
            'status' => true,
            'sort_order' => fake()->numberBetween(0, 100),
            'seo_title' => $title,
            'seo_description' => fake()->sentence(15),
        ];
    }
}
