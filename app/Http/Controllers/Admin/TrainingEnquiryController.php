<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Training;
use App\Models\TrainingEnquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class TrainingEnquiryController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = TrainingEnquiry::query()
                ->leftJoin('trainings', 'trainings.id', '=', 'training_enquiries.training_id')
                ->select('training_enquiries.*', 'trainings.title as training_title');

            if (array_key_exists((string) $request->input('status'), TrainingEnquiry::STATUSES)) {
                $query->where('training_enquiries.status', $request->input('status'));
            }

            return DataTables::of($query)
                ->filterColumn('training_title', fn ($q, $keyword) => $q->where('trainings.title', 'like', "%{$keyword}%"))
                ->addColumn('mode_label', fn (TrainingEnquiry $enquiry) => Training::MODES[$enquiry->preferred_mode] ?? null)
                ->editColumn('created_at', fn (TrainingEnquiry $enquiry) => $enquiry->created_at->format('d M Y, h:i A'))
                ->addColumn('action', fn (TrainingEnquiry $enquiry) => view('admin.training-enquiries.partials.actions', compact('enquiry'))->render())
                ->rawColumns(['action'])
                ->toJson();
        }

        return view('admin.training-enquiries.index', [
            'newCount' => TrainingEnquiry::where('status', 'new')->count(),
        ]);
    }

    public function updateStatus(Request $request, TrainingEnquiry $enquiry): JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(TrainingEnquiry::STATUSES))],
        ]);

        $enquiry->update($data);

        return response()->json(['status' => $enquiry->status]);
    }

    public function destroy(TrainingEnquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();

        return redirect()->route('admin.training-enquiries.index')->with('success', 'Enquiry deleted successfully.');
    }
}
