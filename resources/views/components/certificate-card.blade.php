@props(['certificate'])
<div class="card certificate-card p-3 h-100">
    <a href="{{ route('certificates.show', $certificate) }}" class="text-decoration-none text-dark">
        <div class="d-flex align-items-center gap-3 mb-3">
            <div class="certificate-logo-wrap">
                @if ($certificate->logo)
                    <img src="{{ asset('storage/'.$certificate->logo) }}" alt="{{ $certificate->name }}">
                @else
                    <i class="fa-solid fa-award"></i>
                @endif
            </div>
            <div>
                <h6 class="mb-1">{{ $certificate->name }}</h6>
                @if ($certificate->offer_text)
                    <span class="offer-badge">{{ $certificate->offer_text }}</span>
                @endif
            </div>
        </div>
        <p class="text-muted small mb-2" style="min-height: 2.5em;">
            {{ Str::limit($certificate->short_description, 90) }}
        </p>
        <div class="d-flex justify-content-between align-items-center">
            <span class="small text-muted"><i class="fa-solid fa-file-lines me-1"></i>{{ $certificate->exams_count ?? $certificate->exams()->count() }} Exams</span>
            <span class="text-brand small fw-semibold">View Details <i class="fa-solid fa-arrow-right ms-1"></i></span>
        </div>
    </a>
</div>
