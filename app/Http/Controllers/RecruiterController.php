<?php

namespace App\Http\Controllers;

use App\Models\Recruiter;
use App\Http\Requests\RecruiterRequest;
use App\Http\Resources\RecruiterCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RecruiterController extends Controller
{
    // ─────────────────────────────────────────
    // INDEX
    // GET /recruiters
    // ─────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Recruiter::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('company_name', 'like', "%$s%")
                  ->orWhere('description', 'like', "%$s%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $recruiters = $query
            ->orderBy('sort_order')
            ->orderBy('company_name')
            ->paginate(12)
            ->withQueryString();

        return view('pages.recruiters.index', compact('recruiters'));
    }

    // ─────────────────────────────────────────
    // CREATE
    // GET /recruiters/create
    // ─────────────────────────────────────────
    public function create()
    {
        return view('pages.recruiters.create');
    }

    // ─────────────────────────────────────────
    // STORE
    // POST /recruiters
    // ─────────────────────────────────────────
    public function store(RecruiterRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('company_logo')) {
            $data['company_logo'] = $request->file('company_logo')
                ->store('recruiters/logos', 'public');
        }

        $data['is_active']  = $request->boolean('is_active', true);
        $data['sort_order'] = $request->input('sort_order', 0);

        Recruiter::create($data);

        return redirect()
            ->route('recruiters.index')
            ->with('success', 'Recruiter added successfully.');
    }

    // ─────────────────────────────────────────
    // SHOW
    // GET /recruiters/{recruiter}
    // ─────────────────────────────────────────
    public function show(Recruiter $recruiter)
    {
        return view('pages.recruiters.show', compact('recruiter'));
    }

    // ─────────────────────────────────────────
    // EDIT
    // GET /recruiters/{recruiter}/edit
    // ─────────────────────────────────────────
    public function edit(Recruiter $recruiter)
    {
        return view('pages.recruiters.edit', compact('recruiter'));
    }

    // ─────────────────────────────────────────
    // UPDATE
    // PUT /recruiters/{recruiter}
    // ─────────────────────────────────────────
    public function update(RecruiterRequest $request, Recruiter $recruiter)
    {
        $data = $request->validated();

        if ($request->hasFile('company_logo')) {
            // Delete old logo
            if ($recruiter->company_logo) {
                Storage::disk('public')->delete($recruiter->company_logo);
            }
            $data['company_logo'] = $request->file('company_logo')
                ->store('recruiters/logos', 'public');
        } else {
            unset($data['company_logo']); // keep existing
        }

        $data['is_active']  = $request->boolean('is_active', false);
        $data['sort_order'] = $request->input('sort_order', 0);

        $recruiter->update($data);

        return redirect()
            ->route('recruiters.index')
            ->with('success', 'Recruiter updated successfully.');
    }

    // ─────────────────────────────────────────
    // DESTROY
    // DELETE /recruiters/{recruiter}
    // ─────────────────────────────────────────
    public function destroy(Recruiter $recruiter)
    {
        if ($recruiter->company_logo) {
            Storage::disk('public')->delete($recruiter->company_logo);
        }

        $recruiter->delete();

        return redirect()
            ->route('recruiters.index')
            ->with('success', 'Recruiter deleted successfully.');
    }

    // ─────────────────────────────────────────
    // TOGGLE STATUS
    // PATCH /recruiters/{recruiter}/toggle
    // ─────────────────────────────────────────
    public function toggle(Recruiter $recruiter)
    {
        $recruiter->update(['is_active' => !$recruiter->is_active]);

        return back()->with('success',
            $recruiter->company_name . ' marked as ' .
            ($recruiter->is_active ? 'Active' : 'Inactive') . '.');
    }

    public function getRecruiters()
    {
        $recruiters = Recruiter::get();

        return new RecruiterCollection($recruiters);
    }

    public function getRecruitersCampusInterview()
    {
        $recruiters = Recruiter::where('category', 'campus_interview')->get();

        return new RecruiterCollection($recruiters);
    }

    public function getRecruitersPrestigeSupporter()
    {
        $recruiters = Recruiter::where('category', 'prestige_supporters')->get();

        return new RecruiterCollection($recruiters);
    }


}