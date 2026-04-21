<?php

namespace App\Http\Controllers;

use App\Http\Requests\TestimonialRequest;
use App\Http\Resources\TestimonialCollection;
use App\Models\Testimonials;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
    // ─────────────────────────────────────────
    // INDEX — list all testimonials
    // GET /testimonials
    // ─────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Testimonials::query();

        // Search by name, batch or department
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name',       'like', "%$s%")
                  ->orWhere('batch',      'like', "%$s%")
                  ->orWhere('department', 'like', "%$s%");
            });
        }

        // Filter by star rating
        if ($request->filled('rating')) {
            $query->where('star_rating', $request->rating);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $testimonials = $query->latest()->paginate(12)->withQueryString();

        return view('pages.testimonials.index', compact('testimonials'));
    }

    // ─────────────────────────────────────────
    // CREATE — show form
    // GET /testimonials/create
    // ─────────────────────────────────────────
    public function create()
    {
        return view('pages.testimonials.create');
    }

    // ─────────────────────────────────────────
    // STORE — save new testimonial
    // POST /testimonials
    // ─────────────────────────────────────────
    public function store(TestimonialRequest $request)
    {
        $data = $request->validated();

        // Upload photo
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('testimonials/photos', 'public');
        }

        // Checkbox: if not ticked, default to active
        $data['is_active'] = $request->boolean('is_active', true);

        Testimonials::create($data);

        return redirect()
            ->route('testimonials.index')
            ->with('success', 'Testimonial added successfully.');
    }

    // ─────────────────────────────────────────
    // SHOW — single detail view
    // GET /testimonials/{testimonial}
    // ─────────────────────────────────────────
    public function show(Testimonials $testimonial)
    {
        return view('pages.testimonials.show', compact('testimonial'));
    }

    // ─────────────────────────────────────────
    // EDIT — show edit form
    // GET /testimonials/{testimonial}/edit
    // ─────────────────────────────────────────
    public function edit(Testimonials $testimonial)
    {
        return view('pages.testimonials.edit', compact('testimonial'));
    }

    // ─────────────────────────────────────────
    // UPDATE — save changes
    // PUT /testimonials/{testimonial}
    // ─────────────────────────────────────────
    public function update(TestimonialRequest $request, Testimonials $testimonial)
    {
        $data = $request->validated();

        // Replace photo only if new one uploaded
        if ($request->hasFile('photo')) {
            // Delete old photo from disk
            if ($testimonial->photo) {
                Storage::disk('public')->delete($testimonial->photo);
            }
            $data['photo'] = $request->file('photo')
                ->store('testimonials/photos', 'public');
        } else {
            // Keep existing photo — remove from $data so it's not overwritten with null
            unset($data['photo']);
        }

        $data['is_active'] = $request->boolean('is_active', false);

        $testimonial->update($data);

        return redirect()
            ->route('testimonials.index')
            ->with('success', 'Testimonial updated successfully.');
    }

    // ─────────────────────────────────────────
    // DESTROY — soft delete
    // DELETE /testimonials/{testimonial}
    // ─────────────────────────────────────────
    public function destroy(Testimonials $testimonial)
    {
        // Delete photo from disk
        if ($testimonial->photo) {
            Storage::disk('public')->delete($testimonial->photo);
        }

        $testimonial->delete();

        return redirect()
            ->route('testimonials.index')
            ->with('success', 'Testimonial deleted successfully.');
    }

    // ─────────────────────────────────────────
    // TOGGLE STATUS — quick active/inactive
    // PATCH /testimonials/{testimonial}/toggle
    // ─────────────────────────────────────────
    public function toggle(Testimonials $testimonial)
    {
        $testimonial->update(['is_active' => !$testimonial->is_active]);

        return back()->with('success',
            'Testimonial marked as ' . ($testimonial->is_active ? 'Active' : 'Inactive') . '.');
    }

    public function getTestimonialDetails()
    {
        $testimonials = Testimonials::get();
    
        return new TestimonialCollection($testimonials);
    }
}
