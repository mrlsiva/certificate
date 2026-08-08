<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function index(Request $request): View
    {
        $query = Certificate::active();

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $sort = $request->input('sort', 'popular');
        match ($sort) {
            'newest' => $query->latest(),
            default => $query->ordered(),
        };

        $certificates = $query->withCount('exams')->paginate(12)->withQueryString();

        return view('frontend.certificates.index', compact('certificates', 'search', 'sort'));
    }

    public function show(Certificate $certificate): View
    {
        abort_unless($certificate->status, 404);

        $certificate->load([
            'exams' => fn ($query) => $query->active()->ordered(),
        ]);

        $examIds = $certificate->exams->pluck('id');

        $faqs = $certificate->faqs()
            ->active()
            ->where(function ($query) use ($examIds) {
                $query->whereNull('exam_id')->orWhereIn('exam_id', $examIds);
            })
            ->ordered()
            ->get();

        return view('frontend.certificates.show', compact('certificate', 'faqs'));
    }
}
