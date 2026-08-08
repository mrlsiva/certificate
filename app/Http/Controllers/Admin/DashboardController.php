<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Exam;
use App\Models\Faq;
use App\Models\Order;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $cards = [
            'certificates' => Certificate::count(),
            'exams' => Exam::count(),
            'faqs' => Faq::count(),
            'orders' => Order::count(),
        ];

        $recentOrders = Order::with(['customer', 'certificate', 'exam'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('cards', 'recentOrders'));
    }
}
