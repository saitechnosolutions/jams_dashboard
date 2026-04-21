<?php

namespace App\Http\Controllers;

use App\Models\Placement;
use App\Http\Requests\PlacementRequest;
use App\Http\Resources\PlacementCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlacementController extends Controller
{
    // ─────────────────────────────────────────
    // INDEX — two sections on one page
    // GET /placements
    // ─────────────────────────────────────────
    public function index(Request $request)
    {
        $search   = $request->search;
        $category = $request->category;   // filter tab

        $query = Placement::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name',        'like', "%$search%")
                  ->orWhere('course_name','like', "%$search%")
                  ->orWhere('batch_year', 'like', "%$search%");
            });
        }

        if ($category && in_array($category, array_keys(Placement::categories()))) {
            $query->where('category', $category);
        }

        // Split into two sections
        $allIndiaRanks = (clone $query)
            ->where('category', Placement::CATEGORY_ALL_INDIA)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(12, ['*'], 'air_page')
            ->withQueryString();

        $rankHolders = (clone $query)
            ->where('category', Placement::CATEGORY_RANK)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(12, ['*'], 'rh_page')
            ->withQueryString();

        return view('pages.placement.index', compact(
            'allIndiaRanks',
            'rankHolders',
            'search',
            'category'
        ));
    }

    // ─────────────────────────────────────────
    // CREATE — show form
    // GET /placements/create?category=all_india_rank
    // ─────────────────────────────────────────
    public function create(Request $request)
    {
        // Pre-select category from query string if passed
        $defaultCategory = $request->query('category', Placement::CATEGORY_ALL_INDIA);

        return view('pages.placement.create', [
            'defaultCategory' => $defaultCategory,
            'categories'      => Placement::categories(),
        ]);
    }

    // ─────────────────────────────────────────
    // STORE — save new placement
    // POST /placements
    // ─────────────────────────────────────────
    public function store(PlacementRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('placements/photos', 'public');
        }

        $data['is_active']  = $request->boolean('is_active', true);
        $data['sort_order'] = $request->input('sort_order', 0);

        Placement::create($data);

        return redirect()
            ->route('placement.index', ['category' => $data['category']])
            ->with('success', 'Placement record added successfully.');
    }

    // ─────────────────────────────────────────
    // SHOW — detail
    // GET /placements/{placement}
    // ─────────────────────────────────────────
    public function show(Placement $placement)
    {
        return view('pages.placement.show', compact('placement'));
    }

    // ─────────────────────────────────────────
    // EDIT — show edit form
    // GET /placements/{placement}/edit
    // ─────────────────────────────────────────
    public function edit(Placement $placement)
    {
        return view('pages.placement.edit', [
            'placement'  => $placement,
            'categories' => Placement::categories(),
        ]);
    }

    // ─────────────────────────────────────────
    // UPDATE — save changes
    // PUT /placements/{placement}
    // ─────────────────────────────────────────
    public function update(PlacementRequest $request, Placement $placement)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($placement->photo) {
                Storage::disk('public')->delete($placement->photo);
            }
            $data['photo'] = $request->file('photo')
                ->store('placements/photos', 'public');
        } else {
            unset($data['photo']); // keep existing
        }

        $data['is_active']  = $request->boolean('is_active', false);
        $data['sort_order'] = $request->input('sort_order', 0);

        $placement->update($data);

        return redirect()
            ->route('placement.index', ['category' => $placement->category])
            ->with('success', 'Placement record updated successfully.');
    }

    // ─────────────────────────────────────────
    // DESTROY — soft delete
    // DELETE /placements/{placement}
    // ─────────────────────────────────────────
    public function destroy(Placement $placement)
    {
        if ($placement->photo) {
            Storage::disk('public')->delete($placement->photo);
        }

        $category = $placement->category;
        $placement->delete();

        return redirect()
            ->route('placement.index', ['category' => $category])
            ->with('success', 'Placement record deleted successfully.');
    }

    // ─────────────────────────────────────────
    // TOGGLE STATUS
    // PATCH /placements/{placement}/toggle
    // ─────────────────────────────────────────
    public function toggle(Placement $placement)
    {
        $placement->update(['is_active' => !$placement->is_active]);

        return back()->with('success',
            $placement->name . ' marked as ' . ($placement->is_active ? 'Active' : 'Inactive') . '.');
    }

    public function getPlacementDetails()
    {
        $placement = Placement::where('category','rank_holder')->get();

        return new PlacementCollection($placement);
    }

    public function getAllIndiaPlacements()
    {
        $placement = Placement::where('category','all_india_rank')->get();

        return new PlacementCollection($placement);
    }
}