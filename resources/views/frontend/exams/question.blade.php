@php
    $options = $question->lettered();
    $correct = $question->correctLetters();
    $hasOptions = $question->hasOptions();
    $explanation = $question->explanationText();
    $plainQuestion = trim(preg_replace('/\s+/u', ' ', $question->question));

    $seoTitle = Str::limit($plainQuestion, 62, '…').' | '.$exam->title.' Q'.$number;
    $seoDescription = 'Question '.$number.' of '.$total.' for '.$exam->title.': '.$plainQuestion
        .($hasOptions ? ' Correct answer: '.implode(', ', $correct).'.' : '');

    $mostVoted = array_key_first($distribution);
    $setting = \App\Models\Setting::current();

    // Google "Practice problems" (Quiz) structured data — needs options and an accepted answer.
    $quizSchema = null;
    if ($hasOptions) {
        $position = 0;
        $answers = [];
        foreach ($options as $letter => $text) {
            $answers[$letter] = ['@type' => 'Answer', 'position' => $position++, 'text' => $letter.'. '.$text];
        }
        $accepted = array_map(fn ($l) => $answers[$l] + ($explanation ? ['answerExplanation' => ['@type' => 'Comment', 'text' => $explanation]] : []), $correct);

        $quizSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Quiz',
            'name' => $exam->title.' practice question '.$number,
            'about' => ['@type' => 'Thing', 'name' => $exam->title],
            'educationalAlignment' => [[
                '@type' => 'AlignmentObject',
                'alignmentType' => 'educationalSubject',
                'targetName' => $exam->certificate->name,
            ]],
            'hasPart' => [[
                '@type' => 'Question',
                'eduQuestionType' => count($correct) > 1 ? 'Checkbox' : 'Multiple choice',
                'learningResourceType' => 'Practice problem',
                'text' => $plainQuestion,
                'suggestedAnswer' => array_values(array_diff_key($answers, array_flip($correct))),
                'acceptedAnswer' => count($accepted) === 1 ? $accepted[0] : $accepted,
            ]],
        ];
    }

    $breadcrumbs = [
        ['Home', route('home')],
        [$exam->certificate->name, route('certificates.show', $exam->certificate)],
        [$exam->title, route('exams.show', $exam)],
        ['Practice questions', route('exams.dumps', $exam)],
        ['Question '.$number, $question->url($exam)],
    ];
@endphp
<x-frontend-layout :title="$seoTitle" :description="$seoDescription" :canonical="$question->url($exam)" type="article">
    @push('structured-data')
        @if ($quizSchema)
            <script type="application/ld+json">{!! json_encode($quizSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
        @endif
        <script type="application/ld+json">{!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($breadcrumbs)->values()->map(fn ($b, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $b[0], 'item' => $b[1]])->all(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush

    <section class="quiz-hero py-4">
        <div class="container">
            <nav class="page-crumbs" aria-label="Breadcrumb">
                @foreach ($breadcrumbs as $i => [$label, $link])
                    @if ($i > 0)<i class="fa-solid fa-chevron-right"></i>@endif
                    @if ($loop->last)
                        <span aria-current="page">{{ $label }}</span>
                    @else
                        <a href="{{ $link }}">{{ $label }}</a>
                    @endif
                @endforeach
            </nav>
            <h1 class="quiz-title mt-2 mb-1">{{ $exam->title }} — Question {{ $number }}</h1>
            <p class="text-muted mb-0 small">Free practice question {{ $number }} of {{ $total }} with answer{{ $explanation ? ', explanation' : '' }} and community discussion.</p>
        </div>
    </section>

    <section class="container py-4 py-lg-5">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-8">
                <article class="quiz-card">
                    <div class="quiz-header">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="quiz-qno">Question {{ $number }}</span>
                                <span class="quiz-topic">{{ $question->topic ?: $exam->title }}</span>
                            </div>
                            <span class="quiz-count">{{ $number }} / {{ $total }}</span>
                        </div>
                    </div>

                    <div class="quiz-body">
                        <h2 class="quiz-question h6 fw-normal">{{ $question->question }}</h2>

                        @if ($hasOptions)
                            @if ($question->is_multiple)
                                <div class="quiz-choose">Choose {{ $question->requiredSelections() }} answers</div>
                            @endif
                            <ol class="quiz-options static-options" id="static-options">
                                @foreach ($options as $letter => $text)
                                    <li class="quiz-option is-locked {{ in_array($letter, $correct, true) ? 'is-answer' : '' }}">
                                        <span class="quiz-letter">{{ $letter }}</span>
                                        <span class="quiz-option-text">{{ $text }}</span>
                                        <span class="quiz-option-meta">
                                            @if ($mostVoted && str_contains($mostVoted, $letter) && in_array($letter, $correct, true))
                                                <span class="badge text-bg-success quiz-badge reveal-only">Most Voted</span>
                                            @endif
                                            @if (in_array($letter, $correct, true))
                                                <i class="fa-solid fa-circle-check text-success reveal-only" aria-hidden="true"></i>
                                            @endif
                                        </span>
                                    </li>
                                @endforeach
                            </ol>
                        @endif

                        <details class="answer-reveal" id="answer-reveal">
                            <summary class="btn btn-brand px-4">
                                <i class="fa-regular fa-eye me-1"></i> <span class="when-closed">Show answer</span><span class="when-open">Hide answer</span>
                            </summary>
                            <div class="quiz-panel">
                                @if ($hasOptions)
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                        <div>
                                            <span class="quiz-panel-label">Correct answer</span>
                                            @foreach ($correct as $letter)
                                                <span class="quiz-answer-chip">{{ $letter }}</span>
                                            @endforeach
                                        </div>
                                        <small class="text-muted">
                                            {{ $mostVoted ? 'Community vote currently supports Answer '.$mostVoted : 'No community votes yet' }}
                                        </small>
                                    </div>
                                    <ul class="list-unstyled mt-3 mb-0">
                                        @foreach ($correct as $letter)
                                            <li class="mb-1"><strong>{{ $letter }}.</strong> {{ $options[$letter] }}</li>
                                        @endforeach
                                    </ul>

                                    @if ($distribution)
                                        <div class="quiz-panel-label mt-3 mb-2">Community vote distribution</div>
                                        @foreach ($distribution as $key => $row)
                                            <div class="vote-row">
                                                <span class="vote-label">{{ $key }}</span>
                                                <div class="vote-track"><div class="vote-bar {{ $key === implode('', $correct) ? 'is-correct' : '' }}" style="width: {{ max($row['percent'], 2) }}%"></div></div>
                                                <span class="vote-pct">{{ $row['percent'] }}%</span>
                                            </div>
                                        @endforeach
                                    @endif
                                @endif

                                @if ($question->answer)
                                    <div class="quiz-explanation {{ $hasOptions ? '' : 'border-0 mt-0 pt-0' }}">
                                        <div class="quiz-panel-label mb-1"><i class="fa-regular fa-lightbulb me-1"></i>{{ $hasOptions ? 'Explanation' : 'Answer' }}</div>
                                        {!! $question->answer !!}
                                    </div>
                                @endif
                            </div>
                        </details>

                        <section class="mt-4" aria-labelledby="discussion-title">
                            <h2 id="discussion-title" class="quiz-panel-label mb-2">Discussion ({{ $comments->count() }})</h2>
                            @forelse ($comments as $comment)
                                <div class="quiz-comment">
                                    <div class="d-flex flex-wrap gap-2 align-items-center mb-1">
                                        <span class="quiz-avatar">{{ Str::upper(Str::substr($comment->customer?->name ?? '?', 0, 1)) }}</span>
                                        <strong class="small">{{ $comment->customer?->name ?? 'User' }}</strong>
                                        @if ($comment->selected_option)
                                            <span class="badge text-bg-light border">Selected Answer: {{ $comment->selected_option }}</span>
                                        @endif
                                        <small class="text-muted ms-auto">{{ $comment->created_at?->diffForHumans() }}</small>
                                    </div>
                                    <div class="small quiz-comment-body">{{ $comment->body }}</div>
                                </div>
                            @empty
                                <p class="small text-muted">No comments yet.</p>
                            @endforelse
                            <a href="{{ route('exams.dumps', $exam) }}" class="small">Answer questions and join the discussion <i class="fa-solid fa-arrow-right ms-1"></i></a>
                        </section>
                    </div>

                    <nav class="quiz-footer" aria-label="Question navigation">
                        @if ($previous)
                            <a href="{{ $previous->url($exam) }}" class="btn btn-light border" rel="prev"><i class="fa-solid fa-chevron-left me-1"></i> Question {{ $number - 1 }}</a>
                        @else
                            <span></span>
                        @endif
                        <a href="{{ route('exams.dumps', $exam) }}" class="quiz-score text-decoration-none">All {{ $total }} questions</a>
                        @if ($next)
                            <a href="{{ $next->url($exam) }}" class="btn btn-brand" rel="next">Question {{ $number + 1 }} <i class="fa-solid fa-chevron-right ms-1"></i></a>
                        @else
                            <span></span>
                        @endif
                    </nav>
                </article>
            </div>

            <aside class="col-lg-4">
                <div class="price-panel">
                    <div class="price-panel-label">Ready for the real exam?</div>
                    <div class="fw-bold fs-5 mt-1 mb-2">{{ $exam->title }}</div>
                    <div class="d-flex align-items-baseline flex-wrap gap-2 mb-1">
                        <span class="price-panel-amount fs-2">@inr($exam->discounted_price)</span>
                        @if ($exam->savingsPercent() > 0)<span class="price-actual">@inr($exam->actual_price)</span>@endif
                    </div>
                    @if ($exam->savingsPercent() > 0)
                        <div class="price-panel-save"><i class="fa-solid fa-tag me-1"></i>Save {{ $exam->savingsPercent() }}% on your exam voucher</div>
                    @endif
                    <a href="{{ route('exams.show', $exam) }}" class="btn btn-brand w-100 mt-3">Get your voucher <i class="fa-solid fa-arrow-right ms-1"></i></a>
                    <a href="{{ route('exams.dumps', $exam) }}" class="btn btn-outline-primary w-100 mt-2">
                        <i class="fa-regular fa-file-lines me-1"></i> Practice all {{ $total }} questions
                    </a>
                </div>
            </aside>
        </div>
    </section>

    @push('scripts')
    <script>
        // When the answer is revealed, highlight the correct option(s) in the list.
        (function () {
            var reveal = document.getElementById('answer-reveal');
            var list = document.getElementById('static-options');
            if (!reveal || !list) return;
            reveal.addEventListener('toggle', function () { list.classList.toggle('is-revealed', reveal.open); });
        })();
    </script>
    @endpush
</x-frontend-layout>
