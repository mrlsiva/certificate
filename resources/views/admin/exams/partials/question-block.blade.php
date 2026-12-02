{{-- Expects $i (index or "__INDEX__"), $question (array), $heading --}}
@php
    $letters = \App\Models\ExamQuestion::LETTERS;
    $options = array_values((array) ($question['options'] ?? []));
    // New questions start with 4 empty options; admins can add or remove rows.
    if (! $options && $i === '__INDEX__') {
        $options = ['', '', '', ''];
    }
    $correct = (array) ($question['correct_options'] ?? []);
    $multiple = filter_var($question['is_multiple'] ?? false, FILTER_VALIDATE_BOOLEAN);
    $markerType = $multiple ? 'checkbox' : 'radio';
@endphp
<div class="question-block border rounded p-3 mb-3">
    <div class="d-flex justify-content-between mb-2">
        <h6 class="mb-0 question-heading">{{ $heading }}</h6>
        <button type="button" class="btn btn-sm btn-outline-danger remove-question"><i class="fa-solid fa-trash"></i></button>
    </div>
    <input type="hidden" name="questions[{{ $i }}][id]" value="{{ $question['id'] ?? '' }}">

    <div class="row g-2 mb-3">
        <div class="col-md-9">
            <label class="form-label">Question <span class="text-danger">*</span></label>
            <textarea name="questions[{{ $i }}][question]" class="form-control" rows="3" required>{{ $question['question'] ?? '' }}</textarea>
        </div>
        <div class="col-md-3">
            <label class="form-label">Topic <small class="text-muted">(optional)</small></label>
            <input type="text" name="questions[{{ $i }}][topic]" class="form-control" value="{{ $question['topic'] ?? '' }}" placeholder="e.g. Exam A">
        </div>
    </div>

    <div class="options-editor" data-index="{{ $i }}">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <label class="form-label mb-0">
                Options
                <small class="text-muted options-hint">{{ $multiple ? '(tick every correct answer)' : '(select the one correct answer)' }}</small>
            </label>
            <div class="form-check form-switch mb-0">
                <input type="hidden" name="questions[{{ $i }}][is_multiple]" value="0">
                <input class="form-check-input multiple-toggle" type="checkbox" role="switch" value="1"
                    name="questions[{{ $i }}][is_multiple]" id="multi-{{ $i }}" {{ $multiple ? 'checked' : '' }}>
                <label class="form-check-label small" for="multi-{{ $i }}">Multiple answers</label>
            </div>
        </div>

        <div class="option-rows">
            @foreach ($options as $j => $text)
                @php $letter = $letters[$j] ?? '?'; @endphp
                <div class="input-group mb-2 option-row">
                    <label class="input-group-text gap-2" title="Mark as a correct answer">
                        <input type="{{ $markerType }}" class="form-check-input mt-0 correct-marker"
                            name="questions[{{ $i }}][correct_options][]" value="{{ $letter }}"
                            {{ in_array($letter, $correct, true) ? 'checked' : '' }}>
                        <strong class="option-letter">{{ $letter }}</strong>
                    </label>
                    <input type="text" name="questions[{{ $i }}][options][]" class="form-control @error("questions.$i.options.$j") is-invalid @enderror"
                        value="{{ $text }}" placeholder="Option {{ $letter }}">
                    <button type="button" class="btn btn-outline-secondary remove-option" title="Remove option"><i class="fa-solid fa-xmark"></i></button>
                    @error("questions.$i.options.$j") <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            @endforeach
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-outline-primary add-option">
                <i class="fa-solid fa-plus me-1"></i> Add option
            </button>
            <small class="text-muted multi-summary"></small>
        </div>
        @error("questions.$i.options") <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        @error("questions.$i.correct_options") <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        <small class="text-muted d-block mt-1">Leave all options empty for a plain question &amp; answer (no choices). You can also paste "A. … B. …" options into the question text and they will be split out on save.</small>
    </div>

    <div class="mb-0 mt-3">
        <label class="form-label">Explanation <small class="text-muted">(optional — shown to the customer after they answer; leave empty to hide)</small></label>
        <textarea name="questions[{{ $i }}][answer]" id="question-editor-{{ $i }}" class="form-control question-editor" rows="4">{{ $question['answer'] ?? '' }}</textarea>
    </div>
</div>
