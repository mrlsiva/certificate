<x-admin-layout title="Dashboard">
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card bg-grad-1 p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small opacity-75">Total Certificates</div>
                        <div class="fs-3 fw-bold">{{ $cards['certificates'] }}</div>
                    </div>
                    <div class="icon-circle"><i class="fa-solid fa-award"></i></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card bg-grad-2 p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small opacity-75">Total Exams</div>
                        <div class="fs-3 fw-bold">{{ $cards['exams'] }}</div>
                    </div>
                    <div class="icon-circle"><i class="fa-solid fa-file-lines"></i></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card bg-grad-3 p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small opacity-75">Total FAQs</div>
                        <div class="fs-3 fw-bold">{{ $cards['faqs'] }}</div>
                    </div>
                    <div class="icon-circle"><i class="fa-solid fa-circle-question"></i></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card bg-grad-4 p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small opacity-75">Total Orders</div>
                        <div class="fs-3 fw-bold">{{ $cards['orders'] }}</div>
                    </div>
                    <div class="icon-circle"><i class="fa-solid fa-cart-shopping"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-white fw-semibold">Recent Orders</div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Certificate</th>
                        <th>Exam</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->customer?->name }}</td>
                            <td>{{ $order->certificate?->name }}</td>
                            <td>{{ $order->exam?->title }}</td>
                            <td>${{ number_format((float) $order->amount, 2) }}</td>
                            <td><x-order-status-badge :status="$order->status" /></td>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
