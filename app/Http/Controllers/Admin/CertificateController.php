<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCertificateRequest;
use App\Http\Requests\Admin\UpdateCertificateRequest;
use App\Models\Certificate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class CertificateController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $certificates = Certificate::query()->select('certificates.*');

            return DataTables::of($certificates)
                ->addColumn('logo', fn (Certificate $certificate) => $certificate->logo ? Storage::url($certificate->logo) : null)
                ->addColumn('exams_count', fn (Certificate $certificate) => $certificate->exams()->count())
                ->editColumn('created_at', fn (Certificate $certificate) => $certificate->created_at->format('d M Y'))
                ->addColumn('action', fn (Certificate $certificate) => view('admin.certificates.partials.actions', compact('certificate'))->render())
                ->rawColumns(['action'])
                ->toJson();
        }

        return view('admin.certificates.index');
    }

    public function create(): View
    {
        return view('admin.certificates.create');
    }

    public function store(StoreCertificateRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('certificates', 'public');
        }

        Certificate::create($data);

        return redirect()->route('admin.certificates.index')->with('success', 'Certificate created successfully.');
    }

    public function edit(Certificate $certificate): View
    {
        return view('admin.certificates.edit', compact('certificate'));
    }

    public function update(UpdateCertificateRequest $request, Certificate $certificate): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');

        if ($request->boolean('remove_logo') && $certificate->logo) {
            Storage::disk('public')->delete($certificate->logo);
            $data['logo'] = null;
        }

        if ($request->hasFile('logo')) {
            if ($certificate->logo) {
                Storage::disk('public')->delete($certificate->logo);
            }
            $data['logo'] = $request->file('logo')->store('certificates', 'public');
        }

        $certificate->update($data);

        return redirect()->route('admin.certificates.index')->with('success', 'Certificate updated successfully.');
    }

    public function destroy(Certificate $certificate): RedirectResponse
    {
        $certificate->delete();

        return redirect()->route('admin.certificates.index')->with('success', 'Certificate deleted successfully.');
    }

    public function toggleStatus(Certificate $certificate): JsonResponse
    {
        $certificate->update(['status' => ! $certificate->status]);

        return response()->json(['status' => $certificate->status]);
    }
}
