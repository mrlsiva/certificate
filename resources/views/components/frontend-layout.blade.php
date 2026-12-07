@props([
    'title' => null,
    'description' => null,
    'canonical' => null,   // defaults to the current URL without query string
    'image' => null,       // social share image; defaults to the brand icon
    'type' => 'website',   // og:type
    'noindex' => false,    // keep private/utility pages (search, checkout, login) out of Google
])
@php
    $setting = \App\Models\Setting::current();
    $pageTitle = $title ? $title.' · '.$setting->site_name : $setting->site_name;
    $pageDescription = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(
        $description ?: 'Discounted IT certification exam vouchers, free practice questions and booking guidance on '.$setting->site_name.'.'
    ))), 160);
    $canonicalUrl = $canonical ?: url()->current();
    $shareImage = $image ?: asset('assets/img/icon-512.png');
    // A logo uploaded in Admin > Settings wins; otherwise use the bundled brand logo.
    $logoUrl = $setting->site_logo ? asset('storage/'.$setting->site_logo) : asset('assets/img/logo-header.png');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle }}</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/img/favicon-32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/apple-touch-icon.png') }}">
    <meta name="theme-color" content="#4338ca">
    <meta name="description" content="{{ $pageDescription }}">
    @if ($noindex)
        <meta name="robots" content="noindex, follow">
    @else
        <link rel="canonical" href="{{ $canonicalUrl }}">
    @endif

    {{-- Link previews (WhatsApp, LinkedIn, Facebook, X) --}}
    <meta property="og:site_name" content="{{ $setting->site_name }}">
    <meta property="og:type" content="{{ $type }}">
    <meta property="og:title" content="{{ $title ?: $setting->site_name }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $shareImage }}">
    <meta property="og:locale" content="en_IN">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $title ?: $setting->site_name }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $shareImage }}">

    {{-- Site-wide structured data --}}
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => $setting->site_name,
        'url' => url('/'),
        'logo' => asset('assets/img/icon-512.png'),
    ] + array_filter([
        'email' => $setting->contact_email,
        'telephone' => $setting->contact_phone,
        'sameAs' => array_values(array_filter([$setting->facebook_url, $setting->twitter_url, $setting->linkedin_url, $setting->instagram_url])) ?: null,
    ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @stack('structured-data')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/frontend.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="{{ request()->routeIs('exams.show') ? 'has-buy-bar' : '' }}">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top py-3">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ $logoUrl }}" alt="{{ $setting->site_name }}" class="site-logo" width="182" height="44">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('certificates.index') }}">Certificates</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('exams.index') }}">Vouchers</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('trainings.*') ? 'active' : '' }}" href="{{ route('trainings.index') }}" @if (request()->routeIs('trainings.*')) aria-current="page" @endif>IT Training<span class="nav-new-badge" aria-label="new">New</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#faqs">FAQs</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#contact">Contact</a></li>
                    @auth('customer')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-user me-1"></i>{{ auth('customer')->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item"><i class="fa-solid fa-right-from-bracket me-2"></i>Log out</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Log in</a></li>
                    @endauth
                </ul>
                <form action="{{ route('search.index') }}" method="GET" class="d-flex ms-lg-3 mt-3 mt-lg-0">
                    <input type="search" name="q" class="form-control form-control-sm me-2" placeholder="Search certificates or exams..." value="{{ request('q') }}" style="min-width: 220px;">
                    <button type="submit" class="btn btn-sm btn-brand"><i class="fa-solid fa-magnifying-glass"></i></button>
                </form>
            </div>
        </div>
    </nav>

    {{ $slot }}

    <div class="modal fade" id="examViewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content exam-view-modal">
                <div class="modal-header">
                    <h5 class="modal-title">What would you like to view?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <label class="exam-view-option">
                        <input type="radio" name="examViewOption" value="details" checked>
                        <span class="exam-view-option-body">
                            <i class="fa-solid fa-ticket"></i>
                            <span>
                                <strong>Vouchers</strong>
                                <small class="d-block text-muted">Buy exam voucher at a discounted price</small>
                            </span>
                        </span>
                    </label>
                    <label class="exam-view-option">
                        <input type="radio" name="examViewOption" value="dumps">
                        <span class="exam-view-option-body">
                            <i class="fa-solid fa-file-lines"></i>
                            <span>
                                <strong>Dumps</strong>
                                <small class="d-block text-muted">Question &amp; Answer practice set</small>
                            </span>
                        </span>
                    </label>
                    <label class="exam-view-option">
                        <input type="radio" name="examViewOption" value="guide">
                        <span class="exam-view-option-body">
                            <i class="fa-brands fa-whatsapp"></i>
                            <span>
                                <strong>Guide</strong>
                                <small class="d-block text-muted">How it works &amp; WhatsApp support</small>
                            </span>
                        </span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <footer class="site-footer pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <img src="{{ asset('assets/img/logo-white.png') }}" alt="{{ $setting->site_name }}" class="site-logo-footer" width="182" height="44" loading="lazy">
                    <p class="small mt-3">Your trusted partner for IT certification vouchers and hands-on IT training. Learn, get certified, and advance your career.</p>
                    <div class="d-flex gap-3 fs-5">
                        @if ($setting->facebook_url)<a href="{{ $setting->facebook_url }}" target="_blank"><i class="fa-brands fa-facebook"></i></a>@endif
                        @if ($setting->twitter_url)<a href="{{ $setting->twitter_url }}" target="_blank"><i class="fa-brands fa-twitter"></i></a>@endif
                        @if ($setting->linkedin_url)<a href="{{ $setting->linkedin_url }}" target="_blank"><i class="fa-brands fa-linkedin"></i></a>@endif
                        @if ($setting->instagram_url)<a href="{{ $setting->instagram_url }}" target="_blank"><i class="fa-brands fa-instagram"></i></a>@endif
                    </div>
                </div>
                <div class="col-lg-2 col-6">
                    <h6 class="text-white mb-3">Quick Links</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="{{ route('home') }}">Home</a></li>
                        <li class="mb-2"><a href="{{ route('certificates.index') }}">Certificates</a></li>
                        <li class="mb-2"><a href="{{ route('exams.index') }}">Vouchers</a></li>
                        <li class="mb-2"><a href="{{ route('trainings.index') }}">IT Training</a></li>
                        <li class="mb-2"><a href="{{ route('search.index') }}">Search</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-6">
                    <h6 class="text-white mb-3">Contact Us</h6>
                    <ul class="list-unstyled small">
                        @if ($setting->contact_email)<li class="mb-2"><i class="fa-solid fa-envelope me-2"></i>{{ $setting->contact_email }}</li>@endif
                        @if ($setting->contact_phone)<li class="mb-2"><i class="fa-solid fa-phone me-2"></i>{{ $setting->contact_phone }}</li>@endif
                        @if ($setting->address)<li class="mb-2"><i class="fa-solid fa-location-dot me-2"></i>{{ $setting->address }}</li>@endif
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="text-white mb-3">Newsletter</h6>
                    <p class="small">Get the latest certification offers straight to your inbox.</p>
                    <form class="d-flex" onsubmit="return false;">
                        <input type="email" class="form-control form-control-sm me-2" placeholder="Your email">
                        <button class="btn btn-sm btn-brand">Join</button>
                    </form>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <p class="small text-center mb-0">&copy; {{ date('Y') }} {{ $setting->site_name }}. All rights reserved.</p>
        </div>
    </footer>

    @if ($setting->whatsapp_number)
        <a href="https://wa.me/{{ preg_replace('/\D/', '', $setting->whatsapp_number) }}" target="_blank" rel="noopener"
            class="whatsapp-float" aria-label="Chat with us on WhatsApp" title="Chat with us on WhatsApp">
            <i class="fa-brands fa-whatsapp"></i>
        </a>
    @endif

    <script>
        window.flashMessages = [
            @if (session('success')) { type: 'success', text: @json(session('success')) }, @endif
            @if (session('error')) { type: 'error', text: @json(session('error')) }, @endif
        ];
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/js/frontend.js') }}"></script>
    <script>
        (function () {
            var examViewModal = document.getElementById('examViewModal');
            if (!examViewModal) return;

            var radios = examViewModal.querySelectorAll('input[name="examViewOption"]');

            examViewModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                if (!button) return;
                examViewModal.dataset.detailsUrl = button.getAttribute('data-details-url') || '';
                examViewModal.dataset.dumpsUrl = button.getAttribute('data-dumps-url') || '';
                examViewModal.dataset.guideUrl = button.getAttribute('data-guide-url') || '';
                radios.forEach(function (radio) {
                    radio.checked = radio.value === 'details';
                });
            });

            radios.forEach(function (radio) {
                radio.addEventListener('click', function () {
                    var urls = {
                        details: examViewModal.dataset.detailsUrl,
                        dumps: examViewModal.dataset.dumpsUrl,
                        guide: examViewModal.dataset.guideUrl,
                    };
                    var target = urls[this.value];
                    if (target) window.location.href = target;
                });
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
