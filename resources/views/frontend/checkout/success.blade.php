<x-frontend-layout title="Order Confirmed">
    <section class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm p-5 text-center">
                    <i class="fa-solid fa-circle-check text-success" style="font-size: 4rem;"></i>
                    <h3 class="mt-3">Order Confirmed!</h3>
                    <p class="text-muted">Thank you, {{ $order->customer->name }}. Your order has been placed successfully.</p>

                    <div class="text-start mt-4 border rounded p-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Order Number</span>
                            <span class="fw-semibold">{{ $order->order_number }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Certificate</span>
                            <span>{{ $order->certificate->name }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Exam</span>
                            <span>{{ $order->exam->title }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Status</span>
                            <x-order-status-badge :status="$order->status" />
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold fs-5">
                            <span>Total Paid</span>
                            <span>${{ number_format((float) $order->amount, 2) }}</span>
                        </div>
                    </div>

                    <div class="d-flex gap-2 justify-content-center mt-4">
                        <a href="{{ route('home') }}" class="btn btn-outline-primary">Back to Home</a>
                        <a href="{{ route('certificates.index') }}" class="btn btn-brand">Browse More Certificates</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-frontend-layout>
