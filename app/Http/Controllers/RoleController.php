<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    // ── Index ─────────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Role::withCount(['permissions', 'users']);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $roles = $query->latest()->paginate(15)->withQueryString();

        return view('pages.roles.index', compact('roles'));
    }

    // ── Create ────────────────────────────────────────────────────────────────
    public function create()
    {
        // Group permissions by module prefix (e.g. "applications.view" → "applications")
        $permissions = Permission::orderBy('name')->get()->groupBy(function ($p) {
            return ucfirst(explode('.', $p->name)[0]);
        });

        return view('pages.roles.create', compact('permissions'));
    }

    // ── Store ─────────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100|unique:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = Role::create([
            'name'       => strtolower(trim($request->name)),
            'guard_name' => 'web',
        ]);

        if ($request->filled('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('admin.roles.index')
            ->with('success', "Role \"{$role->name}\" created successfully.");
    }

    // ── Show ──────────────────────────────────────────────────────────────────
    public function show(Role $role)
    {
        $role->load('permissions');
        $users = $role->users()->paginate(10);
        return view('pages.roles.show', compact('role', 'users'));
    }

    // ── Edit ──────────────────────────────────────────────────────────────────
    public function edit(Role $role)
    {
        $permissions = Permission::orderBy('name')->get()->groupBy(function ($p) {
            return ucfirst(explode('.', $p->name)[0]);
        });

        $assignedIds = $role->permissions->pluck('id')->toArray();

        return view('pages.roles.edit', compact('role', 'permissions', 'assignedIds'));
    }

    // ── Update ────────────────────────────────────────────────────────────────
   public function update(Request $request, Role $role)
{

    $request->validate([
        'name'          => 'required|string|max:100|unique:roles,name,' . $role->id,
        'permissions'   => 'nullable|array',
        'permissions.*' => 'exists:permissions,id',
    ]);

    $role->update([
        'name' => strtolower(trim($request->name)),
    ]);

    $permissions = Permission::whereIn('id', $request->permissions ?? [])->get();

    $role->syncPermissions($permissions);

    return redirect()->route('admin.roles.index')
        ->with('success', "Role \"{$role->name}\" updated successfully.");
}

    // ── Destroy ───────────────────────────────────────────────────────────────
    public function destroy(Role $role)
    {
        if (in_array($role->name, ['super-admin', 'admin'])) {
            return back()->with('error', "The \"{$role->name}\" role cannot be deleted.");
        }

        // Remove role from all users before deleting
        $role->users()->each(fn ($u) => $u->removeRole($role));
        $role->delete();

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role deleted successfully.');
    }
}
