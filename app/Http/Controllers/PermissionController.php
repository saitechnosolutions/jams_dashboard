<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    // ── Index ─────────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Permission::withCount('roles');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('module')) {
            $query->where('name', 'like', $request->module . '.%');
        }

        $permissions = $query->orderBy('name')->paginate(20)->withQueryString();

        // Distinct modules for filter
        $modules = Permission::all()->map(function ($p) {
            return ucfirst(explode('.', $p->name)[0]);
        })->unique()->sort()->values();

        return view('pages.permissions.index', compact('permissions', 'modules'));
    }

    // ── Create ────────────────────────────────────────────────────────────────
    public function create()
    {
        // Existing modules as suggestions
        $modules = Permission::all()->map(function ($p) {
            return explode('.', $p->name)[0];
        })->unique()->sort()->values();

        return view('pages.permissions.create', compact('modules'));
    }

    // ── Store ─────────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:150|unique:permissions,name',
            'guard_name' => 'nullable|string|max:50',
        ]);

        // Normalize: lowercase and trim
        $name = strtolower(trim($request->name));

        Permission::create([
            'name'       => $name,
            'guard_name' => $request->guard_name ?: 'web',
        ]);

        return redirect()->route('admin.permissions.index')
            ->with('success', "Permission \"{$name}\" created successfully.");
    }

    // ── Edit ──────────────────────────────────────────────────────────────────
    public function edit(Permission $permission)
    {
        $roles = Role::orderBy('name')->get();
        $assignedRoleIds = $permission->roles->pluck('id')->toArray();

        return view('pages.permissions.edit', compact('permission', 'roles', 'assignedRoleIds'));
    }

    // ── Update ────────────────────────────────────────────────────────────────
    public function update(Request $request, Permission $permission)
    {
        $request->validate([
            'name' => 'required|string|max:150|unique:permissions,name,' . $permission->id,
        ]);

        $permission->update([
            'name' => strtolower(trim($request->name)),
        ]);

        return redirect()->route('admin.permissions.index')
            ->with('success', "Permission \"{$permission->name}\" updated successfully.");
    }

    // ── Destroy ───────────────────────────────────────────────────────────────
    public function destroy(Permission $permission)
    {
        // Revoke from all roles first
        $permission->roles()->detach();
        $permission->delete();

        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permission deleted successfully.');
    }

    // ── Bulk Create (create multiple at once) ─────────────────────────────────
    public function bulkStore(Request $request)
    {
        $request->validate([
            'module'  => 'required|string|max:50',
            'actions' => 'required|array|min:1',
            'actions.*' => 'string|in:view,create,edit,delete,approve,reject,export',
        ]);

        $module  = strtolower(trim($request->module));
        $created = [];

        foreach ($request->actions as $action) {
            $name = "{$module}.{$action}";
            if (!Permission::where('name', $name)->exists()) {
                Permission::create(['name' => $name, 'guard_name' => 'web']);
                $created[] = $name;
            }
        }

        if (empty($created)) {
            return back()->with('info', 'All selected permissions already exist.');
        }

        return redirect()->route('admin.permissions.index')
            ->with('success', count($created) . ' permissions created: ' . implode(', ', $created));
    }
}