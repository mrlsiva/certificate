<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class CustomerController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $customers = Customer::withCount('orders')->select('customers.*');

            return DataTables::of($customers)
                ->addColumn('orders_count', fn (Customer $customer) => $customer->orders_count)
                ->editColumn('created_at', fn (Customer $customer) => $customer->created_at->format('d M Y'))
                ->addColumn('action', fn (Customer $customer) => view('admin.customers.partials.actions', compact('customer'))->render())
                ->rawColumns(['action'])
                ->toJson();
        }

        return view('admin.customers.index');
    }

    public function show(Customer $customer): View
    {
        $customer->load(['orders.certificate', 'orders.exam']);

        return view('admin.customers.show', compact('customer'));
    }
}
