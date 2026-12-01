<x-frontend-layout title="Guide" description="Get help and guidance from our support team.">
    <section class="bg-light py-5">
        <div class="container">
            <h1 class="section-title mb-2">Guide</h1>
            <p class="text-muted mb-0">Everything you need to know before you get started.</p>
        </div>
    </section>

    <section class="container py-5">
        <div class="row g-4">
            <div class="col-lg-8">
                <h4 class="mb-3">How it works</h4>
                <ol class="text-muted">
                    <li class="mb-2">Search by exam code or browse by vendor to find the exam that matches your goal.</li>
                    <li class="mb-2">Check the exam details and terms, and try the free practice questions where available.</li>
                    <li class="mb-2">Buy your voucher at the discounted price. It is sent to you after payment confirmation.</li>
                    <li class="mb-2">Use your voucher to book the exam with the vendor. We guide you through scheduling if you need help.</li>
                </ol>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-4 whatsapp-card">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="whatsapp-icon"><i class="fa-brands fa-whatsapp"></i></span>
                        <div>
                            <h6 class="mb-0">Need help?</h6>
                            <small class="text-muted">Chat with us on WhatsApp</small>
                        </div>
                    </div>
                    @if ($setting->whatsapp_number)
                        <p class="text-muted small mb-3">
                            Our support team is available to answer your questions about exams, dumps, and orders.
                        </p>
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $setting->whatsapp_number) }}" target="_blank" rel="noopener" class="btn btn-brand w-100">
                            <i class="fa-brands fa-whatsapp me-2"></i> Chat on WhatsApp
                        </a>
                    @else
                        <p class="text-muted small mb-0">WhatsApp support is not available right now.</p>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-frontend-layout>
