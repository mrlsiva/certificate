<x-admin-layout title="Exams">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">All Exams</h5>
        <a href="{{ route('admin.exams.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus me-1"></i> Add Exam
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="exams-table" class="table table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Certificate</th>
                            <th>Price</th>
                            <th>Offer Label</th>
                            <th>Status</th>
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
            $('#exams-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.exams.index') }}',
                columns: [
                    { data: 'title', name: 'title' },
                    { data: 'certificate', name: 'certificate.name' },
                    { data: 'price', name: 'actual_price', orderable: false },
                    { data: 'offer_label', name: 'offer_label', render: function (d) { return d || '<span class="text-muted">—</span>'; } },
                    { data: 'status', name: 'status', orderable: false, searchable: false, render: function (data, type, row) {
                        return '<div class="form-check form-switch"><input class="form-check-input js-toggle-status" type="checkbox" data-url="/admin/exams/' + row.id + '/toggle-status" ' + (data ? 'checked' : '') + '></div>';
                    } },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ],
            });
        });
    </script>
    @endpush
</x-admin-layout>
