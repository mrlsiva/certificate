@php
    $whatsappUrl = $setting->whatsapp_number ? 'https://wa.me/'.preg_replace('/\D/', '', $setting->whatsapp_number) : null;
@endphp
<x-frontend-layout title="Discounted IT Certification Exam Vouchers">
    {{-- Hero --}}
    <section class="home-hero">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-7">
                    <span class="home-hero-eyebrow"><i class="fa-solid fa-shield-halved me-1"></i> Genuine exam vouchers &middot; Booking help included</span>
                    <h1 class="home-hero-title">
                        @if ($stats['maxSavePercent'] > 0)
                            Save up to <span class="text-accent">{{ $stats['maxSavePercent'] }}%</span> on your IT certification exam
                        @else
                            Discounted vouchers for your IT certification exam
                        @endif
                    </h1>
                    <p class="home-hero-sub">
                        Discount vouchers, free practice questions and step-by-step booking guidance
                        for AWS, Microsoft, Google Cloud, Databricks and more.
                    </p>

                    <form action="{{ route('search.index') }}" method="GET" class="home-search" role="search">
                        <i class="fa-solid fa-magnifying-glass home-search-icon" aria-hidden="true"></i>
                        <label for="home-search-input" class="visually-hidden">Search exams</label>
                        <input id="home-search-input" type="search" name="q" placeholder="Search an exam, e.g. SAA-C03, AZ-900, Cloud Practitioner">
                        <button type="submit" class="btn btn-brand">Search</button>
                    </form>

                    @if ($popularCertificates->isNotEmpty())
                        <div class="home-popular">
                            <span class="text-muted small me-1">Popular:</span>
                            @foreach ($popularCertificates->take(5) as $certificate)
                                <a href="{{ route('certificates.show', $certificate) }}" class="home-popular-chip">{{ $certificate->name }}</a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="col-lg-5">
                    @if ($banners->isNotEmpty())
                    {{-- Admin-managed banners (Admin > Banners) --}}
                    <div id="heroBanners" class="carousel slide hero-banners" data-bs-ride="carousel" data-bs-interval="4000">
                        @if ($banners->count() > 1)
                            <div class="carousel-indicators">
                                @foreach ($banners as $banner)
                                    <button type="button" data-bs-target="#heroBanners" data-bs-slide-to="{{ $loop->index }}" @class(['active' => $loop->first]) @if ($loop->first) aria-current="true" @endif aria-label="Slide {{ $loop->iteration }}"></button>
                                @endforeach
                            </div>
                        @endif
                        <div class="carousel-inner">
                            @foreach ($banners as $banner)
                                <div @class(['carousel-item', 'active' => $loop->first])>
                                    @if ($banner->link)
                                        <a href="{{ $banner->link }}" @if (Str::startsWith($banner->link, ['http://', 'https://']) && ! Str::startsWith($banner->link, url('/'))) target="_blank" rel="noopener" @endif>
                                    @endif
                                    <img src="{{ asset('storage/'.$banner->image) }}" alt="{{ $banner->title ?? 'Offer banner' }}" @if (! $loop->first) loading="lazy" @endif>
                                    @if ($banner->link)
                                        </a>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        @if ($banners->count() > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#heroBanners" data-bs-slide="prev">
                                <span class="hero-banner-arrow"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#heroBanners" data-bs-slide="next">
                                <span class="hero-banner-arrow"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        @endif
                    </div>
                    @else
                    <div class="home-hero-card">
                        <div class="home-hero-card-title">Why buy your voucher here?</div>
                        <ul class="check-list mb-0">
                            <li><strong>Lower exam fees</strong> on genuine vendor vouchers</li>
                            <li><strong>Free practice questions</strong> to check you are ready</li>
                            <li><strong>Booking guidance</strong> from voucher to exam day</li>
                            <li><strong>Real people to talk to</strong>{{ $whatsappUrl ? ' on WhatsApp' : '' }} before and after you buy</li>
                        </ul>
                        @if ($whatsappUrl)
                            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn btn-whatsapp w-100 mt-4">
                                <i class="fa-brands fa-whatsapp me-2"></i>Ask us on WhatsApp
                            </a>
                        @else
                            <a href="{{ route('certificates.index') }}" class="btn btn-brand w-100 mt-4">Browse all exams</a>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Scrolling vendor logos (certificates with a logo), part of the hero --}}
        @if ($logoCertificates->isNotEmpty())
            <div class="logo-marquee" role="region" aria-label="Certification vendors">
                <p class="logo-marquee-label">Exam vouchers for <strong>{{ $logoCertificates->count() }}+</strong> leading certification vendors</p>
                <div class="logo-marquee-viewport">
                    <div class="logo-marquee-track">
                        {{-- Rendered twice so the loop is seamless; the copy is hidden from screen readers. --}}
                        @foreach ([false, true] as $isCopy)
                            <ul class="logo-marquee-list" @if ($isCopy) aria-hidden="true" @endif>
                                @foreach ($logoCertificates as $certificate)
                                    <li>
                                        <a href="{{ route('certificates.show', $certificate) }}" class="logo-marquee-item" @if ($isCopy) tabindex="-1" @endif>
                                            <img src="{{ asset('storage/'.$certificate->logo) }}" alt="" loading="lazy">
                                            <span>{{ $certificate->name }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </section>

    <section class="container py-5">
        <div class="section-head">
            <div>
                <h2 class="section-title">Browse by certification</h2>
                <p class="section-subtitle mb-0">Pick your vendor to see every available exam voucher.</p>
            </div>
            <a href="{{ route('certificates.index') }}" class="section-link">View all <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-4">
            @forelse ($popularCertificates as $certificate)
                <div class="col-6 col-md-4 col-lg-3">
                    <x-certificate-card :certificate="$certificate" />
                </div>
            @empty
                <p class="text-muted">No certificates available yet.</p>
            @endforelse
        </div>
    </section>

    {{-- Stats (all from live data) --}}
    <section class="container">
        <div class="stat-strip">
            <div class="stat-item">
                <div class="stat-value">{{ $stats['certificates'] }}</div>
                <div class="stat-label">Certification tracks</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">{{ $stats['exams'] }}</div>
                <div class="stat-label">Exam vouchers</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">{{ $stats['maxSavePercent'] > 0 ? 'Up to '.$stats['maxSavePercent'].'%' : 'Best' }}</div>
                <div class="stat-label">{{ $stats['maxSavePercent'] > 0 ? 'Off exam fees' : 'Prices' }}</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">Free</div>
                <div class="stat-label">Practice questions</div>
            </div>
        </div>
    </section>

    @if ($featuredExams->isNotEmpty())
        <section class="container py-5">
            <div class="section-head">
                <div>
                    <h2 class="section-title">Top offers</h2>
                    <p class="section-subtitle mb-0">Our most popular exam vouchers right now.</p>
                </div>
                <a href="{{ route('exams.index') }}" class="section-link">View all <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
            <div class="row g-4">
                @foreach ($featuredExams as $exam)
                    <div class="col-md-6 col-lg-3">
                        <x-exam-card :exam="$exam" :index="$loop->index" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- How it works --}}
    <section class="how-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="how-eyebrow">Simple process</span>
                <h2 class="how-title">How it works</h2>
                <p class="how-sub">From choosing your exam to sitting it, in four simple steps.</p>
            </div>
            <div class="row g-4 how-steps">
                @foreach ([
                    ['icon' => 'fa-magnifying-glass', 'title' => 'Find your exam', 'text' => 'Search by exam code or browse by vendor to find the right certification.'],
                    ['icon' => 'fa-file-lines', 'title' => 'Practice for free', 'text' => 'Try real-style practice questions and see how the community answered.'],
                    ['icon' => 'fa-ticket', 'title' => 'Buy your voucher', 'text' => 'Pay a discounted price. Your voucher is sent after payment confirmation.'],
                    ['icon' => 'fa-calendar-check', 'title' => 'Book with our help', 'text' => 'We guide you through scheduling your exam with the vendor.'],
                ] as $i => $step)
                    <div class="col-sm-6 col-lg-3 how-col">
                        <div class="how-step">
                            <div class="how-step-icon"><i class="fa-solid {{ $step['icon'] }}" aria-hidden="true"></i></div>
                            <span class="how-step-label">Step {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="how-step-title">{{ $step['title'] }}</h3>
                            <p class="how-step-text">{{ $step['text'] }}</p>
                            <span class="how-step-num" aria-hidden="true">{{ $i + 1 }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @if ($latestExams->isNotEmpty())
        <section class="container py-5">
            <div class="section-head">
                <div>
                    <h2 class="section-title">Recently added</h2>
                    <p class="section-subtitle mb-0">New exam vouchers on the site.</p>
                </div>
                <a href="{{ route('search.index') }}" class="section-link">Search all <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
            <div class="row g-4">
                @foreach ($latestExams as $exam)
                    <div class="col-md-6 col-lg-3">
                        <x-exam-card :exam="$exam" :index="$loop->index" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Trust: only claims that match how vouchers are actually sold --}}
    <section class="section-soft py-5">
        <div class="container">
            <h2 class="section-title text-center">Buy with confidence</h2>
            <p class="section-subtitle text-center">Clear pricing and honest terms, with help at every step.</p>
            <div class="row g-4">
                @foreach ([
                    ['icon' => 'fa-shield-halved', 'title' => 'Genuine vouchers', 'text' => 'Vouchers for official vendor exams, used under the vendor\'s own policies.'],
                    ['icon' => 'fa-indian-rupee-sign', 'title' => 'Clear rupee pricing', 'text' => 'See the original fee, your price and exactly how much you save.'],
                    ['icon' => 'fa-file-contract', 'title' => 'Terms up front', 'text' => 'Validity, refunds and booking rules are listed on every exam page.'],
                    ['icon' => 'fa-headset', 'title' => 'Help when you need it', 'text' => 'Ask us anything about vouchers, booking or your order.'],
                ] as $point)
                    <div class="col-sm-6 col-lg-3">
                        <div class="trust-card">
                            <div class="trust-icon"><i class="fa-solid {{ $point['icon'] }}"></i></div>
                            <h3 class="trust-title">{{ $point['title'] }}</h3>
                            <p class="trust-text">{{ $point['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @if ($faqs->isNotEmpty())
        <section class="py-5" id="faqs">
            <div class="container" style="max-width: 820px;">
                <h2 class="section-title text-center">Frequently asked questions</h2>
                <p class="section-subtitle text-center">Answers to common questions about vouchers and booking.</p>
                <div class="accordion faq-accordion" id="homeFaqAccordion">
                    @foreach ($faqs as $index => $faq)
                        <div class="accordion-item mb-2 border rounded">
                            <h3 class="accordion-header">
                                <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#homeFaq{{ $faq->id }}">
                                    {{ $faq->question }}
                                </button>
                            </h3>
                            <div id="homeFaq{{ $faq->id }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#homeFaqAccordion">
                                <div class="accordion-body text-muted small">{!! $faq->answer !!}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Contact: real channels only (the old form did not send anything) --}}
    <section class="container pb-5" id="contact">
        <div class="contact-band">
            <div>
                <h2 class="contact-band-title">Not sure which exam or voucher you need?</h2>
                <p class="contact-band-text mb-0">Tell us your goal and we will point you to the right certification and help you book it.</p>
            </div>
            <div class="contact-band-actions">
                @if ($whatsappUrl)
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn btn-whatsapp"><i class="fa-brands fa-whatsapp me-2"></i>WhatsApp us</a>
                @endif
                @if ($setting->contact_email)
                    <a href="mailto:{{ $setting->contact_email }}" class="btn btn-light"><i class="fa-regular fa-envelope me-2"></i>{{ $setting->contact_email }}</a>
                @endif
                @if ($setting->contact_phone)
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $setting->contact_phone) }}" class="btn btn-light"><i class="fa-solid fa-phone me-2"></i>{{ $setting->contact_phone }}</a>
                @endif
                @if (! $whatsappUrl && ! $setting->contact_email && ! $setting->contact_phone)
                    <a href="{{ route('guide') }}" class="btn btn-light">Read the booking guide</a>
                @endif
            </div>
        </div>
    </section>
</x-frontend-layout>
