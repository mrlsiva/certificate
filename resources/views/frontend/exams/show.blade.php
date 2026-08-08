<x-frontend-layout :title="$exam->seo_title ?? $exam->title" :description="$exam->seo_description ?? $exam->short_description">
    <section class="bg-light py-5">
        <div class="container">
            <a href="{{ route('certificates.show', $exam->certificate) }}" class="badge bg-white text-dark border mb-3 d-inline-block">
                <i class="fa-solid fa-award me-1"></i> {{ $exam->certificate->name }}
            </a>
            <h1 class="section-title mb-2">{{ $exam->title }}</h1>
            @if ($exam->short_description)
                <p class="text-muted mb-0">{{ $exam->short_description }}</p>
            @endif
        </div>
    </section>

    <section class="container py-5">
        <div class="row g-5">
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
                                <x-exam-card :exam="$related" />
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-4" style="position: sticky; top: 1.5rem;">
                    @if ($exam->offer_label)
                        <span class="offer-badge align-self-start mb-3">{{ $exam->offer_label }}</span>
                    @endif
                    <div class="mb-3">
                        @if ((float) $exam->discounted_price < (float) $exam->actual_price)
                            <span class="price-actual d-block">${{ number_format((float) $exam->actual_price, 2) }}</span>
                        @endif
                        <span class="price-discounted fs-2">${{ number_format((float) $exam->discounted_price, 2) }}</span>
                    </div>
                    <a href="{{ route('checkout.show', $exam) }}" class="btn btn-brand btn-lg w-100 mb-2">
                        <i class="fa-solid fa-cart-shopping me-2"></i>Buy Now
                    </a>
                    <ul class="list-unstyled small text-muted mt-3 mb-0">
                        <li class="mb-2"><i class="fa-solid fa-circle-check text-brand me-2"></i>Instant confirmation</li>
                        <li class="mb-2"><i class="fa-solid fa-circle-check text-brand me-2"></i>Secure checkout</li>
                        <li class="mb-0"><i class="fa-solid fa-circle-check text-brand me-2"></i>Certificate of completion</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</x-frontend-layout>
