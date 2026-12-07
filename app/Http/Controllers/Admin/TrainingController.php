<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TrainingRequest;
use App\Models\Training;
use App\Support\Money;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class TrainingController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            return DataTables::of(Training::query()->select('trainings.*'))
                ->addColumn('image_url', fn (Training $training) => $training->imageUrl())
                ->addColumn('mode_label', fn (Training $training) => $training->modeLabel())
                ->addColumn('price_label', fn (Training $training) => $training->currentPrice() !== null ? Money::inr($training->currentPrice()) : null)
                ->editColumn('next_batch_date', fn (Training $training) => $training->next_batch_date?->format('d M Y'))
                ->addColumn('action', fn (Training $training) => view('admin.trainings.partials.actions', compact('training'))->render())
                ->rawColumns(['action'])
                ->toJson();
        }

        return view('admin.trainings.index');
    }

    public function create(): View
    {
        return view('admin.trainings.create', ['categories' => $this->categories()]);
    }

    public function store(TrainingRequest $request): RedirectResponse
    {
        $data = $this->prepare($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('trainings', 'public');
        }

        Training::create($data);

        return redirect()->route('admin.trainings.index')->with('success', 'Training created successfully.');
    }

    public function edit(Training $training): View
    {
        return view('admin.trainings.edit', ['training' => $training, 'categories' => $this->categories()]);
    }

    public function update(TrainingRequest $request, Training $training): RedirectResponse
    {
        $data = $this->prepare($request);

        if ($request->boolean('remove_image') && $training->image) {
            Storage::disk('public')->delete($training->image);
            $data['image'] = null;
        }

        if ($request->hasFile('image')) {
            if ($training->image) {
                Storage::disk('public')->delete($training->image);
            }
            $data['image'] = $request->file('image')->store('trainings', 'public');
        }

        $training->update($data);

        return redirect()->route('admin.trainings.index')->with('success', 'Training updated successfully.');
    }

    public function destroy(Training $training): RedirectResponse
    {
        $training->delete();

        return redirect()->route('admin.trainings.index')->with('success', 'Training deleted successfully.');
    }

    public function toggleStatus(Training $training): JsonResponse
    {
        $training->update(['status' => ! $training->status]);

        return response()->json(['status' => $training->status]);
    }

    private function prepare(TrainingRequest $request): array
    {
        $data = $request->safe()->except(['image']);
        $data['status'] = $request->boolean('status');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }

    private function categories()
    {
        return Training::withTrashed()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category');
    }
}
