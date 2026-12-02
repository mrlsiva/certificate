<x-frontend-layout :title="$certificate->seo_title ?? $certificate->name" :description="$certificate->seo_description ?? $certificate->short_description">
    <section class="bg-light py-5">
        <div class="container">
            <div class="d-flex align-items-center gap-4 flex-wrap">
                <div class="certificate-logo-wrap" style="width: 96px; height: 96px; font-size: 2.5rem;">
                    @if ($certificate->logo)
                        <img src="{{ asset('storage/'.$certificate->logo) }}" alt="{{ $certificate->name }}">
                    @else
                        <i class="fa-solid fa-award"></i>
                    @endif
                </div>
                <div>
                    <h1 class="section-title mb-1">{{ $certificate->name }}</h1>
                    <p class="text-muted mb-0">{{ $certificate->exams->count() }} Exams Available</p>
                </div>
            </div>

            @if ($certificate->offer_text)
                <div class="offer-banner p-3 mt-4">
                    <i class="fa-solid fa-bolt me-2"></i><strong>{{ $certificate->offer_text }}</strong>
                </div>
            @endif
        </div>
    </section>

    <section class="container py-5">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-8">
                @if ($certificate->short_description)
                    <h4 class="mb-3">About This Certification</h4>
                    <p class="text-muted">{{ $certificate->short_description }}</p>
                @endif

                <h4 class="mt-5 mb-3">Available Exams</h4>
                <div class="row g-4">
                    @forelse ($certificate->exams as $exam)
                        <div class="col-md-6">
                            <x-exam-card :exam="$exam" :index="$loop->index" />
                        </div>
                    @empty
                        <p class="text-muted">No exams available for this certificate yet.</p>
                    @endforelse
                </div>

                @if ($faqs->isNotEmpty())
                    <h4 class="mt-5 mb-3">Frequently Asked Questions</h4>
                    <div class="accordion faq-accordion" id="certFaqAccordion">
                        @foreach ($faqs as $index => $faq)
                            <div class="accordion-item mb-2 border rounded">
                                <h2 class="accordion-header">
                                    <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#certFaq{{ $faq->id }}">
                                        {{ $faq->question }}
                                    </button>
                                </h2>
                                <div id="certFaq{{ $faq->id }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#certFaqAccordion">
                                    <div class="accordion-body text-muted small">{!! $faq->answer !!}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-4">
                    <h6 class="mb-3">Why get {{ $certificate->name }}?</h6>
                    <ul class="list-unstyled small text-muted">
                        <li class="mb-2"><i class="fa-solid fa-circle-check text-brand me-2"></i>Industry-recognized credential</li>
                        <li class="mb-2"><i class="fa-solid fa-circle-check text-brand me-2"></i>Boost your career opportunities</li>
                        <li class="mb-2"><i class="fa-solid fa-circle-check text-brand me-2"></i>Flexible exam options</li>
                    </ul>
                    <a href="{{ route('certificates.index') }}" class="btn btn-outline-primary w-100 mt-2">Browse More Certificates</a>
                </div>
            </div>
        </div>
    </section>
</x-frontend-layout>
