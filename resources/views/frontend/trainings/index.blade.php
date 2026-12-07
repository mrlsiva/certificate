@php
    $setting = \App\Models\Setting::current();
    $whatsappUrl = $setting->whatsapp_number ? 'https://wa.me/'.preg_replace('/\D/', '', $setting->whatsapp_number) : null;
    $filtered = $search !== '' || $category !== '' || $mode !== '';
@endphp
<x-frontend-layout title="IT Training Courses" description="Instructor-led IT training in cloud, networking, security and more. Online and classroom batches with hands-on labs and certification guidance.">
    <section class="cert-hero tr-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="cert-hero-crumbs">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li aria-current="page">IT Training</li>
                </ol>
            </nav>

            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="cert-hero-offer"><i class="fa-solid fa-chalkboard-user me-1" aria-hidden="true"></i>New: IT Training</span>
                    <h1 class="cert-hero-title">Get trained. Get certified. Get hired.</h1>
                    <p class="cert-hero-desc">Instructor-led IT courses with hands-on labs, real-world projects and guidance right up to your certification exam &mdash; online or in the classroom.</p>
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <a href="#courses" class="btn btn-light fw-semibold px-4">Browse Courses</a>
                        <a href="#enquire" class="btn btn-outline-light fw-semibold px-4">Request a Callback</a>
                    </div>
                </div>
            </div>

            <div class="cert-hero-stats">
                <div class="cert-hero-stat">
                    <i class="fa-solid fa-user-tie" aria-hidden="true"></i>
                    <div><strong>Expert trainers</strong><span>Certified, industry practitioners</span></div>
                </div>
                <div class="cert-hero-stat">
                    <i class="fa-solid fa-flask" aria-hidden="true"></i>
                    <div><strong>Hands-on labs</strong><span>Practice on real environments</span></div>
                </div>
                <div class="cert-hero-stat">
                    <i class="fa-solid fa-laptop-house" aria-hidden="true"></i>
                    <div><strong>Flexible batches</strong><span>Online, classroom or both</span></div>
                </div>
                <div class="cert-hero-stat">
                    <i class="fa-solid fa-ticket" aria-hidden="true"></i>
                    <div><strong>Exam ready</strong><span>Voucher &amp; booking support</span></div>
                </div>
            </div>
        </div>
    </section>

    <section class="container py-5" id="courses">
        <div class="section-head mb-4">
            <div>
                <h2 class="section-title">Our training courses</h2>
                <p class="section-subtitle mb-0">Pick a course to see the syllabus, schedule and fees.</p>
            </div>
        </div>

        <form action="{{ route('trainings.index') }}#courses" method="GET" class="tr-filters row g-2 mb-4" role="search">
            <div class="col-md-5">
                <input type="search" name="search" class="form-control" placeholder="Search courses…" value="{{ $search }}" aria-label="Search courses">
            </div>
            <div class="col-6 col-md-3">
                <select name="category" class="form-select" aria-label="Category" onchange="this.form.submit()">
                    <option value="">All categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" {{ $category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <select name="mode" class="form-select" aria-label="Training mode" onchange="this.form.submit()">
                    <option value="">Any mode</option>
                    @foreach (\App\Models\Training::MODES as $value => $label)
                        <option value="{{ $value }}" {{ $mode === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-brand w-100" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
        </form>

        <div class="row g-4">
            @forelse ($trainings as $training)
                <div class="col-md-6 col-lg-4">
                    <x-training-card :training="$training" />
                </div>
            @empty
                <div class="col-12">
                    <div class="cert-empty">
                        <i class="fa-regular fa-calendar-plus" aria-hidden="true"></i>
                        <p class="mb-0">
                            @if ($filtered)
                                No courses match your filters. <a href="{{ route('trainings.index') }}#courses">Clear filters</a> or tell us what you're looking for below.
                            @else
                                New batches are being scheduled. Send us an enquiry below and we'll share the upcoming course calendar.
                            @endif
                        </p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $trainings->fragment('courses')->links('pagination::bootstrap-5') }}
        </div>
    </section>

    <section class="bg-light py-5">
        <div class="container">
            <h2 class="section-title text-center">How our training works</h2>
            <p class="section-subtitle text-center">From your first class to your certificate.</p>
            <div class="row g-4">
                @foreach ([
                    ['fa-comments', 'Talk to an advisor', 'Tell us your background and goals. We recommend the right course and batch.'],
                    ['fa-chalkboard-user', 'Learn live', 'Attend instructor-led sessions with recordings, notes and doubt-clearing.'],
                    ['fa-flask', 'Practise hands-on', 'Work through labs and projects that mirror real job tasks.'],
                    ['fa-award', 'Get certified', 'Take mock tests, buy your voucher at a discount and book your exam with our help.'],
                ] as $i => [$icon, $title, $text])
                    <div class="col-sm-6 col-lg-3">
                        <div class="tr-step">
                            <span class="tr-step-num">{{ $i + 1 }}</span>
                            <i class="fa-solid {{ $icon }} tr-step-icon" aria-hidden="true"></i>
                            <h3 class="tr-step-title">{{ $title }}</h3>
                            <p class="tr-step-text">{{ $text }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="container py-5" id="enquire">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-5">
                <h2 class="section-title">Request a callback</h2>
                <p class="section-subtitle">Share your details and our training team will get in touch with batch dates, fees and a free counselling session.</p>
                <ul class="cert-side-list">
                    <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Weekday and weekend batches</li>
                    <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Corporate and group training on request</li>
                    <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Discounted exam vouchers for our learners</li>
                </ul>
                @if ($whatsappUrl)
                    <a href="{{ $whatsappUrl }}?text={{ rawurlencode('Hi, I would like to know more about your IT training courses.') }}" target="_blank" rel="noopener" class="btn btn-whatsapp">
                        <i class="fa-brands fa-whatsapp me-2"></i>Chat on WhatsApp
                    </a>
                @endif
            </div>
            <div class="col-lg-7">
                <div class="cert-side-card">
                    @include('frontend.trainings.partials.enquiry-form')
                </div>
            </div>
        </div>
    </section>
</x-frontend-layout>
