<x-admin-layout title="Certificates">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">All Certificates</h5>
        <a href="{{ route('admin.certificates.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus me-1"></i> Add Certificate
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="certificates-table" class="table table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Logo</th>
                            <th>Name</th>
                            <th>Exams</th>
                            <th>Sort Order</th>
                            <th>Status</th>
                            <th>Created At</th>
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
            $('#certificates-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.certificates.index') }}',
                columns: [
                    { data: 'logo', name: 'logo', orderable: false, searchable: false, render: function (data) {
                        return data ? '<img src="' + data + '" class="section-thumb">' : '<span class="text-muted">—</span>';
                    } },
                    { data: 'name', name: 'name' },
                    { data: 'exams_count', name: 'exams_count', orderable: false, searchable: false },
                    { data: 'sort_order', name: 'sort_order' },
                    { data: 'status', name: 'status', orderable: false, searchable: false, render: function (data, type, row) {
                        return '<div class="form-check form-switch"><input class="form-check-input js-toggle-status" type="checkbox" data-url="/admin/certificates/' + row.id + '/toggle-status" ' + (data ? 'checked' : '') + '></div>';
                    } },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ],
            });
        });
    </script>
    @endpush
</x-admin-layout>
