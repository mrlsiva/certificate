<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $orders = Order::with(['customer', 'certificate', 'exam'])->select('orders.*');

            return DataTables::of($orders)
                ->addColumn('customer', fn (Order $order) => $order->customer?->name)
                ->addColumn('certificate', fn (Order $order) => $order->certificate?->name)
                ->addColumn('exam', fn (Order $order) => $order->exam?->title)
                ->addColumn('amount', fn (Order $order) => number_format((float) $order->amount, 2))
                ->editColumn('created_at', fn (Order $order) => $order->created_at->format('d M Y'))
                ->addColumn('status_badge', fn (Order $order) => view('admin.orders.partials.status-badge', compact('order'))->render())
                ->addColumn('action', fn (Order $order) => view('admin.orders.partials.actions', compact('order'))->render())
                ->rawColumns(['status_badge', 'action'])
                ->toJson();
        }

        return view('admin.orders.index');
    }

    public function show(Order $order): View
    {
        $order->load(['customer', 'certificate', 'exam']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:pending,completed,failed,refunded'],
        ]);

        $order->update(['status' => $request->input('status')]);

        return back()->with('success', 'Order status updated successfully.');
    }
}
