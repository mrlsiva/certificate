@csrf
@isset($training)
    @method('PUT')
@endisset

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Course Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $training->title ?? '') }}" placeholder="e.g. AWS Solutions Architect Associate Training" required>
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Category</label>
                        <input type="text" name="category" list="training-categories" class="form-control @error('category') is-invalid @enderror" value="{{ old('category', $training->category ?? '') }}" placeholder="e.g. Cloud, Networking, Security">
                        <datalist id="training-categories">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">
                            @endforeach
                        </datalist>
                        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text">Visitors can filter courses by category.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Level</label>
                        <input type="text" name="level" class="form-control @error('level') is-invalid @enderror" value="{{ old('level', $training->level ?? '') }}" placeholder="e.g. Beginner, Intermediate">
                        @error('level') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Short Description</label>
                    <textarea name="short_description" rows="3" class="form-control @error('short_description') is-invalid @enderror" placeholder="One or two lines shown on the course card.">{{ old('short_description', $training->short_description ?? '') }}</textarea>
                    @error('short_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Key Highlights</label>
                    <textarea name="highlights" rows="4" class="form-control @error('highlights') is-invalid @enderror" placeholder="Live instructor-led sessions&#10;Hands-on labs&#10;Exam voucher guidance">{{ old('highlights', $training->highlights ?? '') }}</textarea>
                    @error('highlights') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="form-text">One highlight per line. Shown as a checklist.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Course Overview</label>
                    <textarea name="description" class="form-control main-editor @error('description') is-invalid @enderror">{{ old('description', $training->description ?? '') }}</textarea>
                    @error('description') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <div class="mb-0">
                    <label class="form-label">Syllabus / Curriculum</label>
                    <textarea name="syllabus" class="form-control main-editor @error('syllabus') is-invalid @enderror">{{ old('syllabus', $training->syllabus ?? '') }}</textarea>
                    @error('syllabus') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-white fw-semibold">SEO</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">SEO Title</label>
                    <input type="text" name="seo_title" class="form-control" value="{{ old('seo_title', $training->seo_title ?? '') }}">
                </div>
                <div class="mb-0">
                    <label class="form-label">SEO Description</label>
                    <textarea name="seo_description" rows="3" class="form-control">{{ old('seo_description', $training->seo_description ?? '') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Course Image</div>
            <div class="card-body">
                @php $hasImage = isset($training) && $training->image; @endphp
                <img src="{{ $hasImage ? asset('storage/'.$training->image) : '' }}" class="img-fluid rounded mb-2 {{ $hasImage ? '' : 'd-none' }}" id="training-image-preview" alt="">
                @if ($hasImage)
                    <div class="form-check mb-2">
                        <input type="checkbox" name="remove_image" value="1" class="form-check-input" id="remove_image">
                        <label class="form-check-label small" for="remove_image">Remove current image</label>
                    </div>
                @endif
                <input type="file" name="image" accept="image/png,image/jpeg,image/webp" class="form-control @error('image') is-invalid @enderror" onchange="previewTrainingImage(event)">
                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text">Recommended <strong>1200 &times; 675 px</strong> (16:9). JPG, PNG or WEBP, max 4 MB.</div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-white fw-semibold">Schedule &amp; Fees</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Training Mode <span class="text-danger">*</span></label>
                    <select name="mode" class="form-select @error('mode') is-invalid @enderror" required>
                        @foreach (\App\Models\Training::MODES as $value => $label)
                            <option value="{{ $value }}" {{ old('mode', $training->mode ?? 'online') === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('mode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Duration</label>
                    <input type="text" name="duration" class="form-control @error('duration') is-invalid @enderror" value="{{ old('duration', $training->duration ?? '') }}" placeholder="e.g. 40 hours / 6 weeks">
                    @error('duration') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Next Batch Starts</label>
                    <input type="date" name="next_batch_date" class="form-control @error('next_batch_date') is-invalid @enderror" value="{{ old('next_batch_date', isset($training) ? $training->next_batch_date?->format('Y-m-d') : '') }}">
                    @error('next_batch_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label">Regular Fee (₹)</label>
                        <input type="number" step="0.01" min="0" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $training->price ?? '') }}">
                        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-6">
                        <label class="form-label">Offer Fee (₹)</label>
                        <input type="number" step="0.01" min="0" name="offer_price" class="form-control @error('offer_price') is-invalid @enderror" value="{{ old('offer_price', $training->offer_price ?? '') }}">
                        @error('offer_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="form-text">Leave both empty to show "Contact for fees".</div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-white fw-semibold">Publish Settings</div>
            <div class="card-body">
                <div class="mb-2 form-check form-switch">
                    <input type="checkbox" name="status" value="1" class="form-check-input" id="status" {{ old('status', $training->status ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">Active</label>
                </div>
                <div class="mb-3 form-check form-switch">
                    <input type="checkbox" name="is_featured" value="1" class="form-check-input" id="is_featured" {{ old('is_featured', $training->is_featured ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_featured">Featured (show first)</label>
                </div>
                <div class="mb-0">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" min="0" class="form-control" value="{{ old('sort_order', $training->sort_order ?? 0) }}">
                    <div class="form-text">1 shows first. 0 goes to the end.</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary px-4">
        <i class="fa-solid fa-floppy-disk me-1"></i> Save Training
    </button>
    <a href="{{ route('admin.trainings.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
</div>

@push('scripts')
<script>
    $(function () {
        initCKEditor('.main-editor');
    });

    function previewTrainingImage(event) {
        var preview = document.getElementById('training-image-preview');
        var file = event.target.files[0];
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        }
    }
</script>
@endpush
