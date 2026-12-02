@csrf
@isset($certificate)
    @method('PUT')
@endisset

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Certificate Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $certificate->name ?? '') }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Offer Text</label>
                    <input type="text" name="offer_text" class="form-control @error('offer_text') is-invalid @enderror" value="{{ old('offer_text', $certificate->offer_text ?? '') }}" placeholder="e.g. Flat 20% Off">
                    @error('offer_text') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Short Description</label>
                    <textarea name="short_description" rows="4" class="form-control @error('short_description') is-invalid @enderror">{{ old('short_description', $certificate->short_description ?? '') }}</textarea>
                    @error('short_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-white fw-semibold">SEO</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">SEO Title</label>
                    <input type="text" name="seo_title" class="form-control" value="{{ old('seo_title', $certificate->seo_title ?? '') }}">
                </div>
                <div class="mb-0">
                    <label class="form-label">SEO Description</label>
                    <textarea name="seo_description" rows="3" class="form-control">{{ old('seo_description', $certificate->seo_description ?? '') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Logo</div>
            <div class="card-body">
                @isset($certificate)
                    @if ($certificate->logo)
                        <img src="{{ asset('storage/'.$certificate->logo) }}" class="img-fluid rounded mb-2" id="logo-preview">
                        <div class="form-check mb-2">
                            <input type="checkbox" name="remove_logo" value="1" class="form-check-input" id="remove_logo">
                            <label class="form-check-label small" for="remove_logo">Remove current logo</label>
                        </div>
                    @else
                        <img src="" class="img-fluid rounded mb-2 d-none" id="logo-preview">
                    @endif
                @else
                    <img src="" class="img-fluid rounded mb-2 d-none" id="logo-preview">
                @endif
                <input type="file" name="logo" accept="image/*" class="form-control @error('logo') is-invalid @enderror" onchange="previewLogo(event)">
                @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-white fw-semibold">Publish Settings</div>
            <div class="card-body">
                <div class="mb-3 form-check form-switch">
                    <input type="checkbox" name="status" value="1" class="form-check-input" id="status" {{ old('status', $certificate->status ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">Active</label>
                </div>
                <div class="mb-0">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" min="0" class="form-control" value="{{ old('sort_order', $certificate->sort_order ?? 0) }}">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary px-4">
        <i class="fa-solid fa-floppy-disk me-1"></i> Save Certificate
    </button>
    <a href="{{ route('admin.certificates.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
</div>

<script>
    function previewLogo(event) {
        var preview = document.getElementById('logo-preview');
        var file = event.target.files[0];
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        }
    }
</script>
