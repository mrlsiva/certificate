@php
    $counts = collect($rows)->countBy('action');
    $badges = ['create' => ['success', 'New'], 'update' => ['info', 'Update'], 'error' => ['danger', 'Error']];
@endphp
<x-admin-layout title="Import IT Trainings">
    <form action="{{ route('admin.trainings.import.store') }}" method="POST" id="import-form">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="card mb-3">
            <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <div class="fw-semibold">Step 2 &middot; Review <span class="text-muted fw-normal">{{ $fileName }}</span></div>
                    <small class="text-muted">
                        Tick rows and click <strong>Remove selected</strong> to drop them, then <strong>Proceed</strong>. Rows with errors are skipped.
                    </small>
                </div>
                <div class="d-flex flex-wrap gap-2 small">
                    <span class="badge bg-success-subtle text-success-emphasis border">New: <span data-count="create">{{ $counts['create'] ?? 0 }}</span></span>
                    <span class="badge bg-info-subtle text-info-emphasis border">Update: <span data-count="update">{{ $counts['update'] ?? 0 }}</span></span>
                    <span class="badge bg-danger-subtle text-danger-emphasis border">Error: <span data-count="error">{{ $counts['error'] ?? 0 }}</span></span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white d-flex flex-wrap gap-2 align-items-center">
                <button type="button" class="btn btn-sm btn-outline-danger" id="remove-selected" disabled>
                    <i class="fa-solid fa-trash me-1"></i> Remove selected (<span id="selected-count">0</span>)
                </button>
                @if ($counts['error'] ?? 0)
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="select-errors">
                        <i class="fa-solid fa-triangle-exclamation me-1"></i> Select rows with errors
                    </button>
                @endif
                <span class="ms-auto small text-muted"><span id="remaining-count">{{ count($rows) }}</span> rows in preview</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small" id="preview-table">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 36px;"><input type="checkbox" class="form-check-input" id="check-all" aria-label="Select all rows"></th>
                            <th>Line</th>
                            <th>Result</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Level</th>
                            <th>Mode</th>
                            <th>Duration</th>
                            <th>Fee</th>
                            <th>Next Batch</th>
                            <th>Featured</th>
                            <th>Active</th>
                            <th style="width: 40px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $index => $row)
                            @php
                                $d = $row['data'];
                                [$color, $label] = $badges[$row['action']];
                                $show = fn ($v) => is_bool($v) ? ($v ? 'Yes' : 'No') : ($v === null || $v === '' ? '—' : $v);
                            @endphp
                            <tr data-action="{{ $row['action'] }}" class="{{ $row['action'] === 'error' ? 'table-danger' : '' }}">
                                <td>
                                    <input type="checkbox" class="form-check-input row-check" aria-label="Select line {{ $row['line'] }}">
                                    <input type="hidden" name="rows[]" value="{{ $index }}">
                                </td>
                                <td class="text-muted">{{ $row['line'] }}</td>
                                <td>
                                    <span class="badge bg-{{ $color }}">{{ $label }}</span>
                                    @foreach ($row['errors'] as $error)
                                        <div class="text-danger mt-1" style="max-width: 260px;">{{ $error }}</div>
                                    @endforeach
                                </td>
                                <td class="fw-semibold" style="min-width: 220px;">
                                    {{ $show($d['title']) }}
                                    @if ($d['short_description'])
                                        <div class="text-muted fw-normal">{{ Str::limit($d['short_description'], 80) }}</div>
                                    @endif
                                </td>
                                <td>{{ $show($d['category']) }}</td>
                                <td>{{ $show($d['level']) }}</td>
                                <td>{{ \App\Models\Training::MODES[$d['mode']] ?? $show($d['mode']) }}</td>
                                <td>{{ $show($d['duration']) }}</td>
                                <td class="text-nowrap">
                                    @if (is_numeric($d['offer_price']))
                                        @inr($d['offer_price'])
                                        @if (is_numeric($d['price']))<del class="text-muted ms-1">@inr($d['price'])</del>@endif
                                    @elseif (is_numeric($d['price']))
                                        @inr($d['price'])
                                    @else
                                        {{ $show($d['price'] ?? $d['offer_price']) }}
                                    @endif
                                </td>
                                <td class="text-nowrap">{{ $d['next_batch_date'] && preg_match('/^\d{4}-\d{2}-\d{2}$/', $d['next_batch_date']) ? \Illuminate\Support\Carbon::parse($d['next_batch_date'])->format('d M Y') : $show($d['next_batch_date']) }}</td>
                                <td>{{ $show($d['is_featured']) }}</td>
                                <td>{{ $show($d['status']) }}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-link text-danger p-0 js-remove-row" title="Remove this row" aria-label="Remove line {{ $row['line'] }}">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary px-4" id="proceed-btn">
                <i class="fa-solid fa-file-import me-1"></i> Proceed &ndash; import <span id="importable-count">{{ ($counts['create'] ?? 0) + ($counts['update'] ?? 0) }}</span> courses
            </button>
            <a href="{{ route('admin.trainings.import') }}" class="btn btn-outline-secondary px-4">Upload a different file</a>
        </div>
    </form>

    @push('scripts')
    <script>
        $(function () {
            var $table = $('#preview-table');

            function refresh() {
                var $rows = $table.find('tbody tr');
                var selected = $rows.find('.row-check:checked').length;
                $('#selected-count').text(selected);
                $('#remove-selected').prop('disabled', selected === 0);
                $('#remaining-count').text($rows.length);
                $('#check-all').prop('checked', $rows.length > 0 && selected === $rows.length);

                ['create', 'update', 'error'].forEach(function (action) {
                    $('[data-count="' + action + '"]').text($rows.filter('[data-action="' + action + '"]').length);
                });
                var importable = $rows.filter('[data-action="create"], [data-action="update"]').length;
                $('#importable-count').text(importable);
                $('#proceed-btn').prop('disabled', importable === 0);

                if ($rows.length === 0) {
                    $table.find('tbody').html('<tr class="empty"><td colspan="13" class="text-center text-muted py-4">All rows removed. Upload a file again to start over.</td></tr>');
                }
            }

            function removeRows($rows) {
                $rows.fadeOut(150, function () { $(this).remove(); refresh(); });
            }

            $('#check-all').on('change', function () {
                $table.find('.row-check').prop('checked', this.checked);
                refresh();
            });
            $table.on('change', '.row-check', refresh);

            $table.on('click', '.js-remove-row', function () {
                removeRows($(this).closest('tr'));
            });

            $('#remove-selected').on('click', function () {
                var $rows = $table.find('.row-check:checked').closest('tr');
                Swal.fire({
                    title: 'Remove ' + $rows.length + ' row' + ($rows.length > 1 ? 's' : '') + '?',
                    text: 'They will not be imported. Your file is not changed.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Remove',
                    confirmButtonColor: '#dc3545',
                }).then(function (result) {
                    if (result.isConfirmed) removeRows($rows);
                });
            });

            $('#select-errors').on('click', function () {
                $table.find('tr[data-action="error"] .row-check').prop('checked', true);
                refresh();
            });

            $('#import-form').on('submit', function (e) {
                var form = this;
                var errors = $table.find('tr[data-action="error"]').length;
                e.preventDefault();
                Swal.fire({
                    title: 'Import ' + $('#importable-count').text() + ' courses?',
                    text: errors ? errors + ' row(s) with errors will be skipped.' : 'Courses with the same title will be updated.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, import',
                }).then(function (result) {
                    if (result.isConfirmed) {
                        $('#proceed-btn').prop('disabled', true);
                        form.submit();
                    }
                });
            });

            refresh();
        });
    </script>
    @endpush
</x-admin-layout>
