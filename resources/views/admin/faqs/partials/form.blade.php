@csrf
@isset($faq)
    @method('PUT')
@endisset

<div class="card">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Certificate <span class="text-danger">*</span></label>
                <select name="certificate_id" id="certificate_id" class="form-select @error('certificate_id') is-invalid @enderror" required>
                    <option value="">Select Certificate</option>
                    @foreach ($certificates as $certificate)
                        <option value="{{ $certificate->id }}" data-exams="{{ $certificate->exams->pluck('title', 'id')->toJson() }}" {{ (int) old('certificate_id', $faq->certificate_id ?? 0) === $certificate->id ? 'selected' : '' }}>
                            {{ $certificate->name }}
                        </option>
                    @endforeach
                </select>
                @error('certificate_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Exam (optional)</label>
                <select name="exam_id" id="exam_id" class="form-select">
                    <option value="">General (Certificate-wide)</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Question <span class="text-danger">*</span></label>
                <input type="text" name="question" class="form-control @error('question') is-invalid @enderror" value="{{ old('question', $faq->question ?? '') }}" required>
                @error('question') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label class="form-label">Answer <span class="text-danger">*</span></label>
                <textarea name="answer" rows="6" class="form-control main-editor @error('answer') is-invalid @enderror">{{ old('answer', $faq->answer ?? '') }}</textarea>
                @error('answer') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" min="0" class="form-control" value="{{ old('sort_order', $faq->sort_order ?? 0) }}">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <div class="form-check form-switch">
                    <input type="checkbox" name="status" value="1" class="form-check-input" id="status" {{ old('status', $faq->status ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">Active</label>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary px-4">
        <i class="fa-solid fa-floppy-disk me-1"></i> Save FAQ
    </button>
    <a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
</div>

@push('scripts')
<script>
    $(function () {
        initCKEditor('.main-editor');

        var selectedExamId = '{{ old('exam_id', $faq->exam_id ?? '') }}';

        function populateExams() {
            var selected = $('#certificate_id option:selected');
            var exams = selected.data('exams') || {};
            var examSelect = $('#exam_id');
            examSelect.empty().append('<option value="">General (Certificate-wide)</option>');
            $.each(exams, function (id, title) {
                var isSelected = String(id) === String(selectedExamId) ? 'selected' : '';
                examSelect.append('<option value="' + id + '" ' + isSelected + '>' + title + '</option>');
            });
        }

        $('#certificate_id').on('change', function () {
            selectedExamId = '';
            populateExams();
        });

        populateExams();
    });
</script>
@endpush
