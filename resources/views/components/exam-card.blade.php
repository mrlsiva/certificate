@props(['exam'])
<div class="card exam-card p-3">
    <div class="d-flex justify-content-between align-items-start mb-2">
        <span class="badge bg-light text-dark border">{{ $exam->certificate?->name }}</span>
        @if ($exam->offer_label)
            <span class="offer-badge">{{ $exam->offer_label }}</span>
        @endif
    </div>
    <a href="{{ route('exams.show', $exam) }}" class="text-decoration-none text-dark">
        <h6 class="mb-2">{{ $exam->title }}</h6>
        <p class="text-muted small mb-3" style="min-height: 2.5em;">
            {{ Str::limit($exam->short_description, 80) }}
        </p>
    </a>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            @if ((float) $exam->discounted_price < (float) $exam->actual_price)
                <span class="price-actual me-1">${{ number_format((float) $exam->actual_price, 2) }}</span>
            @endif
            <span class="price-discounted">${{ number_format((float) $exam->discounted_price, 2) }}</span>
        </div>
        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#examViewModal"
            data-details-url="{{ route('exams.show', $exam) }}"
            data-dumps-url="{{ route('exams.dumps', $exam) }}"
            data-guide-url="{{ route('guide') }}">
            View
        </button>
    </div>
</div>
