<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreExamRequest;
use App\Http\Requests\Admin\UpdateExamRequest;
use App\Models\Certificate;
use App\Models\Exam;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ExamController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $exams = Exam::with('certificate')->select('exams.*');

            return DataTables::of($exams)
                ->addColumn('certificate', fn (Exam $exam) => $exam->certificate?->name)
                ->addColumn('price', fn (Exam $exam) => number_format((float) $exam->discounted_price, 2).' <span class="text-muted text-decoration-line-through">'.number_format((float) $exam->actual_price, 2).'</span>')
                ->addColumn('action', fn (Exam $exam) => view('admin.exams.partials.actions', compact('exam'))->render())
                ->rawColumns(['price', 'action'])
                ->toJson();
        }

        return view('admin.exams.index');
    }

    public function create(): View
    {
        $certificates = Certificate::ordered()->get();

        return view('admin.exams.create', compact('certificates'));
    }

    public function store(StoreExamRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');
        $sections = $data['sections'] ?? [];
        $questions = $data['questions'] ?? [];
        unset($data['sections'], $data['questions']);

        DB::transaction(function () use ($data, $sections, $questions) {
            $exam = Exam::create($data);

            foreach (array_values($sections) as $order => $section) {
                $exam->sections()->create([
                    'title' => $section['title'],
                    'description' => $section['description'] ?? null,
                    'sort_order' => $order,
                ]);
            }

            foreach (array_values($questions) as $order => $question) {
                $exam->questions()->create($this->questionAttributes($question, $order));
            }
        });

        return redirect()->route('admin.exams.index')->with('success', 'Exam created successfully.');
    }

    public function edit(Exam $exam): View
    {
        $certificates = Certificate::ordered()->get();
        $exam->load('sections', 'questions');

        return view('admin.exams.edit', compact('exam', 'certificates'));
    }

    public function update(UpdateExamRequest $request, Exam $exam): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');
        $sections = $data['sections'] ?? [];
        $questions = $data['questions'] ?? [];
        unset($data['sections'], $data['questions']);

        DB::transaction(function () use ($data, $sections, $questions, $exam) {
            $exam->update($data);

            $keepSectionIds = [];

            foreach (array_values($sections) as $order => $section) {
                $sectionModel = $exam->sections()->updateOrCreate(
                    ['id' => $section['id'] ?? null],
                    [
                        'title' => $section['title'],
                        'description' => $section['description'] ?? null,
                        'sort_order' => $order,
                    ]
                );
                $keepSectionIds[] = $sectionModel->id;
            }

            $exam->sections()->whereNotIn('id', $keepSectionIds)->delete();

            $keepQuestionIds = [];

            foreach (array_values($questions) as $order => $question) {
                $questionModel = $exam->questions()->updateOrCreate(
                    ['id' => $question['id'] ?? null],
                    $this->questionAttributes($question, $order)
                );
                $keepQuestionIds[] = $questionModel->id;
            }

            $exam->questions()->whereNotIn('id', $keepQuestionIds)->delete();
        });

        return redirect()->route('admin.exams.index')->with('success', 'Exam updated successfully.');
    }

    public function destroy(Exam $exam): RedirectResponse
    {
        $exam->delete();

        return redirect()->route('admin.exams.index')->with('success', 'Exam deleted successfully.');
    }

    public function toggleStatus(Exam $exam): JsonResponse
    {
        $exam->update(['status' => ! $exam->status]);

        return response()->json(['status' => $exam->status]);
    }

    private function questionAttributes(array $question, int $order): array
    {
        $optionsBlank = blank($question['option_a'] ?? null) && blank($question['option_b'] ?? null)
            && blank($question['option_c'] ?? null) && blank($question['option_d'] ?? null);

        // Options pasted into the question text ("A. ... B. ... C. ... D. ...") get split into the option fields.
        if ($optionsBlank && ($parsed = \App\Models\ExamQuestion::extractEmbeddedOptions($question['question'], $question['answer'] ?? null))) {
            $parsed['correct_option'] = ($question['correct_option'] ?? null) ?: $parsed['correct_option'];
            $parsed['answer'] = array_key_exists('answer', $parsed) ? $parsed['answer'] : ($question['answer'] ?? null);
            $question = array_merge($question, $parsed);
        }

        return [
            'question' => $question['question'],
            'topic' => $question['topic'] ?? null,
            'option_a' => $question['option_a'] ?? null,
            'option_b' => $question['option_b'] ?? null,
            'option_c' => $question['option_c'] ?? null,
            'option_d' => $question['option_d'] ?? null,
            'correct_option' => $question['correct_option'] ?? null,
            'answer' => $this->cleanExplanation($question['answer'] ?? null),
            'sort_order' => $order,
        ];
    }

    /**
     * The explanation is optional: an editor left "empty" (e.g. "<p>&nbsp;</p>") is stored as null.
     */
    private function cleanExplanation(?string $html): ?string
    {
        if ($html === null) {
            return null;
        }

        $text = trim(str_replace("\u{00A0}", ' ', html_entity_decode(strip_tags($html, '<img><iframe><video>'))));

        return $text === '' ? null : $html;
    }

    public function byCertificate(Certificate $certificate): JsonResponse
    {
        return response()->json(
            $certificate->exams()->select('id', 'title')->orderBy('title')->get()
        );
    }
}
