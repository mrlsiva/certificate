@php
    $sectionsData = old('sections');
    if (is_null($sectionsData)) {
        $sectionsData = isset($exam)
            ? $exam->sections->map(fn ($s) => ['id' => $s->id, 'title' => $s->title, 'description' => $s->description])->toArray()
            : [];
    }

    $questionsData = old('questions');
    if (is_null($questionsData)) {
        $questionsData = isset($exam)
            ? $exam->questions->map(fn ($q) => ['id' => $q->id, 'question' => $q->question, 'answer' => $q->answer])->toArray()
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
                <span class="fw-semibold">Questions &amp; Answers</span>
                <button type="button" id="add-question" class="btn btn-sm btn-outline-primary">
                    <i class="fa-solid fa-plus me-1"></i> Add More Q&amp;A
                </button>
            </div>
            <div class="card-body">
                <div id="questions-container">
                    @foreach ($questionsData as $i => $question)
                        <div class="question-block border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <h6 class="mb-0">Q&amp;A {{ $loop->iteration }}</h6>
                                <button type="button" class="btn btn-sm btn-outline-danger remove-question"><i class="fa-solid fa-trash"></i></button>
                            </div>
                            <input type="hidden" name="questions[{{ $i }}][id]" value="{{ $question['id'] ?? '' }}">
                            <div class="mb-2">
                                <label class="form-label">Question</label>
                                <textarea name="questions[{{ $i }}][question]" class="form-control" rows="2" required>{{ $question['question'] ?? '' }}</textarea>
                            </div>
                            <div class="mb-0">
                                <label class="form-label">Answer</label>
                                <textarea name="questions[{{ $i }}][answer]" id="question-editor-{{ $i }}" class="form-control question-editor" rows="4">{{ $question['answer'] ?? '' }}</textarea>
                            </div>
                        </div>
                    @endforeach
                </div>
                <p class="text-muted small mb-0" id="no-questions-hint" style="{{ count($questionsData) ? 'display:none' : '' }}">
                    No questions yet. Click "Add More Q&amp;A" to create one.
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

<div class="mt-4">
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
    <div class="question-block border rounded p-3 mb-3">
        <div class="d-flex justify-content-between mb-2">
            <h6 class="mb-0">New Q&amp;A</h6>
            <button type="button" class="btn btn-sm btn-outline-danger remove-question"><i class="fa-solid fa-trash"></i></button>
        </div>
        <input type="hidden" name="questions[__INDEX__][id]" value="">
        <div class="mb-2">
            <label class="form-label">Question</label>
            <textarea name="questions[__INDEX__][question]" class="form-control" rows="2" required></textarea>
        </div>
        <div class="mb-0">
            <label class="form-label">Answer</label>
            <textarea name="questions[__INDEX__][answer]" id="question-editor-__INDEX__" class="form-control question-editor" rows="4"></textarea>
        </div>
    </div>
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
        var questionIndex = {{ count($questionsData) }};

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
            var textarea = clone.querySelector('.question-editor');
            textarea.id = 'question-editor-' + idx;
            document.getElementById('questions-container').appendChild(clone);
            bindQuestionEditor(document.getElementById('question-editor-' + idx));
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
