@php
    $savePercent = $exam->savingsPercent();
    $setting = \App\Models\Setting::current();
@endphp
<x-frontend-layout :title="$exam->seo_title ?: $exam->title" :description="$exam->seo_description ?: $exam->short_description" type="product">
    @push('structured-data')
        <script type="application/ld+json">{!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $exam->title.' Exam Voucher',
            'description' => Str::limit(trim(strip_tags($exam->short_description ?: $exam->description)), 300),
            'category' => 'IT certification exam voucher',
            'brand' => ['@type' => 'Brand', 'name' => $exam->certificate->name],
            'image' => asset('assets/img/icon-512.png'),
            'url' => route('exams.show', $exam),
            'offers' => [
                '@type' => 'Offer',
                'price' => number_format((float) $exam->discounted_price, 2, '.', ''),
                'priceCurrency' => 'INR',
                'availability' => 'https://schema.org/InStock',
                'url' => route('exams.show', $exam),
                'seller' => ['@type' => 'Organization', 'name' => $setting->site_name],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
        <script type="application/ld+json">{!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $exam->certificate->name, 'item' => route('certificates.show', $exam->certificate)],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $exam->title, 'item' => route('exams.show', $exam)],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
        @if ($faqs->isNotEmpty())
            <script type="application/ld+json">{!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $faqs->map(fn ($faq) => [
                    '@type' => 'Question',
                    'name' => $faq->question,
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(strip_tags($faq->answer))],
                ])->values()->all(),
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
        @endif
    @endpush
    <section class="page-hero">
        <div class="container">
            <nav class="page-crumbs" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <i class="fa-solid fa-chevron-right"></i>
                <a href="{{ route('certificates.show', $exam->certificate) }}">{{ $exam->certificate->name }}</a>
            </nav>
            <h1 class="page-hero-title">{{ $exam->title }}</h1>
            @if ($exam->short_description)
                <p class="page-hero-sub">{{ Str::limit($exam->short_description, 220) }}</p>
            @endif
            <div class="hero-chips mt-3">
                @if ($savePercent > 0)<span class="hero-chip hero-chip-accent"><i class="fa-solid fa-tag"></i>{{ $savePercent }}% off</span>@endif
                <span class="hero-chip"><i class="fa-solid fa-shield-halved"></i>Genuine voucher</span>
                <span class="hero-chip"><i class="fa-regular fa-calendar-check"></i>Booking guidance</span>
                @if ($hasQuestions)<span class="hero-chip"><i class="fa-regular fa-file-lines"></i>Free practice questions</span>@endif
            </div>
        </div>
    </section>

    <section class="container py-5">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-8">
                @if ($exam->description)
                    <h4 class="mb-3">Description</h4>
                    <div class="text-muted mb-5">{!! $exam->description !!}</div>
                @endif

                @if ($exam->terms_conditions)
                    <div class="accordion mb-5" id="termsAccordion">
                        <div class="accordion-item border rounded">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#termsCollapse">
                                    Terms &amp; Conditions
                                </button>
                            </h2>
                            <div id="termsCollapse" class="accordion-collapse collapse" data-bs-parent="#termsAccordion">
                                <div class="accordion-body text-muted small">{!! $exam->terms_conditions !!}</div>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($faqs->isNotEmpty())
                    <h4 class="mb-3">Frequently Asked Questions</h4>
                    <div class="accordion faq-accordion mb-5" id="examFaqAccordion">
                        @foreach ($faqs as $index => $faq)
                            <div class="accordion-item mb-2 border rounded">
                                <h2 class="accordion-header">
                                    <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#examFaq{{ $faq->id }}">
                                        {{ $faq->question }}
                                    </button>
                                </h2>
                                <div id="examFaq{{ $faq->id }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#examFaqAccordion">
                                    <div class="accordion-body text-muted small">{!! $faq->answer !!}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if ($relatedExams->isNotEmpty())
                    <h4 class="mb-3">Related Exams</h4>
                    <div class="row g-4">
                        @foreach ($relatedExams as $related)
                            <div class="col-md-6">
                                <x-exam-card :exam="$related" :index="$loop->index" />
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="price-panel" id="price-panel">
                    @if ($exam->offer_label)
                        <span class="offer-badge align-self-start mb-3">{{ $exam->offer_label }}</span>
                    @endif

                    <div class="price-panel-label">Exam voucher price</div>
                    <div class="d-flex align-items-baseline flex-wrap gap-2 mb-1">
                        <span class="price-panel-amount">@inr($exam->discounted_price)</span>
                        @if ($savePercent > 0)
                            <span class="price-actual">@inr($exam->actual_price)</span>
                        @endif
                    </div>
                    @if ($savePercent > 0)
                        <div class="price-panel-save">
                            <i class="fa-solid fa-tag me-1"></i>You save @inr($exam->savingsAmount()) ({{ $savePercent }}% off)
                        </div>
                    @endif

                    <a href="{{ route('checkout.show', $exam) }}" class="btn btn-brand btn-lg w-100 mt-3">
                        Buy Voucher <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                    @if ($hasQuestions)
                        <a href="{{ route('exams.dumps', $exam) }}" class="btn btn-outline-primary w-100 mt-2">
                            <i class="fa-regular fa-file-lines me-1"></i> Try free practice questions
                        </a>
                    @endif

                    <div class="price-panel-label mt-4 mb-2">What you get</div>
                    <ul class="check-list">
                        <li>Exam voucher for <strong>{{ $exam->title }}</strong></li>
                        <li>Step-by-step exam booking guidance</li>
                        @if ($hasQuestions)<li>Free practice questions with community answers</li>@endif
                        <li>Help from our team on {{ $setting->whatsapp_number ? 'WhatsApp' : 'email' }}</li>
                    </ul>
                    <p class="price-panel-note mb-0">
                        Voucher delivered after payment confirmation, subject to availability. See terms below.
                    </p>

                    @if ($setting->whatsapp_number)
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $setting->whatsapp_number) }}?text={{ rawurlencode('Hi, I have a question about '.$exam->title) }}"
                            target="_blank" rel="noopener" class="price-panel-help">
                            <i class="fa-brands fa-whatsapp"></i> Questions? Chat with us before you buy
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Mobile: keep price and buy button in reach while scrolling the description --}}
    <div class="mobile-buy-bar d-lg-none">
        <div>
            <div class="mobile-buy-price">@inr($exam->discounted_price)</div>
            @if ($savePercent > 0)<div class="mobile-buy-save">{{ $savePercent }}% off @inr($exam->actual_price)</div>@endif
        </div>
        <a href="{{ route('checkout.show', $exam) }}" class="btn btn-brand px-4">Buy Voucher</a>
    </div>
</x-frontend-layout>
