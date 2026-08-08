<x-admin-guest-layout title="Forgot Password">
    <p class="text-muted small">Enter your email and we'll send you a password reset link.</p>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.password.email') }}" novalidate>
        @csrf
        <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
        </div>
        <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
        <div class="text-center mt-3">
            <a href="{{ route('admin.login') }}" class="small text-decoration-none">Back to login</a>
        </div>
    </form>
</x-admin-guest-layout>
