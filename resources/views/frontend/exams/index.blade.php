<x-frontend-layout title="Exam Vouchers" description="Browse all exam vouchers available on our marketplace.">
    <section class="bg-light py-5">
        <div class="container">
            <h1 class="section-title mb-1">Exam Vouchers</h1>
            <p class="section-subtitle mb-4">Pick your exam voucher and save on your certification.</p>

            <form action="{{ route('exams.index') }}" method="GET" class="row g-2">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control" placeholder="Search exams..." value="{{ $search }}">
                </div>
                <div class="col-md-3">
                    <select name="sort" class="form-select" onchange="this.form.submit()">
                        <option value="popular" {{ $sort === 'popular' ? 'selected' : '' }}>Sort: Popular</option>
                        <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Sort: Newest</option>
                        <option value="price_low" {{ $sort === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ $sort === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-brand w-100"><i class="fa-solid fa-magnifying-glass"></i></button>
                </div>
            </form>
        </div>
    </section>

    <section class="container">
        <div class="row g-4">
            @forelse ($exams as $exam)
                <div class="col-md-6 col-lg-3">
                    <x-exam-card :exam="$exam" :index="$loop->index" />
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    No exams found @if($search) for "{{ $search }}" @endif.
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $exams->links('pagination::bootstrap-5') }}
        </div>
    </section>
</x-frontend-layout>
