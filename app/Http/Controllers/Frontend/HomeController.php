<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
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

        // Vendors with exams on sale come first, so visitors don't land on empty "0 exams" pages.
        $popularCertificates = Certificate::active()
            ->withCount(['exams' => fn ($q) => $q->active()])
            ->orderByDesc('exams_count')
            ->ordered()
            ->take(8)
            ->get();

        // Top offers: admin-labelled exams first, then the biggest discounts.
        $featuredExams = Exam::with('certificate')
            ->active()
            ->get()
            ->sortByDesc(fn (Exam $exam) => [$exam->offer_label ? 1 : 0, $exam->savingsPercent()])
            ->take(4)
            ->values();

        $latestExams = Exam::with('certificate')
            ->active()
            ->whereNotIn('id', $featuredExams->pluck('id'))
            ->latest()
            ->take(8)
            ->get();

        $faqs = Faq::active()->ordered()->take(8)->get();

        $banners = Banner::active()->ordered()->get();

        // Scrolling vendor logo strip under the hero.
        $logoCertificates = Certificate::active()->whereNotNull('logo')->ordered()->get(['id', 'name', 'slug', 'logo']);

        $activeExams = Exam::active()->get(['id', 'actual_price', 'discounted_price']);
        $stats = [
            'certificates' => Certificate::active()->count(),
            'exams' => $activeExams->count(),
            'maxSavePercent' => (int) $activeExams->max(fn (Exam $exam) => $exam->savingsPercent()),
        ];

        return view('frontend.home', compact(
            'setting',
            'stats',
            'popularCertificates',
            'featuredExams',
            'latestExams',
            'faqs',
            'banners',
            'logoCertificates',
        ));
    }
}
