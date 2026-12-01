{{-- Expects $i (index or "__INDEX__"), $question (array), $heading --}}
<div class="question-block border rounded p-3 mb-3">
    <div class="d-flex justify-content-between mb-2">
        <h6 class="mb-0">{{ $heading }}</h6>
        <button type="button" class="btn btn-sm btn-outline-danger remove-question"><i class="fa-solid fa-trash"></i></button>
    </div>
    <input type="hidden" name="questions[{{ $i }}][id]" value="{{ $question['id'] ?? '' }}">

    <div class="row g-2 mb-2">
        <div class="col-md-9">
            <label class="form-label">Question <span class="text-danger">*</span></label>
            <textarea name="questions[{{ $i }}][question]" class="form-control" rows="3" required>{{ $question['question'] ?? '' }}</textarea>
        </div>
        <div class="col-md-3">
            <label class="form-label">Topic <small class="text-muted">(optional)</small></label>
            <input type="text" name="questions[{{ $i }}][topic]" class="form-control" value="{{ $question['topic'] ?? '' }}" placeholder="e.g. Exam A">
        </div>
    </div>

    <label class="form-label mb-1">Options <small class="text-muted">(select the radio next to the correct answer)</small></label>
    @foreach (['A', 'B', 'C', 'D'] as $letter)
        @php $field = 'option_'.strtolower($letter); @endphp
        <div class="input-group mb-2">
            <label class="input-group-text gap-2" title="Mark {{ $letter }} as the correct answer">
                <input type="radio" class="form-check-input mt-0" name="questions[{{ $i }}][correct_option]" value="{{ $letter }}"
                    {{ ($question['correct_option'] ?? '') === $letter ? 'checked' : '' }}>
                <strong>{{ $letter }}</strong>
            </label>
            <input type="text" name="questions[{{ $i }}][{{ $field }}]" class="form-control @error("questions.$i.$field") is-invalid @enderror"
                value="{{ $question[$field] ?? '' }}" placeholder="Option {{ $letter }}">
            @error("questions.$i.$field") <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    @endforeach
    @error("questions.$i.correct_option") <div class="text-danger small mb-2">{{ $message }}</div> @enderror

    <div class="mb-0 mt-3">
        <label class="form-label">Explanation <small class="text-muted">(optional — shown to the customer after they answer; leave empty to hide)</small></label>
        <textarea name="questions[{{ $i }}][answer]" id="question-editor-{{ $i }}" class="form-control question-editor" rows="4">{{ $question['answer'] ?? '' }}</textarea>
    </div>
</div>
