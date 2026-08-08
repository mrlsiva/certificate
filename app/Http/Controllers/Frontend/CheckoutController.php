<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\CheckoutRequest;
use App\Models\Customer;
use App\Models\Exam;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(Exam $exam): View
    {
        abort_unless($exam->status, 404);

        $exam->load('certificate');

        return view('frontend.checkout.show', compact('exam'));
    }

    public function store(CheckoutRequest $request, Exam $exam): RedirectResponse
    {
        abort_unless($exam->status, 404);

        $data = $request->validated();

        $customer = Customer::updateOrCreate(
            ['email' => $data['email']],
            [
                'name' => $data['name'],
                'phone' => $data['phone'],
                'country' => $data['country'],
            ]
        );

        $actual = (float) $exam->actual_price;
        $discounted = (float) $exam->discounted_price;

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'customer_id' => $customer->id,
            'certificate_id' => $exam->certificate_id,
            'exam_id' => $exam->id,
            'coupon_code' => $data['coupon_code'] ?? null,
            'actual_amount' => $actual,
            'discount_amount' => $actual - $discounted,
            'amount' => $discounted,
            'status' => 'completed',
            'payment_method' => 'placeholder',
        ]);

        return redirect()->route('checkout.success', $order->order_number);
    }

    public function success(string $orderNumber): View
    {
        $order = Order::with(['customer', 'certificate', 'exam'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('frontend.checkout.success', compact('order'));
    }
}
