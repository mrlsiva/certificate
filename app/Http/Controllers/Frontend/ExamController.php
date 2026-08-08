<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Exam;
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

        return view('frontend.exams.show', compact('exam', 'faqs', 'relatedExams'));
    }

    public function dumps(Exam $exam): View
    {
        abort_unless($exam->status, 404);

        $exam->load(['certificate', 'questions']);

        return view('frontend.exams.dumps', compact('exam'));
    }
}
