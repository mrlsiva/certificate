@csrf
@isset($banner)
    @method('PUT')
@endisset

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Banner Image <span class="text-danger">*</span></div>
            <div class="card-body">
                <img src="{{ isset($banner) ? asset('storage/'.$banner->image) : '' }}" class="img-fluid rounded mb-3 {{ isset($banner) ? '' : 'd-none' }}" id="banner-preview" alt="">
                <input type="file" name="image" accept="image/png,image/jpeg,image/webp,image/gif" class="form-control @error('image') is-invalid @enderror" onchange="previewBanner(event)" {{ isset($banner) ? '' : 'required' }}>
                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text">
                    Recommended size <strong>1200 &times; 800 px</strong> (3:2). JPG, PNG, WEBP or GIF, max 4 MB.
                    @isset($banner) Leave empty to keep the current image. @endisset
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $banner->title ?? '') }}" placeholder="e.g. AWS vouchers - 50% off">
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="form-text">Used as the image's alt text (not shown on the banner).</div>
                </div>
                <div class="mb-0">
                    <label class="form-label">Link</label>
                    <input type="text" name="link" class="form-control @error('link') is-invalid @enderror" value="{{ old('link', $banner->link ?? '') }}" placeholder="e.g. /certificates/aws or https://...">
                    @error('link') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="form-text">Optional. Where visitors go when they click the banner.</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Publish Settings</div>
            <div class="card-body">
                <div class="mb-3 form-check form-switch">
                    <input type="checkbox" name="status" value="1" class="form-check-input" id="status" {{ old('status', $banner->status ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">Active</label>
                </div>
                <div class="mb-0">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" min="0" class="form-control" value="{{ old('sort_order', $banner->sort_order ?? 0) }}">
                    <div class="form-text">1 shows first. 0 goes to the end.</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary px-4">
        <i class="fa-solid fa-floppy-disk me-1"></i> Save Banner
    </button>
    <a href="{{ route('admin.banners.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
</div>

<script>
    function previewBanner(event) {
        var preview = document.getElementById('banner-preview');
        var file = event.target.files[0];
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        }
    }
</script>
