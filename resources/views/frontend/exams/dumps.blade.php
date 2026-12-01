<x-frontend-layout :title="$exam->title.' - Dumps'" :description="$exam->short_description">
    <section class="bg-light py-5">
        <div class="container">
            <a href="{{ route('exams.show', $exam) }}" class="badge bg-white text-dark border mb-3 d-inline-block">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to {{ $exam->title }}
            </a>
            <h1 class="section-title mb-2">{{ $exam->title }} Dumps</h1>
            <p class="text-muted mb-0">Pick an answer for each question. Questions appear in a new random order every time you load this page.</p>
        </div>
    </section>

    <section class="container py-5">
        @if ($questions->isEmpty())
            <p class="text-muted">No questions have been added for this exam yet.</p>
        @else
            <div class="quiz-card" id="quiz">
                <div class="quiz-header">
                    <span><strong>Question #<span data-q-number>1</span></strong> <span data-q-topic></span></span>
                    <span class="fst-italic"><span data-q-number>1</span> of {{ $questions->count() }}</span>
                </div>

                <div class="quiz-body">
                    <div class="quiz-question" data-q-text></div>

                    <ul class="quiz-options" data-q-options></ul>

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <button type="button" class="btn btn-primary" data-toggle-solution>Show Solution</button>
                        <button type="button" class="btn btn-secondary" data-toggle-discussion>
                            <i class="fa-solid fa-comment me-1"></i> Discussion
                            <span class="badge rounded-pill bg-white text-dark ms-1" data-comments-count>0</span>
                        </button>
                    </div>

                    <div class="quiz-solution mt-3" data-solution hidden>
                        <div class="d-flex flex-wrap justify-content-between gap-2" data-correct-row>
                            <strong>Correct Answer: <span data-correct></span></strong>
                            <small class="text-muted" data-vote-summary></small>
                        </div>
                        <div data-distribution-wrap>
                            <div class="fw-semibold mt-3 mb-2">Community vote distribution</div>
                            <div data-distribution></div>
                        </div>
                        <div class="quiz-explanation mt-3" data-explanation hidden></div>
                        <p class="small text-muted mt-3 mb-0">The stated answer and the community vote may differ. Review the discussion and decide which reasoning best fits the requirement.</p>
                    </div>

                    <div class="quiz-discussion mt-3" data-discussion hidden>
                        @auth('customer')
                            <form data-comment-form class="mb-3">
                                <label class="form-label small fw-semibold" for="comment-body">Add a comment</label>
                                <textarea id="comment-body" name="body" class="form-control" rows="3" maxlength="2000" required placeholder="Share your reasoning..."></textarea>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <small class="text-muted" data-comment-vote></small>
                                    <button type="submit" class="btn btn-sm btn-brand">Post comment</button>
                                </div>
                            </form>
                        @else
                            <div class="alert alert-light border small">
                                <a href="{{ route('login', ['redirect' => request()->getRequestUri()]) }}">Log in</a>
                                or <a href="{{ route('register') }}">create an account</a> to join the discussion.
                            </div>
                        @endauth
                        <div data-comments></div>
                    </div>
                </div>

                <div class="quiz-footer">
                    <button type="button" class="btn btn-outline-secondary" data-prev>
                        <i class="fa-solid fa-arrow-left me-1"></i> Previous
                    </button>
                    <span class="small text-muted" data-score></span>
                    <button type="button" class="btn btn-brand" data-next>
                        Next <i class="fa-solid fa-arrow-right ms-1"></i>
                    </button>
                </div>
            </div>
        @endif
    </section>

    @if ($questions->isNotEmpty())
        @push('scripts')
        <script>
        (function () {
            var questions = @json($questions);
            var defaultTopic = @json($exam->title);
            var csrf = document.querySelector('meta[name="csrf-token"]').content;
            var root = document.getElementById('quiz');
            var $ = function (sel) { return root.querySelector('[' + sel + ']'); };
            var state = {};   // per question id: { selected, result, solutionOpen, discussionOpen, comments }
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

            function current() { return questions[index]; }
            function st(q) { return state[q.id] || (state[q.id] = {}); }

            function render() {
                var q = current(), s = st(q);

                root.querySelectorAll('[data-q-number]').forEach(function (n) { n.textContent = index + 1; });
                $('data-q-topic').textContent = '(Topic: ' + (q.topic || defaultTopic) + ')';
                $('data-q-text').textContent = q.question;
                $('data-comments-count').textContent = q.comments_count;

                renderOptions();
                renderSolution();
                renderDiscussion();

                $('data-prev').disabled = index === 0;
                $('data-next').innerHTML = index === questions.length - 1
                    ? 'Start Over <i class="fa-solid fa-rotate-right ms-1"></i>'
                    : 'Next <i class="fa-solid fa-arrow-right ms-1"></i>';
                renderScore();
            }

            function renderOptions() {
                var q = current(), s = st(q), list = $('data-q-options');
                list.innerHTML = '';

                if (!q.has_options) {
                    list.hidden = true;
                    return;
                }
                list.hidden = false;

                var r = s.result;
                Object.keys(q.options).forEach(function (key) {
                    var li = el('li', 'quiz-option');
                    li.tabIndex = r ? -1 : 0;
                    li.setAttribute('role', 'button');
                    li.dataset.option = key;
                    li.appendChild(el('span', 'quiz-option-text', key + '. ' + q.options[key]));

                    if (r) {
                        li.classList.add('is-locked');
                        if (key === r.correct_option) li.classList.add('is-correct');
                        if (key === s.selected && key !== r.correct_option) li.classList.add('is-wrong');
                        if (key === r.most_voted) li.appendChild(el('span', 'badge bg-success ms-2', 'Most Voted'));
                        if (key === s.selected) li.appendChild(el('span', 'badge ms-2 ' + (r.is_correct ? 'bg-success' : 'bg-danger'), 'Your answer'));
                    }
                    list.appendChild(li);
                });
            }

            function renderSolution() {
                var q = current(), s = st(q), r = s.result, box = $('data-solution');
                var btn = $('data-toggle-solution');
                box.hidden = !(s.solutionOpen && r);
                btn.textContent = s.solutionOpen ? 'Hide Solution' : 'Show Solution';
                if (box.hidden) return;

                $('data-correct-row').hidden = !r.correct_option;
                $('data-correct').textContent = r.correct_option || '';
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
                    var bar = el('div', 'vote-bar', pct + '%');
                    bar.style.width = Math.max(pct, 3) + '%';
                    track.appendChild(bar);
                    row.appendChild(track);
                    dist.appendChild(row);
                });

                var exp = $('data-explanation');
                exp.hidden = !r.explanation;
                // Explanation is admin-authored rich text from the CKEditor field.
                exp.innerHTML = r.explanation ? '<div class="fw-semibold mb-1">Explanation</div>' + r.explanation : '';
            }

            function renderDiscussion() {
                var q = current(), s = st(q), box = $('data-discussion');
                box.hidden = !s.discussionOpen;
                var voteNote = $('data-comment-vote');
                if (voteNote) voteNote.textContent = s.selected ? 'Your selected answer: ' + s.selected : '';
                if (box.hidden) return;

                var list = $('data-comments');
                list.innerHTML = '';
                if (!s.comments) {
                    list.appendChild(el('p', 'small text-muted', 'Loading comments...'));
                    return;
                }
                if (!s.comments.length) {
                    list.appendChild(el('p', 'small text-muted mb-0', 'No comments yet. Be the first to share your reasoning.'));
                    return;
                }
                s.comments.forEach(function (c) {
                    var item = el('div', 'quiz-comment');
                    var head = el('div', 'd-flex flex-wrap gap-2 align-items-center mb-1');
                    head.appendChild(el('strong', 'small', c.author));
                    if (c.selected_option) head.appendChild(el('span', 'badge bg-light text-dark border', 'Selected Answer: ' + c.selected_option));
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
                $('data-score').textContent = answered ? 'Score: ' + correct + ' / ' + answered + ' answered' : '';
            }

            function choose(key) {
                var q = current(), s = st(q);
                if (s.result || s.pending) return;
                s.pending = true;
                api(q.answer_url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ option: key })
                }).then(function (data) {
                    s.selected = key;
                    s.result = data;
                    s.solutionOpen = true;
                    if (current() === q) render();
                }).catch(function (e) {
                    alertError(e.message);
                }).finally(function () { s.pending = false; });
            }

            function alertError(msg) {
                if (window.Swal) Swal.fire({ icon: 'error', text: msg }); else alert(msg);
            }

            $('data-q-options').addEventListener('click', function (e) {
                var li = e.target.closest('.quiz-option');
                if (li) choose(li.dataset.option);
            });
            $('data-q-options').addEventListener('keydown', function (e) {
                var li = e.target.closest('.quiz-option');
                if (li && (e.key === 'Enter' || e.key === ' ')) { e.preventDefault(); choose(li.dataset.option); }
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
                        body: JSON.stringify({ body: body, selected_option: s.selected || null })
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
