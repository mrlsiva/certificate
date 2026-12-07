@php
    $setting = \App\Models\Setting::current();
    $whatsappUrl = $setting->whatsapp_number ? 'https://wa.me/'.preg_replace('/\D/', '', $setting->whatsapp_number) : null;
    $price = $training->currentPrice();
    $save = $training->savingsPercent();
    $highlights = $training->highlightList();
    $upcoming = $training->next_batch_date && ! $training->next_batch_date->isPast();
@endphp
<x-frontend-layout :title="$training->seo_title ?: $training->title" :description="$training->seo_description ?: $training->short_description" :image="$training->imageUrl()">
    @push('structured-data')
        <script type="application/ld+json">{!! json_encode(array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Course',
            'name' => $training->title,
            'description' => Str::limit(strip_tags($training->short_description ?: $training->description ?: $training->title), 300),
            'url' => route('trainings.show', $training),
            'image' => $training->imageUrl(),
            'provider' => ['@type' => 'Organization', 'name' => $setting->site_name, 'sameAs' => url('/')],
            'offers' => $price !== null ? ['@type' => 'Offer', 'category' => 'Paid', 'price' => $price, 'priceCurrency' => 'INR'] : null,
        ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush

    <section class="cert-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="cert-hero-crumbs">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('trainings.index') }}">IT Training</a></li>
                    <li aria-current="page">{{ $training->title }}</li>
                </ol>
            </nav>

            <div class="cert-hero-main">
                <div class="cert-hero-text">
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        @if ($training->category)<span class="tr-tag tr-tag-light">{{ $training->category }}</span>@endif
                        @if ($save > 0)<span class="cert-hero-offer mb-0"><i class="fa-solid fa-bolt me-1" aria-hidden="true"></i>Save {{ $save }}%</span>@endif
                    </div>
                    <h1 class="cert-hero-title">{{ $training->title }}</h1>
                    @if ($training->short_description)
                        <p class="cert-hero-desc">{{ $training->short_description }}</p>
                    @endif
                </div>
            </div>

            <div class="cert-hero-stats">
                <div class="cert-hero-stat">
                    <i class="fa-solid fa-laptop-house" aria-hidden="true"></i>
                    <div><strong>{{ $training->modeLabel() }}</strong><span>Training mode</span></div>
                </div>
                <div class="cert-hero-stat">
                    <i class="fa-regular fa-clock" aria-hidden="true"></i>
                    <div><strong>{{ $training->duration ?: 'Flexible' }}</strong><span>Duration</span></div>
                </div>
                <div class="cert-hero-stat">
                    <i class="fa-solid fa-signal" aria-hidden="true"></i>
                    <div><strong>{{ $training->level ?: 'All levels' }}</strong><span>Level</span></div>
                </div>
                <div class="cert-hero-stat">
                    <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                    <div><strong>{{ $upcoming ? $training->next_batch_date->format('d M Y') : 'On request' }}</strong><span>Next batch</span></div>
                </div>
            </div>
        </div>
    </section>

    <section class="container py-5">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-8">
                @if ($training->image)
                    <img src="{{ $training->imageUrl() }}" alt="{{ $training->title }}" class="tr-detail-image mb-4">
                @endif

                @if ($highlights)
                    <h2 class="section-title mb-3">What you'll get</h2>
                    <ul class="tr-highlights mb-5">
                        @foreach ($highlights as $item)
                            <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>{{ $item }}</li>
                        @endforeach
                    </ul>
                @endif

                @if ($training->description)
                    <h2 class="section-title mb-3">Course overview</h2>
                    <div class="ex-richtext mb-5">{!! $training->description !!}</div>
                @endif

                @if ($training->syllabus)
                    <h2 class="section-title mb-3">Syllabus</h2>
                    <div class="ex-richtext tr-syllabus mb-5">{!! $training->syllabus !!}</div>
                @endif

                <div id="enquire" class="pt-2">
                    <h2 class="section-title">Enquire about this course</h2>
                    <p class="section-subtitle mb-3">Our training team will call you back with batch timings and fees.</p>
                    <div class="cert-side-card">
                        @include('frontend.trainings.partials.enquiry-form', ['training' => $training])
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <aside class="cert-side">
                    <div class="cert-side-card">
                        <div class="cert-side-price">
                            <span>Course fee</span>
                            @if ($price !== null)
                                <strong>@inr($price)</strong>
                                @if ($save > 0)
                                    <del class="text-muted small">@inr($training->price)</del>
                                    <em>Save {{ $save }}%</em>
                                @endif
                            @else
                                <strong class="fs-4">Contact us</strong>
                            @endif
                        </div>

                        <h3 class="cert-side-title">Why train with us?</h3>
                        <ul class="cert-side-list">
                            <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Certified, industry-experienced trainers</li>
                            <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Hands-on labs and real projects</li>
                            <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Session recordings and study material</li>
                            <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Discounted exam voucher and booking help</li>
                        </ul>

                        <a href="#enquire" class="btn btn-brand w-100 mb-2">
                            <i class="fa-solid fa-paper-plane me-2"></i>Enquire Now
                        </a>
                        @if ($whatsappUrl)
                            <a href="{{ $whatsappUrl }}?text={{ rawurlencode('Hi, I am interested in the "'.$training->title.'" training.') }}" target="_blank" rel="noopener" class="btn btn-whatsapp w-100 mb-2">
                                <i class="fa-brands fa-whatsapp me-2"></i>Ask on WhatsApp
                            </a>
                        @endif
                        <a href="{{ route('trainings.index') }}" class="cert-side-link">
                            Browse all courses <i class="fa-solid fa-arrow-right ms-1" aria-hidden="true"></i>
                        </a>
                    </div>
                </aside>
            </div>
        </div>

        @if ($related->isNotEmpty())
            <div class="mt-5">
                <h2 class="section-title mb-4">You may also like</h2>
                <div class="row g-4">
                    @foreach ($related as $item)
                        <div class="col-md-6 col-lg-4">
                            <x-training-card :training="$item" />
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
</x-frontend-layout>
