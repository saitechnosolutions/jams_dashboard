<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;

class UserRoleController extends Controller
{
    // ── List users with their roles ───────────────────────────────────────────
   public function index(Request $request)
{
    $query = User::with('roles');

    if ($request->filled('search')) {
        $s = $request->search;
        $query->where(function ($q) use ($s) {
            $q->where('name', 'like', "%{$s}%")
              ->orWhere('email', 'like', "%{$s}%");
        });
    }

    if ($request->filled('role')) {
        $query->role($request->role);
    }

    $users = $query->latest()->paginate(15)->withQueryString();

    $roles = Role::orderBy('name')->paginate(10); // ✅ change here

    return view('pages.roles.index', compact('users', 'roles'));
}

    // ── Edit roles for a user ─────────────────────────────────────────────────
    public function edit(User $user)
    {
        $roles       = Role::orderBy('name')->get();
        $userRoleIds = $user->roles->pluck('id')->toArray();

        return view('pages.roles.assign', compact('user', 'roles', 'userRoleIds'));
    }

    // ── Assign roles to a user ────────────────────────────────────────────────
    public function update(Request $request, User $user)
    {
        $request->validate([
            'roles'   => 'nullable|array',
            'roles.*' => 'exists:roles,id',
        ]);

        $roles = Role::whereIn('id', $request->roles ?? [])->get();
        $user->syncRoles($roles);

        return redirect()->route('admin.roles.index')
            ->with('success', "Roles updated for {$user->name}.");
    }
}