<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Exam;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $exam = Exam::inRandomOrder()->first() ?? Exam::factory()->create();
        $actual = (float) $exam->actual_price;
        $discounted = (float) ($exam->discounted_price ?? $actual);

        return [
            'order_number' => Order::generateOrderNumber(),
            'customer_id' => Customer::factory(),
            'certificate_id' => $exam->certificate_id,
            'exam_id' => $exam->id,
            'coupon_code' => null,
            'actual_amount' => $actual,
            'discount_amount' => $actual - $discounted,
            'amount' => $discounted,
            'status' => 'completed',
            'payment_method' => 'placeholder',
        ];
    }
}
