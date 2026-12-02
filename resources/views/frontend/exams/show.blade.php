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
    @php
        $certificate = $exam->certificate;
        $whatsappLink = $setting->whatsapp_number
            ? 'https://wa.me/'.preg_replace('/\D/', '', $setting->whatsapp_number).'?text='.rawurlencode('Hi, I have a question about '.$exam->title)
            : null;
    @endphp

    {{-- Hero --}}
    <section class="cert-hero ex-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="cert-hero-crumbs">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('certificates.index') }}">Certificates</a></li>
                    <li><a href="{{ route('certificates.show', $certificate) }}">{{ $certificate->name }}</a></li>
                    <li aria-current="page">{{ Str::limit($exam->title, 40) }}</li>
                </ol>
            </nav>

            <div class="row">
                <div class="col-lg-8">
                    <a href="{{ route('certificates.show', $certificate) }}" class="ex-vendor">
                        <span class="ex-vendor-logo">
                            @if ($certificate->logo)
                                <img src="{{ asset('storage/'.$certificate->logo) }}" alt="">
                            @else
                                <i class="fa-solid fa-award" aria-hidden="true"></i>
                            @endif
                        </span>
                        {{ $certificate->name }}
                        @if ($exam->offer_label)
                            <span class="ex-vendor-label">{{ $exam->offer_label }}</span>
                        @endif
                    </a>

                    <h1 class="cert-hero-title">{{ $exam->title }}</h1>
                    @if ($exam->short_description)
                        <p class="cert-hero-desc">{{ Str::limit($exam->short_description, 220) }}</p>
                    @endif

                    <div class="ex-chips">
                        @if ($savePercent > 0)<span class="ex-chip ex-chip-accent"><i class="fa-solid fa-tag" aria-hidden="true"></i>{{ $savePercent }}% off</span>@endif
                        <span class="ex-chip"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i>Genuine voucher</span>
                        <span class="ex-chip"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i>Booking guidance</span>
                        @if ($hasQuestions)<span class="ex-chip"><i class="fa-regular fa-file-lines" aria-hidden="true"></i>Free practice questions</span>@endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container pb-5 ex-body">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-8 ex-main">
                {{-- Buying steps --}}
                <div class="ex-steps">
                    @foreach ([
                        ['fa-cart-shopping', 'Buy voucher', 'Pay the discounted price securely.'],
                        ['fa-envelope-open-text', 'Get your code', 'Voucher sent after payment confirmation.'],
                        ['fa-calendar-check', 'Book the exam', 'We guide you through scheduling.'],
                    ] as [$icon, $title, $text])
                        <div class="ex-step">
                            <span class="ex-step-icon"><i class="fa-solid {{ $icon }}" aria-hidden="true"></i></span>
                            <div>
                                <strong>{{ $loop->iteration }}. {{ $title }}</strong>
                                <span>{{ $text }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($exam->description)
                    <div class="ex-block">
                        <h2 class="ex-block-title"><i class="fa-solid fa-circle-info" aria-hidden="true"></i>About this exam voucher</h2>
                        <div class="ex-richtext">{!! $exam->description !!}</div>
                    </div>
                @endif

                @if ($hasQuestions)
                    <a href="{{ route('exams.dumps', $exam) }}" class="ex-practice">
                        <span class="ex-practice-icon"><i class="fa-solid fa-brain" aria-hidden="true"></i></span>
                        <span class="ex-practice-text">
                            <strong>Check you're ready, for free</strong>
                            <span>Try real-style practice questions for {{ $exam->title }} and see how others answered.</span>
                        </span>
                        <span class="ex-practice-cta">Start practice <i class="fa-solid fa-arrow-right ms-1" aria-hidden="true"></i></span>
                    </a>
                @endif

                @if ($exam->terms_conditions)
                    <div class="accordion ex-accordion mb-4" id="termsAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#termsCollapse">
                                    <i class="fa-solid fa-file-contract me-2 text-brand" aria-hidden="true"></i>Terms &amp; Conditions
                                </button>
                            </h2>
                            <div id="termsCollapse" class="accordion-collapse collapse" data-bs-parent="#termsAccordion">
                                <div class="accordion-body ex-richtext small">{!! $exam->terms_conditions !!}</div>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($faqs->isNotEmpty())
                    <h2 class="ex-section-title">Frequently asked questions</h2>
                    <div class="accordion faq-accordion ex-accordion mb-5" id="examFaqAccordion">
                        @foreach ($faqs as $index => $faq)
                            <div class="accordion-item">
                                <h3 class="accordion-header">
                                    <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#examFaq{{ $faq->id }}">
                                        {{ $faq->question }}
                                    </button>
                                </h3>
                                <div id="examFaq{{ $faq->id }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#examFaqAccordion">
                                    <div class="accordion-body text-muted small">{!! $faq->answer !!}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if ($relatedExams->isNotEmpty())
                    <div class="section-head mb-3">
                        <div>
                            <h2 class="ex-section-title mb-0">More {{ $certificate->name }} vouchers</h2>
                        </div>
                        <a href="{{ route('certificates.show', $certificate) }}" class="section-link">View all <i class="fa-solid fa-arrow-right ms-1"></i></a>
                    </div>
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
                <aside class="ex-panel" id="price-panel">
                    <div class="ex-panel-top">
                        @if ($savePercent > 0)
                            <span class="ex-panel-ribbon">Save {{ $savePercent }}%</span>
                        @endif
                        <span class="ex-panel-label">Exam voucher price</span>
                        <div class="ex-panel-price">
                            <strong>@inr($exam->discounted_price)</strong>
                            @if ($savePercent > 0)
                                <s>@inr($exam->actual_price)</s>
                            @endif
                        </div>
                        @if ($savePercent > 0)
                            <span class="ex-panel-save"><i class="fa-solid fa-piggy-bank me-1" aria-hidden="true"></i>You save @inr($exam->savingsAmount())</span>
                        @endif
                    </div>

                    <div class="ex-panel-body">
                        <a href="{{ route('checkout.show', $exam) }}" class="ex-buy-btn">
                            Buy Voucher <i class="fa-solid fa-arrow-right ms-1" aria-hidden="true"></i>
                        </a>
                        @if ($hasQuestions)
                            <a href="{{ route('exams.dumps', $exam) }}" class="ex-ghost-btn">
                                <i class="fa-regular fa-file-lines me-1" aria-hidden="true"></i> Try free practice questions
                            </a>
                        @endif

                        <div class="ex-panel-heading">What you get</div>
                        <ul class="ex-panel-list">
                            <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Exam voucher for <strong>{{ $exam->title }}</strong></span></li>
                            <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Step-by-step exam booking guidance</span></li>
                            @if ($hasQuestions)<li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Free practice questions with community answers</span></li>@endif
                            <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Help from our team on {{ $whatsappLink ? 'WhatsApp' : 'email' }}</span></li>
                        </ul>

                        <div class="ex-trust">
                            <span><i class="fa-solid fa-lock" aria-hidden="true"></i>Secure</span>
                            <span><i class="fa-solid fa-certificate" aria-hidden="true"></i>Genuine</span>
                            <span><i class="fa-solid fa-headset" aria-hidden="true"></i>Support</span>
                        </div>

                        <p class="ex-panel-note">Voucher delivered after payment confirmation, subject to availability.@if ($exam->terms_conditions) See terms below.@endif</p>

                        @if ($whatsappLink)
                            <a href="{{ $whatsappLink }}" target="_blank" rel="noopener" class="ex-panel-help">
                                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Questions? Chat with us before you buy
                            </a>
                        @endif
                    </div>
                </aside>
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
