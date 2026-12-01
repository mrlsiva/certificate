<x-frontend-layout title="Login" :noindex="true">
    <section class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-sm p-4">
                    <h1 class="h4 mb-1">Log in</h1>
                    <p class="text-muted small mb-4">Log in to join the discussion on exam questions.</p>

                    <form action="{{ route('login.submit') }}" method="POST" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-check mb-3">
                            <input type="checkbox" name="remember" value="1" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        <button type="submit" class="btn btn-brand w-100">Log in</button>
                    </form>

                    <p class="small text-center mt-3 mb-0">
                        New here? <a href="{{ route('register') }}">Create an account</a>
                    </p>
                </div>
            </div>
        </div>
    </section>
</x-frontend-layout>
