@props(['training'])
@php $price = $training->currentPrice(); $save = $training->savingsPercent(); @endphp
<article class="tr-card">
    <a href="{{ route('trainings.show', $training) }}" class="tr-card-media" tabindex="-1" aria-hidden="true">
        @if ($training->image)
            <img src="{{ $training->imageUrl() }}" alt="" loading="lazy">
        @else
            <span class="tr-card-placeholder"><i class="fa-solid fa-laptop-code"></i></span>
        @endif
        @if ($training->is_featured)
            <span class="tr-card-flag"><i class="fa-solid fa-star me-1"></i>Featured</span>
        @endif
    </a>
    <div class="tr-card-body">
        <div class="tr-card-tags">
            @if ($training->category)<span class="tr-tag">{{ $training->category }}</span>@endif
            <span class="tr-tag tr-tag-mode">{{ $training->modeLabel() }}</span>
        </div>
        <h3 class="tr-card-title"><a href="{{ route('trainings.show', $training) }}">{{ $training->title }}</a></h3>
        @if ($training->short_description)
            <p class="tr-card-desc">{{ Str::limit($training->short_description, 120) }}</p>
        @endif
        <ul class="tr-card-meta">
            @if ($training->duration)<li><i class="fa-regular fa-clock"></i>{{ $training->duration }}</li>@endif
            @if ($training->level)<li><i class="fa-solid fa-signal"></i>{{ $training->level }}</li>@endif
            @if ($training->next_batch_date && $training->next_batch_date->isFuture())
                <li><i class="fa-regular fa-calendar"></i>Starts {{ $training->next_batch_date->format('d M') }}</li>
            @endif
        </ul>
        <div class="tr-card-foot">
            <div class="tr-card-price">
                @if ($price !== null)
                    <strong>@inr($price)</strong>
                    @if ($save > 0)<del>@inr($training->price)</del>@endif
                @else
                    <span>Contact for fees</span>
                @endif
            </div>
            <a href="{{ route('trainings.show', $training) }}" class="btn btn-sm btn-brand">View Course</a>
        </div>
    </div>
</article>
