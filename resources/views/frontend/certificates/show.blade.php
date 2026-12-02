@php
    $setting = \App\Models\Setting::current();
    $whatsappUrl = $setting->whatsapp_number ? 'https://wa.me/'.preg_replace('/\D/', '', $setting->whatsapp_number) : null;
    $exams = $certificate->exams;
    $maxSave = (int) $exams->max(fn ($exam) => $exam->savingsPercent());
    $cheapest = $exams->sortBy(fn ($exam) => (float) $exam->discounted_price)->first();
@endphp
<x-frontend-layout :title="$certificate->seo_title ?? $certificate->name" :description="$certificate->seo_description ?? $certificate->short_description">
    {{-- Hero --}}
    <section class="cert-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="cert-hero-crumbs">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('certificates.index') }}">Certificates</a></li>
                    <li aria-current="page">{{ $certificate->name }}</li>
                </ol>
            </nav>

            <div class="cert-hero-main">
                <div class="cert-hero-logo">
                    @if ($certificate->logo)
                        <img src="{{ asset('storage/'.$certificate->logo) }}" alt="{{ $certificate->name }}">
                    @else
                        <i class="fa-solid fa-award" aria-hidden="true"></i>
                    @endif
                </div>
                <div class="cert-hero-text">
                    @if ($certificate->offer_text)
                        <span class="cert-hero-offer"><i class="fa-solid fa-bolt me-1" aria-hidden="true"></i>{{ $certificate->offer_text }}</span>
                    @endif
                    <h1 class="cert-hero-title">{{ $certificate->name }} Certification Vouchers</h1>
                    @if ($certificate->short_description)
                        <p class="cert-hero-desc">{{ $certificate->short_description }}</p>
                    @endif
                </div>
            </div>

            <div class="cert-hero-stats">
                <div class="cert-hero-stat">
                    <i class="fa-solid fa-file-lines" aria-hidden="true"></i>
                    <div><strong>{{ $exams->count() }}</strong><span>{{ Str::plural('Exam', $exams->count()) }} available</span></div>
                </div>
                @if ($maxSave > 0)
                    <div class="cert-hero-stat">
                        <i class="fa-solid fa-tags" aria-hidden="true"></i>
                        <div><strong>Up to {{ $maxSave }}%</strong><span>Off exam fees</span></div>
                    </div>
                @endif
                @if ($cheapest)
                    <div class="cert-hero-stat">
                        <i class="fa-solid fa-indian-rupee-sign" aria-hidden="true"></i>
                        <div><strong>@inr($cheapest->discounted_price)</strong><span>Starting price</span></div>
                    </div>
                @endif
                <div class="cert-hero-stat">
                    <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                    <div><strong>Genuine</strong><span>Official vouchers</span></div>
                </div>
            </div>
        </div>
    </section>

    <section class="container py-5">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-8">
                <div class="section-head mb-4" id="exams">
                    <div>
                        <h2 class="section-title">Available {{ $certificate->name }} exams</h2>
                        <p class="section-subtitle mb-0">Pick your exam to see the voucher price, practice questions and booking steps.</p>
                    </div>
                </div>

                <div class="row g-4">
                    @forelse ($exams as $exam)
                        <div class="col-md-6">
                            <x-exam-card :exam="$exam" :index="$loop->index" />
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="cert-empty">
                                <i class="fa-regular fa-clock" aria-hidden="true"></i>
                                <p class="mb-0">No {{ $certificate->name }} exams are listed yet. {{ $whatsappUrl ? 'Message us and we will help you find your voucher.' : 'Please check back soon.' }}</p>
                            </div>
                        </div>
                    @endforelse
                </div>

                @if ($faqs->isNotEmpty())
                    <h2 class="section-title mt-5 mb-3">Frequently asked questions</h2>
                    <div class="accordion faq-accordion" id="certFaqAccordion">
                        @foreach ($faqs as $index => $faq)
                            <div class="accordion-item mb-2 border rounded">
                                <h3 class="accordion-header">
                                    <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#certFaq{{ $faq->id }}">
                                        {{ $faq->question }}
                                    </button>
                                </h3>
                                <div id="certFaq{{ $faq->id }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#certFaqAccordion">
                                    <div class="accordion-body text-muted small">{!! $faq->answer !!}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="col-lg-4">
                <aside class="cert-side">
                    <div class="cert-side-card">
                        @if ($cheapest)
                            <div class="cert-side-price">
                                <span>Vouchers from</span>
                                <strong>@inr($cheapest->discounted_price)</strong>
                                @if ($maxSave > 0)
                                    <em>Save up to {{ $maxSave }}%</em>
                                @endif
                            </div>
                        @endif

                        <h3 class="cert-side-title">Why get {{ $certificate->name }} certified?</h3>
                        <ul class="cert-side-list">
                            <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Industry-recognised credential</li>
                            <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Boost your career opportunities</li>
                            <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Flexible online or test-centre exams</li>
                            <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Free practice questions before you buy</li>
                        </ul>

                        @if ($whatsappUrl)
                            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn btn-whatsapp w-100 mb-2">
                                <i class="fa-brands fa-whatsapp me-2"></i>Ask us on WhatsApp
                            </a>
                        @endif
                        <a href="{{ route('guide') }}" class="btn btn-brand w-100 mb-2">
                            <i class="fa-solid fa-book-open me-2"></i>How booking works
                        </a>
                        <a href="{{ route('certificates.index') }}" class="cert-side-link">
                            Browse more certificates <i class="fa-solid fa-arrow-right ms-1" aria-hidden="true"></i>
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-frontend-layout>
