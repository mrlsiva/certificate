<x-frontend-layout title="Home">
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-5 fw-bold mb-3">Get Certified. Get Ahead.</h1>
            <p class="lead mb-4 opacity-75">
                Browse industry-recognized certifications and exams, and take the next step in your career.
            </p>
            <form action="{{ route('certificates.index') }}" method="GET" class="hero-search mx-auto d-flex" style="max-width: 640px;">
                <input type="text" name="search" class="form-control form-control-lg" placeholder="Search for a certification, e.g. PMP, AWS, CCNA...">
                <button type="submit" class="btn btn-brand btn-lg px-4">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>
        </div>
    </section>

    <section class="container" style="margin-top: -3.5rem;">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 text-center h-100">
                    <div class="why-choose-icon mx-auto mb-3"><i class="fa-solid fa-award"></i></div>
                    <h5 class="mb-1">{{ \App\Models\Certificate::active()->count() }}+</h5>
                    <span class="text-muted small">Certifications</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 text-center h-100">
                    <div class="why-choose-icon mx-auto mb-3"><i class="fa-solid fa-file-lines"></i></div>
                    <h5 class="mb-1">{{ \App\Models\Exam::active()->count() }}+</h5>
                    <span class="text-muted small">Exams Available</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 text-center h-100">
                    <div class="why-choose-icon mx-auto mb-3"><i class="fa-solid fa-users"></i></div>
                    <h5 class="mb-1">10,000+</h5>
                    <span class="text-muted small">Learners Certified</span>
                </div>
            </div>
        </div>
    </section>

    <section class="container py-5 mt-3">
        <h3 class="section-title">Popular Certificates</h3>
        <p class="section-subtitle">Explore our most sought-after certification programs.</p>
        <div class="row g-4">
            @forelse ($popularCertificates as $certificate)
                <div class="col-md-6 col-lg-3">
                    <x-certificate-card :certificate="$certificate" />
                </div>
            @empty
                <p class="text-muted">No certificates available yet.</p>
            @endforelse
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('certificates.index') }}" class="btn btn-outline-primary px-4">View All Certificates</a>
        </div>
    </section>

    @if ($featuredExams->isNotEmpty())
        <section class="bg-light py-5">
            <div class="container">
                <h3 class="section-title">Featured Exams</h3>
                <p class="section-subtitle">Hand-picked exams with special offers.</p>
                <div class="row g-4">
                    @foreach ($featuredExams as $exam)
                        <div class="col-md-6 col-lg-4">
                            <x-exam-card :exam="$exam" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="container py-5">
        <h3 class="section-title">Latest Exams</h3>
        <p class="section-subtitle">Freshly added exams for you to explore.</p>
        <div class="row g-4">
            @forelse ($latestExams as $exam)
                <div class="col-md-6 col-lg-3">
                    <x-exam-card :exam="$exam" />
                </div>
            @empty
                <p class="text-muted">No exams available yet.</p>
            @endforelse
        </div>
    </section>

    <section class="bg-light py-5">
        <div class="container">
            <h3 class="section-title text-center">Why Choose Us</h3>
            <p class="section-subtitle text-center">We make certification simple, affordable, and reliable.</p>
            <div class="row g-4 text-center">
                <div class="col-md-3">
                    <div class="why-choose-icon mx-auto mb-3"><i class="fa-solid fa-shield-halved"></i></div>
                    <h6>Trusted Content</h6>
                    <p class="text-muted small">Curated by industry experts and updated regularly.</p>
                </div>
                <div class="col-md-3">
                    <div class="why-choose-icon mx-auto mb-3"><i class="fa-solid fa-tags"></i></div>
                    <h6>Best Prices</h6>
                    <p class="text-muted small">Competitive pricing with regular exclusive offers.</p>
                </div>
                <div class="col-md-3">
                    <div class="why-choose-icon mx-auto mb-3"><i class="fa-solid fa-bolt"></i></div>
                    <h6>Instant Access</h6>
                    <p class="text-muted small">Get your exam details immediately after purchase.</p>
                </div>
                <div class="col-md-3">
                    <div class="why-choose-icon mx-auto mb-3"><i class="fa-solid fa-headset"></i></div>
                    <h6>24/7 Support</h6>
                    <p class="text-muted small">Our support team is here whenever you need help.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="container py-5">
        <h3 class="section-title text-center">What Our Learners Say</h3>
        <p class="section-subtitle text-center">Real feedback from professionals who got certified with us.</p>
        <div class="row g-4">
            @foreach ([
                ['name' => 'Ayesha Khan', 'role' => 'Project Manager', 'text' => 'The PMP exam bundle was exactly what I needed. Clear pricing and instant access made the process seamless.'],
                ['name' => 'Daniel Osei', 'role' => 'Cloud Engineer', 'text' => 'Got my AWS certification through this platform. The offer pricing saved me a good amount too!'],
                ['name' => 'Priya Sharma', 'role' => 'QA Lead', 'text' => 'Simple checkout, no hassle. Highly recommend for anyone looking to get certified quickly.'],
            ] as $testimonial)
                <div class="col-md-4">
                    <div class="card testimonial-card p-4 h-100">
                        <i class="fa-solid fa-quote-left text-brand mb-3"></i>
                        <p class="text-muted small">{{ $testimonial['text'] }}</p>
                        <div class="mt-auto">
                            <h6 class="mb-0">{{ $testimonial['name'] }}</h6>
                            <span class="text-muted small">{{ $testimonial['role'] }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    @if ($faqs->isNotEmpty())
        <section class="bg-light py-5" id="faqs">
            <div class="container" style="max-width: 800px;">
                <h3 class="section-title text-center">Frequently Asked Questions</h3>
                <p class="section-subtitle text-center">Answers to common questions from our learners.</p>
                <div class="accordion faq-accordion" id="homeFaqAccordion">
                    @foreach ($faqs as $index => $faq)
                        <div class="accordion-item mb-2 border rounded">
                            <h2 class="accordion-header">
                                <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#homeFaq{{ $faq->id }}">
                                    {{ $faq->question }}
                                </button>
                            </h2>
                            <div id="homeFaq{{ $faq->id }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#homeFaqAccordion">
                                <div class="accordion-body text-muted small">{!! $faq->answer !!}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="container py-5" id="contact">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <h3 class="section-title">Get In Touch</h3>
                <p class="text-muted">Have questions about a certification or exam? Reach out to our team.</p>
                <ul class="list-unstyled">
                    @if ($setting->contact_email)<li class="mb-2"><i class="fa-solid fa-envelope text-brand me-2"></i>{{ $setting->contact_email }}</li>@endif
                    @if ($setting->contact_phone)<li class="mb-2"><i class="fa-solid fa-phone text-brand me-2"></i>{{ $setting->contact_phone }}</li>@endif
                    @if ($setting->address)<li class="mb-2"><i class="fa-solid fa-location-dot text-brand me-2"></i>{{ $setting->address }}</li>@endif
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm p-4">
                    <form onsubmit="return false;">
                        <div class="mb-3">
                            <input type="text" class="form-control" placeholder="Your Name">
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control" placeholder="Your Email">
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control" rows="4" placeholder="Your Message"></textarea>
                        </div>
                        <button type="submit" class="btn btn-brand w-100">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-frontend-layout>
