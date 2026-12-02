@php
    $sectionsData = old('sections');
    if (is_null($sectionsData)) {
        $sectionsData = isset($exam)
            ? $exam->sections->map(fn ($s) => ['id' => $s->id, 'title' => $s->title, 'description' => $s->description])->toArray()
            : [];
    }

    // Questions are listed newest first (last question on top), so "Add Question" lands at the top.
    // The controller reverses the posted order back, so the dumps page keeps Question 1 first.
    $questionsData = old('questions');
    if (is_null($questionsData)) {
        $questionsData = isset($exam)
            ? $exam->questions->reverse()->values()->map(fn ($q) => $q->only(['id', 'question', 'topic', 'options', 'correct_options', 'is_multiple', 'answer']))->toArray()
            : [];
    }
@endphp

@csrf
@isset($exam)
    @method('PUT')
@endisset

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Certificate <span class="text-danger">*</span></label>
                        <select name="certificate_id" class="form-select @error('certificate_id') is-invalid @enderror" required>
                            <option value="">Select Certificate</option>
                            @foreach ($certificates as $certificate)
                                <option value="{{ $certificate->id }}" {{ (int) old('certificate_id', $exam->certificate_id ?? 0) === $certificate->id ? 'selected' : '' }}>
                                    {{ $certificate->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('certificate_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Exam Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $exam->title ?? '') }}" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Short Description</label>
                        <textarea name="short_description" rows="2" class="form-control">{{ old('short_description', $exam->short_description ?? '') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="6" class="form-control main-editor">{{ old('description', $exam->description ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-white fw-semibold">Pricing</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Actual Price <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="actual_price" id="actual_price" class="form-control @error('actual_price') is-invalid @enderror" value="{{ old('actual_price', $exam->actual_price ?? '') }}" required>
                        @error('actual_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Discount Type</label>
                        <select name="discount_type" id="discount_type" class="form-select">
                            <option value="none" {{ old('discount_type', $exam->discount_type ?? 'none') === 'none' ? 'selected' : '' }}>None</option>
                            <option value="flat" {{ old('discount_type', $exam->discount_type ?? '') === 'flat' ? 'selected' : '' }}>Flat</option>
                            <option value="percentage" {{ old('discount_type', $exam->discount_type ?? '') === 'percentage' ? 'selected' : '' }}>Percentage</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Discount Value</label>
                        <input type="number" step="0.01" min="0" name="discount_value" id="discount_value" class="form-control @error('discount_value') is-invalid @enderror" value="{{ old('discount_value', $exam->discount_value ?? '') }}">
                        @error('discount_value') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="alert alert-info mt-3 mb-0">
                    Discounted Price (auto-calculated): <strong id="discounted-preview">
                        {{ number_format((float) ($exam->discounted_price ?? $exam->actual_price ?? 0), 2) }}
                    </strong>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-white fw-semibold">Terms &amp; Conditions</div>
            <div class="card-body">
                <textarea name="terms_conditions" rows="6" class="form-control main-editor">{{ old('terms_conditions', $exam->terms_conditions ?? '') }}</textarea>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Additional Sections</span>
                <button type="button" id="add-section" class="btn btn-sm btn-outline-primary">
                    <i class="fa-solid fa-plus me-1"></i> Add More
                </button>
            </div>
            <div class="card-body">
                <div id="sections-container">
                    @foreach ($sectionsData as $i => $section)
                        <div class="section-block border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <h6 class="mb-0">Section {{ $loop->iteration }}</h6>
                                <button type="button" class="btn btn-sm btn-outline-danger remove-section"><i class="fa-solid fa-trash"></i></button>
                            </div>
                            <input type="hidden" name="sections[{{ $i }}][id]" value="{{ $section['id'] ?? '' }}">
                            <div class="mb-2">
                                <label class="form-label">Title</label>
                                <input type="text" name="sections[{{ $i }}][title]" class="form-control" value="{{ $section['title'] ?? '' }}" required>
                            </div>
                            <div class="mb-0">
                                <label class="form-label">Description</label>
                                <textarea name="sections[{{ $i }}][description]" id="section-editor-{{ $i }}" class="form-control section-editor" rows="4">{{ $section['description'] ?? '' }}</textarea>
                            </div>
                        </div>
                    @endforeach
                </div>
                <p class="text-muted small mb-0" id="no-sections-hint" style="{{ count($sectionsData) ? 'display:none' : '' }}">
                    No sections yet. Click "Add More" to create one.
                </p>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Questions &amp; Options</span>
                <button type="button" id="add-question" class="btn btn-sm btn-outline-primary">
                    <i class="fa-solid fa-plus me-1"></i> Add Question
                </button>
            </div>
            <div class="card-body">
                <div id="questions-container">
                    @foreach ($questionsData as $i => $question)
                        @include('admin.exams.partials.question-block', ['i' => $i, 'question' => $question, 'heading' => 'Question '.($loop->count - $loop->index)])
                    @endforeach
                </div>
                <p class="text-muted small mb-0" id="no-questions-hint" style="{{ count($questionsData) ? 'display:none' : '' }}">
                    No questions yet. Click "Add Question" to create one.
                </p>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-white fw-semibold">SEO</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">SEO Title</label>
                    <input type="text" name="seo_title" class="form-control" value="{{ old('seo_title', $exam->seo_title ?? '') }}">
                </div>
                <div class="mb-0">
                    <label class="form-label">SEO Description</label>
                    <textarea name="seo_description" rows="3" class="form-control">{{ old('seo_description', $exam->seo_description ?? '') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Publish Settings</div>
            <div class="card-body">
                <div class="mb-3 form-check form-switch">
                    <input type="checkbox" name="status" value="1" class="form-check-input" id="status" {{ old('status', $exam->status ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">Active</label>
                </div>
                <div class="mb-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" min="0" class="form-control" value="{{ old('sort_order', $exam->sort_order ?? 0) }}">
                </div>
                <div class="mb-0">
                    <label class="form-label">Offer Label</label>
                    <select name="offer_label" class="form-select">
                        <option value="" {{ old('offer_label', $exam->offer_label ?? '') === '' ? 'selected' : '' }}>None</option>
                        @foreach (['Best Seller', 'Most Popular', 'Limited Offer'] as $label)
                            <option value="{{ $label }}" {{ old('offer_label', $exam->offer_label ?? '') === $label ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary px-4">
        <i class="fa-solid fa-floppy-disk me-1"></i> Save Exam
    </button>
    <a href="{{ route('admin.exams.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
</div>

<template id="section-template">
    <div class="section-block border rounded p-3 mb-3">
        <div class="d-flex justify-content-between mb-2">
            <h6 class="mb-0">New Section</h6>
            <button type="button" class="btn btn-sm btn-outline-danger remove-section"><i class="fa-solid fa-trash"></i></button>
        </div>
        <input type="hidden" name="sections[__INDEX__][id]" value="">
        <div class="mb-2">
            <label class="form-label">Title</label>
            <input type="text" name="sections[__INDEX__][title]" class="form-control" required>
        </div>
        <div class="mb-0">
            <label class="form-label">Description</label>
            <textarea name="sections[__INDEX__][description]" id="section-editor-__INDEX__" class="form-control section-editor" rows="4"></textarea>
        </div>
    </div>
</template>

<template id="question-template">
    @include('admin.exams.partials.question-block', ['i' => '__INDEX__', 'question' => [], 'heading' => 'New Question'])
</template>

@push('scripts')
<script>
    $(function () {
        initCKEditor('.main-editor');

        var sectionEditors = {};
        var sectionIndex = {{ count($sectionsData) }};

        function bindSectionEditor(textarea) {
            if (!textarea || textarea.dataset.ckeditorInitialized) return;
            textarea.dataset.ckeditorInitialized = 'true';
            ClassicEditor.create(textarea, { licenseKey: 'GPL' }).then(function (editor) {
                sectionEditors[textarea.id] = editor;
            });
        }

        document.querySelectorAll('.section-editor').forEach(bindSectionEditor);

        document.getElementById('add-section').addEventListener('click', function () {
            document.getElementById('no-sections-hint').style.display = 'none';
            var template = document.getElementById('section-template');
            var clone = template.content.cloneNode(true);
            var idx = sectionIndex++;
            clone.querySelectorAll('[name]').forEach(function (el) {
                el.name = el.name.replace('__INDEX__', idx);
            });
            var textarea = clone.querySelector('.section-editor');
            textarea.id = 'section-editor-' + idx;
            document.getElementById('sections-container').appendChild(clone);
            bindSectionEditor(document.getElementById('section-editor-' + idx));
        });

        document.getElementById('sections-container').addEventListener('click', function (e) {
            var btn = e.target.closest('.remove-section');
            if (!btn) return;
            var block = btn.closest('.section-block');
            var textarea = block.querySelector('.section-editor');
            if (textarea && sectionEditors[textarea.id]) {
                sectionEditors[textarea.id].destroy();
                delete sectionEditors[textarea.id];
            }
            block.remove();
            if (!document.querySelectorAll('#sections-container .section-block').length) {
                document.getElementById('no-sections-hint').style.display = '';
            }
        });

        var questionEditors = {};
        // Next free index (old() input can have gaps after questions were removed).
        var questionIndex = {{ $questionsData ? max(array_map('intval', array_keys($questionsData))) + 1 : 0 }};

        function bindQuestionEditor(textarea) {
            if (!textarea || textarea.dataset.ckeditorInitialized) return;
            textarea.dataset.ckeditorInitialized = 'true';
            ClassicEditor.create(textarea, { licenseKey: 'GPL' }).then(function (editor) {
                questionEditors[textarea.id] = editor;
            });
        }

        document.querySelectorAll('.question-editor').forEach(bindQuestionEditor);

        document.getElementById('add-question').addEventListener('click', function () {
            document.getElementById('no-questions-hint').style.display = 'none';
            var template = document.getElementById('question-template');
            var clone = template.content.cloneNode(true);
            var idx = questionIndex++;
            clone.querySelectorAll('[name]').forEach(function (el) {
                el.name = el.name.replace('__INDEX__', idx);
            });
            clone.querySelectorAll('[id*="__INDEX__"]').forEach(function (el) { el.id = el.id.replace('__INDEX__', idx); });
            clone.querySelectorAll('[for*="__INDEX__"]').forEach(function (el) { el.htmlFor = el.htmlFor.replace('__INDEX__', idx); });
            clone.querySelectorAll('[data-index="__INDEX__"]').forEach(function (el) { el.dataset.index = idx; });
            var textarea = clone.querySelector('.question-editor');
            textarea.id = 'question-editor-' + idx;
            // Newest first: insert at the top so admins don't have to scroll to the bottom.
            var container = document.getElementById('questions-container');
            container.insertBefore(clone, container.firstElementChild);
            var block = container.firstElementChild;
            refreshOptions(block.querySelector('.options-editor'));
            bindQuestionEditor(document.getElementById('question-editor-' + idx));
            renumberQuestions();
            block.classList.add('question-block-new');
            block.scrollIntoView({ behavior: 'smooth', block: 'start' });
            setTimeout(function () { block.classList.remove('question-block-new'); }, 2000);
        });

        // Headings show the number the question will have on the dumps page (top = last).
        function renumberQuestions() {
            var blocks = document.querySelectorAll('#questions-container .question-block');
            blocks.forEach(function (b, j) {
                var h = b.querySelector('.question-heading');
                if (h) h.textContent = 'Question ' + (blocks.length - j);
            });
        }

        // ---- Options editor: add/remove rows, single vs multiple answers ----
        var LETTERS = @json(\App\Models\ExamQuestion::LETTERS);
        var MIN_OPTIONS = {{ \App\Models\ExamQuestion::MIN_OPTIONS }};
        var MAX_OPTIONS = {{ \App\Models\ExamQuestion::MAX_OPTIONS }};
        var NUMBER_WORDS = ['zero', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight'];

        function refreshOptions(editor) {
            if (!editor) return;
            var multiple = editor.querySelector('.multiple-toggle').checked;
            var rows = editor.querySelectorAll('.option-row');

            // Read ticks before switching input types: radios in one group untick each other.
            var ticks = Array.prototype.map.call(rows, function (row) { return row.querySelector('.correct-marker').checked; });
            // Single answer keeps only the first ticked option.
            var firstTick = ticks.indexOf(true);

            rows.forEach(function (row, j) {
                var letter = LETTERS[j];
                var marker = row.querySelector('.correct-marker');
                marker.type = multiple ? 'checkbox' : 'radio';
                marker.value = letter;
                row.querySelector('.option-letter').textContent = letter;
                row.querySelector('input[type="text"]').placeholder = 'Option ' + letter;
                row.querySelector('.remove-option').disabled = rows.length <= MIN_OPTIONS;
            });

            rows.forEach(function (row, j) {
                row.querySelector('.correct-marker').checked = multiple ? ticks[j] : j === firstTick;
            });

            editor.querySelector('.add-option').disabled = rows.length >= MAX_OPTIONS;
            editor.querySelector('.options-hint').textContent = multiple ? '(tick every correct answer)' : '(select the one correct answer)';

            var ticked = editor.querySelectorAll('.correct-marker:checked').length;
            var summary = editor.querySelector('.multi-summary');
            if (!multiple) {
                summary.textContent = 'Customer picks 1 answer (radio buttons).';
            } else if (ticked >= 2) {
                summary.textContent = 'Customer must choose ' + (NUMBER_WORDS[ticked] || ticked) + ' answers (checkboxes).';
            } else {
                summary.textContent = 'Tick at least two correct answers.';
            }
        }

        document.querySelectorAll('.options-editor').forEach(refreshOptions);

        document.getElementById('questions-container').addEventListener('click', function (e) {
            var add = e.target.closest('.add-option');
            var remove = e.target.closest('.remove-option');
            if (!add && !remove) return;
            var editor = e.target.closest('.options-editor');
            var rowsBox = editor.querySelector('.option-rows');

            if (add) {
                var rows = rowsBox.querySelectorAll('.option-row');
                if (rows.length >= MAX_OPTIONS) return;
                var idx = editor.dataset.index;
                var multiple = editor.querySelector('.multiple-toggle').checked;
                var row = document.createElement('div');
                row.className = 'input-group mb-2 option-row';
                row.innerHTML =
                    '<label class="input-group-text gap-2" title="Mark as a correct answer">' +
                        '<input type="' + (multiple ? 'checkbox' : 'radio') + '" class="form-check-input mt-0 correct-marker" name="questions[' + idx + '][correct_options][]" value="">' +
                        '<strong class="option-letter"></strong>' +
                    '</label>' +
                    '<input type="text" name="questions[' + idx + '][options][]" class="form-control">' +
                    '<button type="button" class="btn btn-outline-secondary remove-option" title="Remove option"><i class="fa-solid fa-xmark"></i></button>';
                rowsBox.appendChild(row);
                refreshOptions(editor);
                row.querySelector('input[type="text"]').focus();
            } else {
                if (rowsBox.querySelectorAll('.option-row').length <= MIN_OPTIONS) return;
                remove.closest('.option-row').remove();
                refreshOptions(editor);
            }
        });

        document.getElementById('questions-container').addEventListener('change', function (e) {
            if (e.target.classList.contains('multiple-toggle') || e.target.classList.contains('correct-marker')) {
                refreshOptions(e.target.closest('.options-editor'));
            }
        });

        document.getElementById('questions-container').addEventListener('click', function (e) {
            var btn = e.target.closest('.remove-question');
            if (!btn) return;
            var block = btn.closest('.question-block');
            var textarea = block.querySelector('.question-editor');
            if (textarea && questionEditors[textarea.id]) {
                questionEditors[textarea.id].destroy();
                delete questionEditors[textarea.id];
            }
            block.remove();
            renumberQuestions();
            if (!document.querySelectorAll('#questions-container .question-block').length) {
                document.getElementById('no-questions-hint').style.display = '';
            }
        });

        function updatePreview() {
            var actual = parseFloat($('#actual_price').val()) || 0;
            var type = $('#discount_type').val();
            var value = parseFloat($('#discount_value').val()) || 0;
            var discounted = actual;
            if (type === 'flat') {
                discounted = Math.max(actual - value, 0);
            } else if (type === 'percentage') {
                discounted = Math.max(actual - (actual * value / 100), 0);
            }
            $('#discounted-preview').text(discounted.toFixed(2));
        }

        $('#actual_price, #discount_type, #discount_value').on('input change', updatePreview);
    });
</script>
@endpush
