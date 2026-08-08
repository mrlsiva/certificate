<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->input('q'));

        $certificates = collect();
        $exams = collect();

        if ($keyword !== '') {
            $certificates = Certificate::active()->where('name', 'like', "%{$keyword}%")->ordered()->get();
            $exams = Exam::with('certificate')->active()->where('title', 'like', "%{$keyword}%")->ordered()->get();
        }

        return view('frontend.search.index', compact('keyword', 'certificates', 'exams'));
    }
}
