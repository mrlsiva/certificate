@props(['exam'])
@php $savePercent = $exam->savingsPercent(); @endphp
<div class="card exam-card h-100">
    <div class="exam-card-body">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <span class="exam-card-vendor">{{ $exam->certificate?->name }}</span>
            @if ($exam->offer_label)
                <span class="offer-badge">{{ $exam->offer_label }}</span>
            @endif
        </div>
        <a href="{{ route('exams.show', $exam) }}" class="text-decoration-none text-dark">
            <h6 class="exam-card-title">{{ $exam->title }}</h6>
        </a>
        <p class="text-muted small mb-0 exam-card-desc">{{ Str::limit($exam->short_description, 90) }}</p>
    </div>
    <div class="exam-card-footer">
        <div class="d-flex align-items-end justify-content-between gap-2">
            <div>
                @if ($savePercent > 0)
                    <span class="price-actual me-1">@inr($exam->actual_price)</span>
                    <span class="save-pill">Save {{ $savePercent }}%</span>
                @endif
                <div class="price-discounted">@inr($exam->discounted_price)</div>
            </div>
            <button type="button" class="btn btn-sm btn-brand px-3" data-bs-toggle="modal" data-bs-target="#examViewModal"
                data-details-url="{{ route('exams.show', $exam) }}"
                data-dumps-url="{{ route('exams.dumps', $exam) }}"
                data-guide-url="{{ route('guide') }}">
                View <i class="fa-solid fa-chevron-right ms-1 small"></i>
            </button>
        </div>
    </div>
</div>
