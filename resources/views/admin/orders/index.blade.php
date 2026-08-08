<x-admin-layout title="Orders">
    <h5 class="mb-3">All Orders</h5>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="orders-table" class="table table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Certificate</th>
                            <th>Exam</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Placed On</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        $(function () {
            $('#orders-table').DataTable({
                processing: true,
                serverSide: true,
                order: [[6, 'desc']],
                ajax: '{{ route('admin.orders.index') }}',
                columns: [
                    { data: 'order_number', name: 'order_number' },
                    { data: 'customer', name: 'customer.name' },
                    { data: 'certificate', name: 'certificate.name' },
                    { data: 'exam', name: 'exam.title' },
                    { data: 'amount', name: 'amount', render: function (d) { return '$' + d; } },
                    { data: 'status_badge', name: 'status', orderable: false, searchable: false },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ],
            });
        });
    </script>
    @endpush
</x-admin-layout>
