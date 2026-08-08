<x-frontend-layout title="Checkout">
    <section class="container py-5">
        <h1 class="section-title mb-4">Checkout</h1>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm p-4">
                    <h5 class="mb-3">Customer Information</h5>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('checkout.store', $exam) }}" method="POST" novalidate>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" name="phone" class="form-control" value="{{ old('phone') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Country <span class="text-danger">*</span></label>
                                <input type="text" name="country" class="form-control" value="{{ old('country') }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Coupon Code (Optional)</label>
                                <input type="text" name="coupon_code" class="form-control" value="{{ old('coupon_code') }}" placeholder="Enter coupon code">
                            </div>
                        </div>

                        <hr class="my-4">

                        <h6 class="mb-3">Payment</h6>
                        <div class="alert alert-secondary small">
                            <i class="fa-solid fa-circle-info me-2"></i>
                            Payment gateway integration is coming soon. Your order will be confirmed instantly for demo purposes.
                        </div>

                        <button type="submit" class="btn btn-brand btn-lg w-100 mt-3">
                            <i class="fa-solid fa-lock me-2"></i>Confirm &amp; Place Order
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm p-4 checkout-summary">
                    <h5 class="mb-3">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Certificate</span>
                        <span>{{ $exam->certificate->name }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Exam</span>
                        <span>{{ $exam->title }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Actual Price</span>
                        <span>${{ number_format((float) $exam->actual_price, 2) }}</span>
                    </div>
                    @if ((float) $exam->discounted_price < (float) $exam->actual_price)
                        <div class="d-flex justify-content-between mb-2 text-danger">
                            <span>Discount</span>
                            <span>-${{ number_format((float) $exam->actual_price - (float) $exam->discounted_price, 2) }}</span>
                        </div>
                    @endif
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total</span>
                        <span>${{ number_format((float) $exam->discounted_price, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-frontend-layout>
