@props(['certificate'])
<a href="{{ route('certificates.show', $certificate) }}" class="cert-tile" aria-label="View {{ $certificate->name }} details">
    @if ($certificate->offer_text)
        <span class="cert-tile-ribbon">{{ $certificate->offer_text }}</span>
    @endif

    <span class="cert-tile-logo">
        @if ($certificate->logo)
            <img src="{{ asset('storage/'.$certificate->logo) }}" alt="" loading="lazy">
        @else
            <i class="fa-solid fa-award cert-tile-icon" aria-hidden="true"></i>
        @endif
        <span class="cert-tile-name">{{ $certificate->name }}</span>
    </span>

    <span class="cert-tile-cta">
        View Details
        <span class="cert-tile-cta-icon"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></span>
    </span>
</a>
