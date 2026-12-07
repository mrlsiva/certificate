<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\TrainingEnquiryRequest;
use App\Models\Training;
use App\Models\TrainingEnquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class TrainingController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search'));
        $category = (string) $request->input('category');
        $mode = (string) $request->input('mode');

        $query = Training::active();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }
        if ($category !== '') {
            $query->where('category', $category);
        }
        if (array_key_exists($mode, Training::MODES)) {
            $query->where('mode', $mode);
        }

        $trainings = $query->ordered()->paginate(12)->withQueryString();

        $categories = Training::active()->whereNotNull('category')->where('category', '!=', '')
            ->distinct()->orderBy('category')->pluck('category');

        $courseOptions = Training::active()->ordered()->pluck('title', 'id');

        return view('frontend.trainings.index', compact('trainings', 'categories', 'courseOptions', 'search', 'category', 'mode'));
    }

    public function show(Training $training): View
    {
        abort_unless($training->status, 404);

        $related = Training::active()
            ->whereKeyNot($training->id)
            ->when($training->category, fn ($q) => $q->orderByRaw('category = ? desc', [$training->category]))
            ->ordered()
            ->limit(3)
            ->get();

        return view('frontend.trainings.show', compact('training', 'related'));
    }

    public function enquire(TrainingEnquiryRequest $request): RedirectResponse
    {
        TrainingEnquiry::create(Arr::except($request->validated(), ['website']) + ['status' => 'new']);

        return back()->with('success', 'Thanks! Our training team will contact you shortly.');
    }
}
