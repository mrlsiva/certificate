<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Training;
use App\Services\TrainingCsvImporter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TrainingImportController extends Controller
{
    private const SESSION_KEY = 'training_import';

    public function create(): View
    {
        return view('admin.trainings.import.create');
    }

    public function template(): StreamedResponse
    {
        $samples = [
            ['AWS Solutions Architect Associate Training', 'Cloud', 'Intermediate', 'Online', '40 hours', '25000', '18000', '15-01-2027',
                'Design secure, cost-effective AWS architectures and prepare for the SAA-C03 exam.',
                "Live instructor-led sessions\nHands-on AWS labs\nExam voucher guidance",
                'Learn to design resilient and high-performing architectures on AWS.',
                "IAM and security\nEC2, VPC and networking\nS3 and storage\nDatabases\nMock exam", 'Yes', 'Yes', '1'],
            ['CCNA Networking Training', 'Networking', 'Beginner', 'Classroom', '6 weeks', '20000', '', '01-02-2027',
                'Build your networking fundamentals and get ready for Cisco CCNA 200-301.',
                'Lab practice on real routers | Weekend batches | Interview preparation',
                '', '', 'No', 'Yes', '2'],
        ];

        return response()->streamDownload(function () use ($samples) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\u{FEFF}"); // so Excel opens it as UTF-8 (₹ etc.)
            fputcsv($out, TrainingCsvImporter::COLUMNS, ',', '"', '');
            foreach ($samples as $row) {
                fputcsv($out, $row, ',', '"', '');
            }
            fclose($out);
        }, 'it-training-import-template.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function preview(Request $request, TrainingCsvImporter $importer): View|RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'max:2048', 'mimes:csv,txt'],
        ], [
            'file.mimes' => 'Please upload a .csv file. In Excel use File → Save As → "CSV UTF-8".',
            'file.max' => 'The file must not be larger than 2 MB.',
        ]);

        try {
            $rows = $importer->parse($request->file('file')->getRealPath());
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $token = Str::random(32);
        session([self::SESSION_KEY => ['token' => $token, 'rows' => $rows, 'file' => $request->file('file')->getClientOriginalName()]]);

        return view('admin.trainings.import.preview', [
            'rows' => $rows,
            'token' => $token,
            'fileName' => $request->file('file')->getClientOriginalName(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'rows' => ['required', 'array', 'min:1'],
            'rows.*' => ['integer', 'min:0'],
        ], [
            'rows.required' => 'No rows left to import. Upload the file again.',
        ]);

        $import = session(self::SESSION_KEY);
        if (! $import || ! hash_equals($import['token'], $data['token'])) {
            return redirect()->route('admin.trainings.import')->with('error', 'This preview has expired. Please upload the file again.');
        }

        $selected = Arr::only($import['rows'], array_unique($data['rows']));
        $valid = array_filter($selected, fn ($row) => $row['action'] !== 'error');
        $skipped = count($selected) - count($valid);

        if ($valid === []) {
            return redirect()->route('admin.trainings.import')->with('error', 'None of the remaining rows can be imported. Fix the errors in the file and upload it again.');
        }

        $created = $updated = 0;

        DB::transaction(function () use ($valid, &$created, &$updated) {
            foreach ($valid as $row) {
                // Re-check by title now, in case a course was added since the preview.
                $training = Training::whereRaw('LOWER(title) = ?', [Str::lower(trim($row['data']['title']))])->first();

                if ($training) {
                    $training->update($row['data']);
                    $updated++;
                } else {
                    Training::create($row['data']);
                    $created++;
                }
            }
        });

        session()->forget(self::SESSION_KEY);

        $message = "Import complete: {$created} added, {$updated} updated".($skipped ? ", {$skipped} skipped (errors)" : '').'.';

        return redirect()->route('admin.trainings.index')->with('success', $message);
    }
}
