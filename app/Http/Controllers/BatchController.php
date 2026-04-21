<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BatchController extends Controller
{
     /**
     * Display a listing of batches.
     */
    public function index(Request $request)
    {
        $query = Batch::with('course')->latest();

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('batch_name', 'like', "%{$search}%")
                  ->orWhere('batch_id', 'like', "%{$search}%")
                  ->orWhereHas('course', fn($q) => $q->where('name', 'like', "%{$search}%"));
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $batches = $query->paginate(10)->withQueryString();

        return view('pages.batches.index', compact('batches'));
    }

    /**
     * Show the form for creating a new batch.
     */
    public function create()
    {
        $courses = Course::orderBy('name')->get();
        return view('pages.batches.create', compact('courses'));
    }

    /**
     * Store a newly created batch in storage.
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'batch_name' => 'required|string|max:255',
            'course_id'  => 'required',
            'batch_type'  => 'nullable',
            'batch_start_date' => 'required|date',
            'application_start_date' => 'required|date',
            'per_batch_count' => 'required|numeric',
            'batch_end_date'   => 'required|date|after_or_equal:batch_start_date',
            'application_end_date'   => 'required|date|after_or_equal:application_start_date',
        ]);

        // Auto-generate a unique batch_id: e.g. BAT-2024-A3F2
        // $validated['batch_id'] = 'BAT-' . date('Y') . '-' . strtoupper(Str::random(4));

        Batch::create($validated);

        return redirect()
            ->route('batches.index')
            ->with('success', 'Batch created successfully.');
    }

    /**
     * Display the specified batch.
     */
    public function show(Batch $batch)
    {
        $batch->load('course');
        return view('pages.batches.show', compact('batch'));
    }

    /**
     * Show the form for editing the specified batch.
     */
    public function edit(Batch $batch)
    {
        $courses = Course::orderBy('name')->get();
        return view('pages.batches.edit', compact('batch', 'courses'));
    }

    /**
     * Update the specified batch in storage.
     */
    public function update(Request $request, Batch $batch)
    {

        $validated = $request->validate([
            'batch_name' => 'required|string|max:255',
            'course_id'  => 'required',
            'batch_type'  => 'nullable',
            'batch_start_date' => 'required|date',

            'per_batch_count' => 'required|numeric',
            'batch_end_date'   => 'required|date|after_or_equal:batch_start_date',

        ]);

        $batch->update($validated);

        return redirect()
            ->route('batches.index')
            ->with('success', 'Batch updated successfully.');
    }

    /**
     * Remove the specified batch from storage (soft delete).
     */
    public function destroy(Batch $batch)
    {
        $batch->delete();

        return redirect()
            ->route('batches.index')
            ->with('success', 'Batch deleted successfully.');
    }
}
