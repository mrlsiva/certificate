<x-frontend-layout title="All Certificates" description="Browse all professional certifications available on our marketplace.">
    <section class="bg-light py-5">
        <div class="container">
            <h1 class="section-title mb-1">All Certificates</h1>
            <p class="section-subtitle mb-4">Find the right certification to advance your career.</p>

            <form action="{{ route('certificates.index') }}" method="GET" class="row g-2">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control" placeholder="Search certificates..." value="{{ $search }}">
                </div>
                <div class="col-md-3">
                    <select name="sort" class="form-select" onchange="this.form.submit()">
                        <option value="popular" {{ $sort === 'popular' ? 'selected' : '' }}>Sort: Popular</option>
                        <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Sort: Newest</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-brand w-100"><i class="fa-solid fa-magnifying-glass"></i></button>
                </div>
            </form>
        </div>
    </section>

    <section class="container py-5">
        <div class="row g-4">
            @forelse ($certificates as $certificate)
                <div class="col-6 col-md-4 col-lg-3">
                    <x-certificate-card :certificate="$certificate" />
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    No certificates found @if($search) for "{{ $search }}" @endif.
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $certificates->links('pagination::bootstrap-5') }}
        </div>
    </section>
</x-frontend-layout>
