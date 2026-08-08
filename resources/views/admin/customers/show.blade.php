<x-admin-layout title="Customer Details">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">{{ $customer->name }}</h5>
        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Customers
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-white fw-semibold">Customer Info</div>
                <div class="card-body">
                    <p class="mb-1"><i class="fa-solid fa-envelope me-2 text-muted"></i>{{ $customer->email }}</p>
                    <p class="mb-1"><i class="fa-solid fa-phone me-2 text-muted"></i>{{ $customer->phone }}</p>
                    <p class="mb-0"><i class="fa-solid fa-globe me-2 text-muted"></i>{{ $customer->country }}</p>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white fw-semibold">Order History</div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>Order #</th><th>Certificate</th><th>Exam</th><th>Amount</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($customer->orders as $order)
                                <tr>
                                    <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></td>
                                    <td>{{ $order->certificate?->name }}</td>
                                    <td>{{ $order->exam?->title }}</td>
                                    <td>${{ number_format((float) $order->amount, 2) }}</td>
                                    <td><x-order-status-badge :status="$order->status" /></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">No orders yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
