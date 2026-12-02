@php
    $count = $questions->count();
    $dumpsTitle = $exam->title.' Practice Questions & Answers'.($count ? ' ('.$count.')' : '');
    $dumpsDescription = $count
        ? 'Free '.$exam->title.' practice questions with answers, explanations and community votes. Try all '.$count.' questions online, then get your exam voucher at a discount.'
        : $exam->short_description;
@endphp
<x-frontend-layout :title="$dumpsTitle" :description="$dumpsDescription">
    @push('structured-data')
        <script type="application/ld+json">{!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $exam->certificate->name, 'item' => route('certificates.show', $exam->certificate)],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $exam->title, 'item' => route('exams.show', $exam)],
                ['@type' => 'ListItem', 'position' => 4, 'name' => 'Practice questions', 'item' => route('exams.dumps', $exam)],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush
    <section class="quiz-hero py-4">
        <div class="container">
            <a href="{{ route('exams.show', $exam) }}" class="quiz-back">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to exam details
            </a>
            <h1 class="quiz-title mt-2 mb-1">{{ $exam->title }}</h1>
            <p class="text-muted mb-0 small">Practice questions &middot; {{ $questions->count() }} questions &middot; shuffled every visit</p>
        </div>
    </section>

    <section class="container py-4 py-lg-5">
        @if ($questions->isEmpty())
            <div class="quiz-empty">
                <i class="fa-regular fa-folder-open"></i>
                <p class="mb-0">No questions have been added for this exam yet.</p>
            </div>
        @else
            <div class="row justify-content-center">
                <div class="col-xl-10">
                    <div class="quiz-card" id="quiz">
                        <div class="quiz-header">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="quiz-qno">Question <span data-q-number>1</span></span>
                                    <span class="quiz-topic" data-q-topic></span>
                                </div>
                                <span class="quiz-count"><span data-q-number>1</span> / {{ $questions->count() }}</span>
                            </div>
                            <div class="quiz-progress" role="progressbar" aria-label="Progress">
                                <div class="quiz-progress-bar" data-progress></div>
                            </div>
                        </div>

                        <div class="quiz-body">
                            <div class="quiz-question" data-q-text></div>

                            <div class="quiz-choose" data-choose-hint hidden></div>
                            <fieldset class="quiz-options" data-q-options>
                                <legend class="visually-hidden">Answer options</legend>
                            </fieldset>

                            <div class="quiz-feedback" data-feedback hidden></div>

                            <div class="quiz-actions">
                                <button type="button" class="btn btn-brand px-4" data-submit disabled>
                                    <i class="fa-solid fa-check me-1"></i> Submit Answer
                                </button>
                                <button type="button" class="btn btn-outline-secondary" data-toggle-solution>
                                    <i class="fa-regular fa-eye me-1"></i> <span>Show Solution</span>
                                </button>
                                <button type="button" class="btn btn-outline-secondary" data-toggle-discussion>
                                    <i class="fa-regular fa-comments me-1"></i> Discussion
                                    <span class="badge rounded-pill text-bg-secondary ms-1" data-comments-count>0</span>
                                </button>
                            </div>

                            <div class="quiz-panel" data-solution hidden>
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2" data-correct-row>
                                    <div>
                                        <span class="quiz-panel-label">Correct answer</span>
                                        <span data-correct></span>
                                    </div>
                                    <small class="text-muted" data-vote-summary></small>
                                </div>
                                <div data-distribution-wrap>
                                    <div class="quiz-panel-label mt-3 mb-2">Community vote distribution</div>
                                    <div data-distribution></div>
                                </div>
                                <div class="quiz-explanation" data-explanation hidden></div>
                            </div>

                            <div class="quiz-panel" data-discussion hidden>
                                <div class="quiz-panel-label mb-2">Discussion</div>
                                @auth('customer')
                                    <form data-comment-form class="mb-3">
                                        <label class="visually-hidden" for="comment-body">Add a comment</label>
                                        <textarea id="comment-body" name="body" class="form-control" rows="3" maxlength="2000" required placeholder="Share your reasoning..."></textarea>
                                        <div class="d-flex justify-content-between align-items-center mt-2">
                                            <small class="text-muted" data-comment-vote></small>
                                            <button type="submit" class="btn btn-sm btn-brand">Post comment</button>
                                        </div>
                                    </form>
                                @else
                                    <div class="quiz-login-hint">
                                        <i class="fa-regular fa-user me-2"></i>
                                        <a href="{{ route('login', ['redirect' => request()->getRequestUri()]) }}">Log in</a>
                                        or <a href="{{ route('register') }}">create an account</a> to join the discussion.
                                    </div>
                                @endauth
                                <div data-comments></div>
                            </div>
                        </div>

                        <div class="quiz-footer">
                            <button type="button" class="btn btn-light border" data-prev>
                                <i class="fa-solid fa-chevron-left me-1"></i> Previous
                            </button>
                            <span class="quiz-score" data-score></span>
                            <button type="button" class="btn btn-brand" data-next></button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </section>

    @if ($questionIndex->isNotEmpty())
        {{-- Crawlable list of every question page (fixed order), useful for visitors too --}}
        <section class="container pb-5">
            <div class="row justify-content-center">
                <div class="col-xl-10">
                    <h2 class="section-title fs-4 mb-1">All {{ $questionIndex->count() }} {{ $exam->title }} practice questions</h2>
                    <p class="section-subtitle mb-3">Open any question to see its answer, explanation and discussion.</p>
                    <ol class="question-index">
                        @foreach ($questionIndex as $item)
                            <li><a href="{{ $item['url'] }}">{{ $item['text'] }}</a></li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </section>
    @endif

    @if ($questions->isNotEmpty())
        @push('scripts')
        <script>
        (function () {
            var questions = @json($questions);
            var defaultTopic = @json($exam->title);
            var csrf = document.querySelector('meta[name="csrf-token"]').content;
            var root = document.getElementById('quiz');
            var $ = function (sel) { return root.querySelector('[' + sel + ']'); };
            // Per question id: { pick, selected, result, solutionOpen, discussionOpen, comments, pending }
            var state = {};
            var index = 0;

            function api(url, options) {
                options = options || {};
                options.headers = Object.assign({
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest'
                }, options.headers || {});
                return fetch(url, options).then(function (res) {
                    return res.json().catch(function () { return {}; }).then(function (body) {
                        if (!res.ok) { var err = new Error(body.message || 'Request failed'); err.status = res.status; throw err; }
                        return body;
                    });
                });
            }

            function el(tag, cls, text) {
                var node = document.createElement(tag);
                if (cls) node.className = cls;
                if (text != null) node.textContent = text;
                return node;
            }

            function icon(cls) { var i = el('i', cls); i.setAttribute('aria-hidden', 'true'); return i; }

            function current() { return questions[index]; }
            function st(q) { return state[q.id] || (state[q.id] = {}); }

            function render() {
                var q = current();

                root.querySelectorAll('[data-q-number]').forEach(function (n) { n.textContent = index + 1; });
                $('data-progress').style.width = ((index + 1) / questions.length * 100) + '%';
                $('data-q-topic').textContent = q.topic || defaultTopic;
                $('data-q-text').textContent = q.question;
                $('data-comments-count').textContent = q.comments_count;

                renderOptions();
                renderFeedback();
                renderSolution();
                renderDiscussion();

                $('data-prev').disabled = index === 0;
                $('data-next').disabled = !canAdvance(q);
                $('data-next').title = canAdvance(q) ? '' : 'Choose and submit an answer to continue';
                $('data-next').innerHTML = index === questions.length - 1
                    ? 'Start Over <i class="fa-solid fa-rotate-right ms-1"></i>'
                    : 'Next <i class="fa-solid fa-chevron-right ms-1"></i>';
                renderScore();
            }

            var NUMBER_WORDS = ['zero', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight'];

            // Questions with options must be answered (chosen + submitted) before moving on.
            function canAdvance(q) { return !q.has_options || !!st(q).selected; }

            function picks(s) { return s.selected || s.pick || []; }
            function listText(arr) { return arr.length ? arr.join(', ') : '-'; }

            function renderOptions() {
                var q = current(), s = st(q), box = $('data-q-options'), submit = $('data-submit');
                box.querySelectorAll('.quiz-option').forEach(function (n) { n.remove(); });

                var hint = $('data-choose-hint');
                hint.hidden = !q.has_options;
                box.hidden = !q.has_options;
                submit.hidden = !q.has_options;
                if (!q.has_options) return;

                hint.textContent = q.multiple
                    ? 'Choose ' + (NUMBER_WORDS[q.required] || q.required) + ' answers'
                    : 'Choose one answer';

                var r = s.result, locked = !!r, chosen = picks(s);
                var correct = r ? (r.correct_options || []) : [];
                var mostVoted = r && r.most_voted ? r.most_voted.split('') : [];
                submit.disabled = locked || chosen.length !== q.required || s.pending;
                submit.hidden = locked;

                Object.keys(q.options).forEach(function (key) {
                    var label = el('label', 'quiz-option');
                    var input = el('input', q.multiple ? 'quiz-radio quiz-check' : 'quiz-radio');
                    input.type = q.multiple ? 'checkbox' : 'radio';
                    input.name = 'quiz-answer';
                    input.value = key;
                    input.checked = chosen.indexOf(key) !== -1;
                    // Multiple answers: stop ticking more than required.
                    input.disabled = locked || (q.multiple && !input.checked && chosen.length >= q.required);

                    var letter = el('span', 'quiz-letter', key);
                    var text = el('span', 'quiz-option-text', q.options[key]);
                    var meta = el('span', 'quiz-option-meta');

                    if (input.checked) label.classList.add('is-picked');
                    if (input.disabled && !locked) label.classList.add('is-maxed');
                    if (locked) {
                        label.classList.add('is-locked');
                        if (correct.indexOf(key) !== -1) {
                            label.classList.add('is-correct');
                            meta.appendChild(icon('fa-solid fa-circle-check text-success'));
                        } else if (input.checked && s.selected) {
                            label.classList.add('is-wrong');
                            meta.appendChild(icon('fa-solid fa-circle-xmark text-danger'));
                        }
                        if (mostVoted.indexOf(key) !== -1) meta.insertBefore(el('span', 'badge text-bg-success quiz-badge', 'Most Voted'), meta.firstChild);
                    }

                    label.appendChild(input);
                    label.appendChild(letter);
                    label.appendChild(text);
                    label.appendChild(meta);
                    box.appendChild(label);
                });
            }

            function renderFeedback() {
                var q = current(), s = st(q), box = $('data-feedback');
                box.innerHTML = '';
                box.className = 'quiz-feedback';
                box.hidden = !(s.result && s.selected);
                if (box.hidden) return;

                var ok = s.result.is_correct;
                box.classList.add(ok ? 'is-correct' : 'is-wrong');
                box.appendChild(icon(ok ? 'fa-solid fa-circle-check' : 'fa-solid fa-circle-xmark'));
                var msg = el('span');
                msg.appendChild(el('strong', null, ok ? 'Correct! ' : 'Incorrect. '));
                var correctList = s.result.correct_options || [];
                msg.appendChild(document.createTextNode(ok
                    ? 'Nice work.'
                    : 'You chose ' + listText(s.selected) + '. The correct answer' + (correctList.length > 1 ? 's are ' : ' is ') + listText(correctList) + '.'));
                box.appendChild(msg);
            }

            function renderSolution() {
                var q = current(), s = st(q), r = s.result, box = $('data-solution');
                $('data-toggle-solution').querySelector('span').textContent = s.solutionOpen ? 'Hide Solution' : 'Show Solution';
                box.hidden = !(s.solutionOpen && r);
                if (box.hidden) return;

                var correctList = r.correct_options || [];
                $('data-correct-row').hidden = correctList.length === 0;
                var chips = $('data-correct');
                chips.innerHTML = '';
                correctList.forEach(function (letter) { chips.appendChild(el('span', 'quiz-answer-chip', letter)); });
                $('data-vote-summary').textContent = r.most_voted
                    ? 'Community vote currently supports Answer ' + r.most_voted
                    : 'No community votes yet';

                var dist = $('data-distribution');
                dist.innerHTML = '';
                var keys = Object.keys(r.distribution || {});
                $('data-distribution-wrap').hidden = keys.length === 0;
                keys.forEach(function (key) {
                    var pct = r.distribution[key].percent;
                    var row = el('div', 'vote-row');
                    row.appendChild(el('span', 'vote-label', key));
                    var track = el('div', 'vote-track');
                    var bar = el('div', 'vote-bar' + (key === correctList.join('') ? ' is-correct' : ''));
                    bar.style.width = Math.max(pct, 2) + '%';
                    track.appendChild(bar);
                    row.appendChild(track);
                    row.appendChild(el('span', 'vote-pct', pct + '%'));
                    dist.appendChild(row);
                });

                var exp = $('data-explanation');
                exp.hidden = !r.explanation;
                // Explanation is admin-authored rich text from the CKEditor field.
                exp.innerHTML = r.explanation
                    ? '<div class="quiz-panel-label mb-1"><i class="fa-regular fa-lightbulb me-1"></i>Explanation</div>' + r.explanation
                    : '';
            }

            function renderDiscussion() {
                var q = current(), s = st(q), box = $('data-discussion');
                box.hidden = !s.discussionOpen;
                var voteNote = $('data-comment-vote');
                if (voteNote) voteNote.textContent = s.selected ? 'Your selected answer: ' + s.selected.join('') : '';
                if (box.hidden) return;

                var list = $('data-comments');
                list.innerHTML = '';
                if (!s.comments) {
                    list.appendChild(el('p', 'small text-muted mb-0', 'Loading comments...'));
                    return;
                }
                if (!s.comments.length) {
                    list.appendChild(el('p', 'small text-muted mb-0', 'No comments yet. Be the first to share your reasoning.'));
                    return;
                }
                s.comments.forEach(function (c) {
                    var item = el('div', 'quiz-comment');
                    var head = el('div', 'd-flex flex-wrap gap-2 align-items-center mb-1');
                    var avatar = el('span', 'quiz-avatar', (c.author || '?').charAt(0).toUpperCase());
                    head.appendChild(avatar);
                    head.appendChild(el('strong', 'small', c.author));
                    if (c.selected_option) head.appendChild(el('span', 'badge text-bg-light border', 'Selected Answer: ' + c.selected_option));
                    head.appendChild(el('small', 'text-muted ms-auto', c.created));
                    item.appendChild(head);
                    item.appendChild(el('div', 'small quiz-comment-body', c.body));
                    list.appendChild(item);
                });
            }

            function renderScore() {
                var answered = 0, correct = 0;
                Object.keys(state).forEach(function (id) {
                    if (state[id].result && state[id].selected) {
                        answered++;
                        if (state[id].result.is_correct) correct++;
                    }
                });
                $('data-score').textContent = answered ? correct + ' of ' + answered + ' correct' : '';
            }

            function alertError(msg) {
                if (window.Swal) Swal.fire({ icon: 'error', text: msg }); else alert(msg);
            }

            $('data-q-options').addEventListener('change', function (e) {
                if (!e.target.classList.contains('quiz-radio')) return;
                var q = current(), s = st(q), key = e.target.value;
                if (q.multiple) {
                    var pick = (s.pick || []).filter(function (k) { return k !== key; });
                    if (e.target.checked) pick.push(key);
                    s.pick = pick.sort();
                } else {
                    s.pick = [key];
                }
                renderOptions();
                var again = root.querySelector('.quiz-radio[value="' + key + '"]');
                if (again) again.focus();
            });

            $('data-submit').addEventListener('click', function () {
                var q = current(), s = st(q);
                if (!s.pick || s.pick.length !== q.required || s.result || s.pending) return;
                s.pending = true;
                renderOptions();
                api(q.answer_url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ options: s.pick })
                }).then(function (data) {
                    s.selected = data.selected || s.pick;
                    s.result = data;
                    s.solutionOpen = true;
                }).catch(function (e) {
                    alertError(e.message);
                }).finally(function () {
                    s.pending = false;
                    if (current() === q) render();
                });
            });

            $('data-toggle-solution').addEventListener('click', function () {
                var q = current(), s = st(q);
                s.solutionOpen = !s.solutionOpen;
                if (s.solutionOpen && !s.result) {
                    api(q.solution_url).then(function (data) {
                        data.is_correct = false;
                        s.result = data;
                        if (current() === q) render();
                    }).catch(function (e) { s.solutionOpen = false; alertError(e.message); });
                    return;
                }
                render();
            });

            $('data-toggle-discussion').addEventListener('click', function () {
                var q = current(), s = st(q);
                s.discussionOpen = !s.discussionOpen;
                renderDiscussion();
                if (s.discussionOpen && !s.comments) {
                    api(q.comments_url).then(function (data) {
                        s.comments = data.comments;
                        if (current() === q) renderDiscussion();
                    }).catch(function (e) { alertError(e.message); });
                }
            });

            var form = root.querySelector('[data-comment-form]');
            if (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    var q = current(), s = st(q);
                    var textarea = form.querySelector('textarea');
                    var body = textarea.value.trim();
                    if (!body) return;
                    var submit = form.querySelector('button[type="submit"]');
                    submit.disabled = true;
                    api(q.comments_url, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ body: body, selected_option: s.selected ? s.selected.join('') : null })
                    }).then(function (data) {
                        textarea.value = '';
                        s.comments = [data.comment].concat(s.comments || []);
                        q.comments_count++;
                        if (current() === q) render();
                    }).catch(function (e) {
                        alertError(e.status === 401 ? 'Please log in to comment.' : e.message);
                    }).finally(function () { submit.disabled = false; });
                });
            }

            $('data-prev').addEventListener('click', function () {
                if (index > 0) { index--; render(); scrollToQuiz(); }
            });
            $('data-next').addEventListener('click', function () {
                if (!canAdvance(current())) return;
                if (index < questions.length - 1) { index++; render(); scrollToQuiz(); }
                else { window.location.reload(); }
            });

            function scrollToQuiz() {
                var top = root.getBoundingClientRect().top + window.scrollY - 90;
                if (window.scrollY > top) window.scrollTo({ top: top, behavior: 'smooth' });
            }

            render();
        })();
        </script>
        @endpush
    @endif
</x-frontend-layout>
