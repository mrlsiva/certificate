@props(['exam', 'index' => null])
@php
    $savePercent = $exam->savingsPercent();
    // Colour theme: 20 hues 18° apart. Stepping 7 slots per card (7 and 20 share no factor)
    // visits all 20 before repeating and keeps neighbouring cards ~126° apart on the colour wheel.
    $position = $index ?? $exam->id;
    $hue = (($position * 7 + 12) % 20) * 18;
    // Yellows, limes, greens and cyans are bright, so they get darker shades to keep white text readable.
    $lightness = ($hue >= 36 && $hue <= 190) ? 36 : 50;
    $icons = ['fa-award', 'fa-server', 'fa-chart-column', 'fa-laptop', 'fa-cloud', 'fa-shield-halved', 'fa-database', 'fa-code'];
    $icon = $icons[$position % count($icons)];
    $certificate = $exam->certificate;
@endphp
<div class="deal-card" style="--h: {{ $hue }}; --l: {{ $lightness }}%;">
    @if ($savePercent > 0)
        <span class="deal-ribbon"><span>Save</span>{{ $savePercent }}%</span>
    @endif

    <div class="deal-brand">
        @if ($certificate?->logo)
            <img src="{{ asset('storage/'.$certificate->logo) }}" alt="" loading="lazy">
        @else
            <i class="fa-solid fa-award deal-brand-icon" aria-hidden="true"></i>
        @endif
        <span class="deal-brand-name">{{ $certificate?->name }}</span>
    </div>

    @if ($exam->offer_label)
        <span class="deal-label">{{ $exam->offer_label }}</span>
    @endif

    <a href="{{ route('exams.show', $exam) }}" class="deal-title">{{ $exam->title }}</a>
    <p class="deal-desc">{{ Str::limit((string) $exam->short_description, 120) }}</p>

    <div class="deal-price-row">
        <div class="deal-prices">
            @if ($savePercent > 0)
                <span class="deal-price-old">@inr($exam->actual_price)</span>
            @endif
            <span class="deal-price">@inr($exam->discounted_price)</span>
        </div>
        <span class="deal-art" aria-hidden="true"><i class="fa-solid {{ $icon }}"></i></span>
    </div>

    <button type="button" class="deal-btn" data-bs-toggle="modal" data-bs-target="#examViewModal"
        data-details-url="{{ route('exams.show', $exam) }}"
        data-dumps-url="{{ route('exams.dumps', $exam) }}"
        data-guide-url="{{ route('guide') }}">
        View Deal <i class="fa-solid fa-arrow-right ms-1" aria-hidden="true"></i>
    </button>
</div>
