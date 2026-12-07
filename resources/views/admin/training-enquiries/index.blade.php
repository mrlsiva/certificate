<x-admin-layout title="Training Enquiries">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h5 class="mb-0">IT Training Enquiries</h5>
            <small class="text-muted">Requests sent from the IT Training pages. {{ $newCount }} new.</small>
        </div>
        <select id="enquiry-status-filter" class="form-select" style="max-width: 200px;">
            <option value="">All statuses</option>
            @foreach (\App\Models\TrainingEnquiry::STATUSES as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="enquiries-table" class="table table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Received</th>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Course</th>
                            <th>Mode</th>
                            <th>Message</th>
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
            var statuses = @json(\App\Models\TrainingEnquiry::STATUSES);
            var updateUrl = '{{ url('admin/training-enquiries') }}/';

            var table = $('#enquiries-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('admin.training-enquiries.index') }}',
                    data: function (d) { d.status = $('#enquiry-status-filter').val(); },
                },
                order: [[0, 'desc']],
                columns: [
                    { data: 'created_at', name: 'training_enquiries.created_at', searchable: false },
                    { data: 'name', name: 'training_enquiries.name', render: function (data) { return esc(data); } },
                    { data: 'email', name: 'training_enquiries.email', render: function (data, type, row) {
                        return '<div class="small">' + esc(data) + '</div><div class="small text-muted">' + esc(row.phone) + '</div>';
                    } },
                    { data: 'training_title', name: 'training_title', render: function (data) { return data ? esc(data) : '<span class="text-muted">General enquiry</span>'; } },
                    { data: 'mode_label', name: 'training_enquiries.preferred_mode', searchable: false, render: function (data) { return data ? esc(data) : dash; } },
                    { data: 'message', name: 'training_enquiries.message', orderable: false, render: function (data) {
                        return data ? '<div class="small text-break" style="max-width: 280px; white-space: pre-line;">' + esc(data) + '</div>' : dash;
                    } },
                    { data: 'status', name: 'training_enquiries.status', searchable: false, render: function (data, type, row) {
                        var html = '<select class="form-select form-select-sm js-enquiry-status" data-id="' + row.id + '">';
                        $.each(statuses, function (value, label) {
                            html += '<option value="' + value + '"' + (value === data ? ' selected' : '') + '>' + label + '</option>';
                        });
                        return html + '</select>';
                    } },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ],
            });

            $('#enquiry-status-filter').on('change', function () { table.draw(); });

            $(document).on('change', '.js-enquiry-status', function () {
                var select = $(this);
                $.ajax({
                    url: updateUrl + select.data('id') + '/status',
                    method: 'POST',
                    data: { _token: $('meta[name="csrf-token"]').attr('content'), _method: 'PUT', status: select.val() },
                    success: function () {
                        Swal.fire({ icon: 'success', title: 'Status updated', toast: true, position: 'top-end', showConfirmButton: false, timer: 2000 });
                    },
                    error: function () {
                        Swal.fire('Error', 'Unable to update status.', 'error');
                        table.draw(false);
                    },
                });
            });
        });
    </script>
    @endpush
</x-admin-layout>
