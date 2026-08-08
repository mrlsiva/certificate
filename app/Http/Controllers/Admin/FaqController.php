<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFaqRequest;
use App\Http\Requests\Admin\UpdateFaqRequest;
use App\Models\Certificate;
use App\Models\Faq;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class FaqController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $faqs = Faq::with(['certificate', 'exam'])->select('faqs.*');

            return DataTables::of($faqs)
                ->addColumn('certificate', fn (Faq $faq) => $faq->certificate?->name)
                ->addColumn('exam', fn (Faq $faq) => $faq->exam?->title ?? '—')
                ->addColumn('action', fn (Faq $faq) => view('admin.faqs.partials.actions', compact('faq'))->render())
                ->rawColumns(['action'])
                ->toJson();
        }

        return view('admin.faqs.index');
    }

    public function create(): View
    {
        $certificates = Certificate::ordered()->with('exams')->get();

        return view('admin.faqs.create', compact('certificates'));
    }

    public function store(StoreFaqRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');

        Faq::create($data);

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ created successfully.');
    }

    public function edit(Faq $faq): View
    {
        $certificates = Certificate::ordered()->with('exams')->get();

        return view('admin.faqs.edit', compact('faq', 'certificates'));
    }

    public function update(UpdateFaqRequest $request, Faq $faq): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');

        $faq->update($data);

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ updated successfully.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ deleted successfully.');
    }
}
