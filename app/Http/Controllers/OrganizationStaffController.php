<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrganizationStaffRequest;
use App\Http\Requests\UpdateOrganizationStaffRequest;
use App\Http\Resources\OrganizationStaffCollection;
use App\Models\OrganizationStaff;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OrganizationStaffController extends Controller
{
    // Uncomment to enforce Spatie permissions globally on this controller:
    // public function __construct()
    // {
    //     $this->middleware('permission:view organization_staff')->only(['index', 'show']);
    //     $this->middleware('permission:create organization_staff')->only(['create', 'store']);
    //     $this->middleware('permission:edit organization_staff')->only(['edit', 'update']);
    //     $this->middleware('permission:delete organization_staff')->only(['destroy']);
    // }

    public function index(): View
    {
        $staffList = OrganizationStaff::latest()->paginate(10);

        return view('pages.organization_staff.index', compact('staffList'));
    }

    public function create(): View
    {
        $categories = OrganizationStaff::CATEGORIES;

        return view('pages.organization_staff.create', compact('categories'));
    }

    public function store(StoreOrganizationStaffRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('organization_staff', 'public');
        }

        OrganizationStaff::create($data);

        return redirect()
            ->route('organization-staff.index')
            ->with('success', 'Staff member created successfully.');
    }

    public function show(OrganizationStaff $organizationStaff): View
    {
        return view('pages.organization_staff.show', compact('organizationStaff'));
    }

    public function edit(OrganizationStaff $organizationStaff): View
    {
        $categories = OrganizationStaff::CATEGORIES;

        return view('pages.organization_staff.edit', compact('organizationStaff', 'categories'));
    }

    public function update(UpdateOrganizationStaffRequest $request, OrganizationStaff $organizationStaff): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            // Delete old image
            if ($organizationStaff->image) {
                Storage::disk('public')->delete($organizationStaff->image);
            }
            $data['image'] = $request->file('image')->store('organization_staff', 'public');
        }

        $organizationStaff->update($data);

        return redirect()
            ->route('organization-staff.index')
            ->with('success', 'Staff member updated successfully.');
    }

    public function destroy(OrganizationStaff $organizationStaff): RedirectResponse
    {
        if ($organizationStaff->image) {
            Storage::disk('public')->delete($organizationStaff->image);
        }

        $organizationStaff->delete();

        return redirect()
            ->route('organization-staff.index')
            ->with('success', 'Staff member deleted successfully.');
    }

    public function organizationStaff()
    {
        $organizationStaff = OrganizationStaff::get();

        return new OrganizationStaffCollection($organizationStaff);
    }
}
