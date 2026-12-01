<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Models\ExamQuestionComment;
use App\Models\ExamQuestionVote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function show(Exam $exam): View
    {
        abort_unless($exam->status, 404);

        $exam->load('certificate');

        $faqs = $exam->certificate->faqs()
            ->active()
            ->where(function ($query) use ($exam) {
                $query->whereNull('exam_id')->orWhere('exam_id', $exam->id);
            })
            ->ordered()
            ->get();

        $relatedExams = Exam::with('certificate')
            ->active()
            ->where('certificate_id', $exam->certificate_id)
            ->where('id', '!=', $exam->id)
            ->ordered()
            ->take(4)
            ->get();

        $hasQuestions = $exam->questions()->exists();

        return view('frontend.exams.show', compact('exam', 'faqs', 'relatedExams', 'hasQuestions'));
    }

    public function dumps(Exam $exam): View
    {
        abort_unless($exam->status, 404);

        $exam->load('certificate');

        // Fresh random order on every page load, for every visitor.
        // Correct answers are NOT sent to the browser; they are revealed via answer()/solution().
        $questions = $exam->questions()
            ->withCount('comments')
            ->get()
            ->shuffle()
            ->values()
            ->map(fn (ExamQuestion $q) => [
                'id' => $q->id,
                'question' => $q->question,
                'topic' => $q->topic,
                'options' => $q->lettered(),
                'has_options' => $q->hasOptions(),
                'multiple' => $q->hasOptions() && $q->is_multiple,
                'required' => $q->hasOptions() ? $q->requiredSelections() : 0,
                'comments_count' => $q->comments_count,
                'answer_url' => route('exams.questions.answer', [$exam, $q]),
                'solution_url' => route('exams.questions.solution', [$exam, $q]),
                'comments_url' => route('exams.questions.comments', [$exam, $q]),
            ]);

        return view('frontend.exams.dumps', compact('exam', 'questions'));
    }

    public function answer(Request $request, Exam $exam, ExamQuestion $question): JsonResponse
    {
        abort_unless($exam->status && $question->hasOptions(), 404);

        $required = $question->requiredSelections();

        $data = $request->validate([
            'options' => ['required', 'array', 'size:'.$required],
            'options.*' => ['required', 'distinct', Rule::in(array_keys($question->lettered()))],
        ], [
            'options.size' => $required === 1 ? 'Choose one answer.' : 'Choose exactly '.$required.' answers.',
        ]);

        $selected = ExamQuestion::selectionKey($data['options']);

        $customerId = Auth::guard('customer')->id();

        ExamQuestionVote::updateOrCreate(
            $customerId
                ? ['exam_question_id' => $question->id, 'customer_id' => $customerId]
                : ['exam_question_id' => $question->id, 'session_id' => $request->session()->getId()],
            ['selected_option' => $selected]
        );

        return response()->json($this->solutionPayload($question) + [
            'selected' => str_split($selected),
            'is_correct' => $selected === $question->correctKey(),
        ]);
    }

    public function solution(Exam $exam, ExamQuestion $question): JsonResponse
    {
        abort_unless($exam->status, 404);

        return response()->json($this->solutionPayload($question));
    }

    public function comments(Exam $exam, ExamQuestion $question): JsonResponse
    {
        abort_unless($exam->status, 404);

        $comments = $question->comments()->with('customer:id,name')->take(100)->get();

        return response()->json([
            'comments' => $comments->map(fn (ExamQuestionComment $c) => $this->commentPayload($c)),
        ]);
    }

    public function storeComment(Request $request, Exam $exam, ExamQuestion $question): JsonResponse
    {
        abort_unless($exam->status, 404);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
            'selected_option' => ['nullable', 'string', 'regex:/^[A-H]{1,8}$/'],
        ]);

        $comment = $question->comments()->create([
            'customer_id' => Auth::guard('customer')->id(),
            'selected_option' => $data['selected_option'] ?? null,
            'body' => $data['body'],
        ]);

        return response()->json([
            'comment' => $this->commentPayload($comment->load('customer:id,name')),
        ], 201);
    }

    private function solutionPayload(ExamQuestion $question): array
    {
        $distribution = $question->voteDistribution();

        return [
            'correct_options' => $question->correctLetters(),
            'explanation' => $question->answer,
            'distribution' => $distribution,
            'most_voted' => array_key_first($distribution),
        ];
    }

    private function commentPayload(ExamQuestionComment $comment): array
    {
        return [
            'id' => $comment->id,
            'author' => $comment->customer?->name ?? 'User',
            'selected_option' => $comment->selected_option,
            'body' => $comment->body,
            'created' => $comment->created_at?->diffForHumans(),
        ];
    }
}
