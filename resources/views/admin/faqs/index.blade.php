<x-admin-layout title="FAQs">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">All FAQs</h5>
        <a href="{{ route('admin.faqs.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus me-1"></i> Add FAQ
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="faqs-table" class="table table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Question</th>
                            <th>Certificate</th>
                            <th>Exam</th>
                            <th>Sort Order</th>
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
            $('#faqs-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.faqs.index') }}',
                columns: [
                    { data: 'question', name: 'question' },
                    { data: 'certificate', name: 'certificate.name' },
                    { data: 'exam', name: 'exam.title' },
                    { data: 'sort_order', name: 'sort_order' },
                    { data: 'status', name: 'status', render: function (d) {
                        return d ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                    } },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ],
            });
        });
    </script>
    @endpush
</x-admin-layout>
