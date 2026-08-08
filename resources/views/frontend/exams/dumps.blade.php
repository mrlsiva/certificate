<x-frontend-layout :title="$exam->title.' - Dumps'" :description="$exam->short_description">
    <section class="bg-light py-5">
        <div class="container">
            <a href="{{ route('exams.show', $exam) }}" class="badge bg-white text-dark border mb-3 d-inline-block">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to {{ $exam->title }}
            </a>
            <h1 class="section-title mb-2">{{ $exam->title }} Dumps</h1>
            <p class="text-muted mb-0">Question &amp; Answers to help you prepare for this exam.</p>
        </div>
    </section>

    <section class="container py-5">
        @if ($exam->questions->isEmpty())
            <p class="text-muted">No questions have been added for this exam yet.</p>
        @else
            <div class="qa-list">
                @foreach ($exam->questions as $index => $question)
                    <div class="qa-card qa-card-{{ $index % 4 }}">
                        <div class="qa-card-inner">
                            <span class="qa-number">Q{{ $index + 1 }}</span>
                            <h5 class="qa-question">{{ $question->question }}</h5>
                            <div class="qa-answer">{!! $question->answer !!}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</x-frontend-layout>
