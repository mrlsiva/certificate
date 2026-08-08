<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Exam;
use App\Models\Faq;
use App\Models\Setting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $setting = Setting::current();

        $popularCertificates = Certificate::active()->ordered()->take(8)->get();

        $featuredExams = Exam::with('certificate')
            ->active()
            ->whereNotNull('offer_label')
            ->ordered()
            ->take(6)
            ->get();

        $latestExams = Exam::with('certificate')
            ->active()
            ->latest()
            ->take(8)
            ->get();

        $faqs = Faq::active()->ordered()->take(8)->get();

        return view('frontend.home', compact(
            'setting',
            'popularCertificates',
            'featuredExams',
            'latestExams',
            'faqs',
        ));
    }
}
