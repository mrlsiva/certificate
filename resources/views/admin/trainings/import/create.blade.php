<x-admin-layout title="Import IT Trainings">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header bg-white fw-semibold">Step 1 &middot; Upload your CSV file</div>
                <div class="card-body">
                    <form action="{{ route('admin.trainings.import.preview') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <input type="file" name="file" accept=".csv,text/csv" class="form-control @error('file') is-invalid @enderror" required>
                            @error('file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">CSV only, max 2 MB, up to {{ \App\Services\TrainingCsvImporter::MAX_ROWS }} courses. Nothing is saved until you confirm on the next screen.</div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fa-solid fa-eye me-1"></i> Preview
                            </button>
                            <a href="{{ route('admin.trainings.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card">
                <div class="card-header bg-white fw-semibold">How to prepare the file</div>
                <div class="card-body small">
                    <a href="{{ route('admin.trainings.import.template') }}" class="btn btn-outline-primary btn-sm mb-3">
                        <i class="fa-solid fa-download me-1"></i> Download template
                    </a>
                    <ol class="ps-3 mb-3">
                        <li class="mb-1">Open the template in Excel and replace the sample rows with your courses.</li>
                        <li class="mb-1">Save with <strong>File &rarr; Save As &rarr; CSV UTF-8 (Comma delimited)</strong>.</li>
                        <li class="mb-1">Upload it here, review the preview, untick or remove rows you don't want, then import.</li>
                    </ol>
                    <ul class="ps-3 mb-0 text-muted">
                        <li><strong>title</strong> is required. A course with the same title is <strong>updated</strong>, not duplicated.</li>
                        <li><strong>mode</strong>: Online, Classroom or Hybrid (default Online).</li>
                        <li><strong>next_batch_date</strong>: DD-MM-YYYY or YYYY-MM-DD.</li>
                        <li><strong>highlights</strong> / <strong>syllabus</strong>: one item per line in the cell, or separate highlights with <code>|</code>.</li>
                        <li><strong>is_featured</strong> / <strong>status</strong>: Yes or No.</li>
                        <li>Images can't go in a CSV &ndash; add them from each course's edit screen.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
