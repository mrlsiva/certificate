<x-frontend-layout title="Search Results" :noindex="true">
    <section class="bg-light py-5">
        <div class="container">
            <h1 class="section-title mb-3">Search Results</h1>
            <form action="{{ route('search.index') }}" method="GET" class="d-flex" style="max-width: 500px;">
                <input type="text" name="q" class="form-control me-2" placeholder="Search certificates or exams..." value="{{ $keyword }}">
                <button type="submit" class="btn btn-brand"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
        </div>
    </section>

    <section class="container py-5">
        @if ($keyword === '')
            <p class="text-muted">Enter a keyword above to search certificates and exams.</p>
        @else
            <h4 class="mb-3">Certificates ({{ $certificates->count() }})</h4>
            <div class="row g-4 mb-5">
                @forelse ($certificates as $certificate)
                    <div class="col-6 col-md-4 col-lg-3">
                        <x-certificate-card :certificate="$certificate" />
                    </div>
                @empty
                    <p class="text-muted">No certificates matched "{{ $keyword }}".</p>
                @endforelse
            </div>

            <h4 class="mb-3">Exams ({{ $exams->count() }})</h4>
            <div class="row g-4">
                @forelse ($exams as $exam)
                    <div class="col-md-6 col-lg-4">
                        <x-exam-card :exam="$exam" :index="$loop->index" />
                    </div>
                @empty
                    <p class="text-muted">No exams matched "{{ $keyword }}".</p>
                @endforelse
            </div>
        @endif
    </section>
</x-frontend-layout>
