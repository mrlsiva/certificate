<x-admin-layout title="IT Trainings">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="mb-0">IT Training Courses</h5>
            <small class="text-muted">Active courses are listed on the public <a href="{{ route('trainings.index') }}" target="_blank">IT Training</a> page. Featured courses show first.</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.trainings.import') }}" class="btn btn-outline-primary">
                <i class="fa-solid fa-file-import me-1"></i> Bulk Import
            </a>
            <a href="{{ route('admin.trainings.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus me-1"></i> Add Training
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="trainings-table" class="table table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Mode</th>
                            <th>Duration</th>
                            <th>Price</th>
                            <th>Next Batch</th>
                            <th>Sort</th>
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
            var esc = $.fn.dataTable.render.text().display;
            var dash = '<span class="text-muted">—</span>';
            $('#trainings-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.trainings.index') }}',
                order: [[7, 'asc']],
                columns: [
                    { data: 'image_url', name: 'image', orderable: false, searchable: false, render: function (data) {
                        return data
                            ? '<img src="' + esc(data) + '" style="width: 90px; height: 56px; object-fit: cover;" class="rounded border">'
                            : '<span class="d-inline-flex align-items-center justify-content-center rounded border bg-light text-secondary" style="width: 90px; height: 56px;"><i class="fa-solid fa-chalkboard-user"></i></span>';
                    } },
                    { data: 'title', name: 'title', render: function (data, type, row) {
                        return esc(data) + (row.is_featured ? ' <span class="badge bg-warning text-dark ms-1">Featured</span>' : '');
                    } },
                    { data: 'category', name: 'category', render: function (data) { return data ? esc(data) : dash; } },
                    { data: 'mode_label', name: 'mode', render: function (data) { return esc(data); } },
                    { data: 'duration', name: 'duration', render: function (data) { return data ? esc(data) : dash; } },
                    { data: 'price_label', name: 'offer_price', searchable: false, render: function (data) { return data ? esc(data) : dash; } },
                    { data: 'next_batch_date', name: 'next_batch_date', searchable: false, render: function (data) { return data ? esc(data) : dash; } },
                    { data: 'sort_order', name: 'sort_order', searchable: false },
                    { data: 'status', name: 'status', orderable: false, searchable: false, render: function (data, type, row) {
                        return '<div class="form-check form-switch"><input class="form-check-input js-toggle-status" type="checkbox" data-url="{{ url('admin/trainings') }}/' + encodeURIComponent(row.slug) + '/toggle-status" ' + (data ? 'checked' : '') + '></div>';
                    } },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ],
            });
        });
    </script>
    @endpush
</x-admin-layout>
