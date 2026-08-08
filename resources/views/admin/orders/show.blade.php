<x-admin-layout title="Order #{{ $order->order_number }}">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Order #{{ $order->order_number }}</h5>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Orders
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header bg-white fw-semibold">Invoice</div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-6">
                            <div class="text-muted small">Billed To</div>
                            <div class="fw-semibold">{{ $order->customer?->name }}</div>
                            <div>{{ $order->customer?->email }}</div>
                            <div>{{ $order->customer?->phone }}</div>
                            <div>{{ $order->customer?->country }}</div>
                        </div>
                        <div class="col-6 text-md-end">
                            <div class="text-muted small">Order Date</div>
                            <div class="fw-semibold">{{ $order->created_at->format('d M Y, h:i A') }}</div>
                            <div class="text-muted small mt-2">Payment Method</div>
                            <div>{{ ucfirst($order->payment_method) }}</div>
                        </div>
                    </div>

                    <table class="table">
                        <thead class="table-light">
                            <tr><th>Item</th><th class="text-end">Amount</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $order->exam?->title }}</div>
                                    <div class="text-muted small">{{ $order->certificate?->name }}</div>
                                </td>
                                <td class="text-end">${{ number_format((float) $order->actual_amount, 2) }}</td>
                            </tr>
                            @if ($order->discount_amount > 0)
                                <tr>
                                    <td>Discount @if($order->coupon_code) ({{ $order->coupon_code }}) @endif</td>
                                    <td class="text-end text-danger">-${{ number_format((float) $order->discount_amount, 2) }}</td>
                                </tr>
                            @endif
                            <tr class="fw-bold">
                                <td>Total</td>
                                <td class="text-end">${{ number_format((float) $order->amount, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-white fw-semibold">Order Status</div>
                <div class="card-body">
                    <p>Current Status: <x-order-status-badge :status="$order->status" /></p>
                    <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <select name="status" class="form-select mb-3">
                            @foreach (['pending', 'completed', 'failed', 'refunded'] as $status)
                                <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-primary w-100">Update Status</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
