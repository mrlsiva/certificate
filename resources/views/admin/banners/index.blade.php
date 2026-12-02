<x-admin-layout title="Banners">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="mb-0">Home Page Banners</h5>
            <small class="text-muted">Active banners slide in the home page hero. With no active banners, the "Why buy your voucher here?" card is shown.</small>
        </div>
        <a href="{{ route('admin.banners.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus me-1"></i> Add Banner
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="banners-table" class="table table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Link</th>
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
            var esc = $.fn.dataTable.render.text().display;
            $('#banners-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.banners.index') }}',
                order: [[3, 'asc']],
                columns: [
                    { data: 'image_url', name: 'image', orderable: false, searchable: false, render: function (data) {
                        return '<img src="' + data + '" style="width: 120px; height: 80px; object-fit: cover;" class="rounded border">';
                    } },
                    { data: 'title', name: 'title', render: function (data) { return data ? esc(data) : '<span class="text-muted">—</span>'; } },
                    { data: 'link', name: 'link', render: function (data) { return data ? '<small class="text-break">' + esc(data) + '</small>' : '<span class="text-muted">—</span>'; } },
                    { data: 'sort_order', name: 'sort_order' },
                    { data: 'status', name: 'status', orderable: false, searchable: false, render: function (data, type, row) {
                        return '<div class="form-check form-switch"><input class="form-check-input js-toggle-status" type="checkbox" data-url="/admin/banners/' + row.id + '/toggle-status" ' + (data ? 'checked' : '') + '></div>';
                    } },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ],
            });
        });
    </script>
    @endpush
</x-admin-layout>
