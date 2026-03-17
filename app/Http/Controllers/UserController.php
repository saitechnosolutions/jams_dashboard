<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class UserController extends Controller
{
    // ── Index ─────────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = User::with('roles');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('mobile_number', 'like', "%{$s}%");
            });
        }

        if ($request->filled('role')) {
            $query->role($request->role);
        }

        $users = $query->latest()->paginate(15)->withQueryString();
        $roles = Role::orderBy('name')->get();

        $stats = [
            'total'  => User::count(),
            'active' => User::whereNotNull('email_verified_at')->count(),
        ];

        return view('pages.users.index', compact('users', 'roles', 'stats'));
    }

    // ── Create ────────────────────────────────────────────────────────────────
    public function create()
    {
        $roles = Role::orderBy('name')->get();
        return view('pages.users.create', compact('roles'));
    }

    // ── Store ─────────────────────────────────────────────────────────────────
    public function store(UserRequest $request)
    {
        $user = User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'mobile_number' => $request->mobile_number,
            'date_of_birth' => $request->date_of_birth,
            'password'      => Hash::make($request->password),
        ]);

        // Assign role if selected
        if ($request->filled('role')) {
            $user->assignRole($request->role);
        }

        return redirect()->route('admin.users.index')
            ->with('success', "User \"{$user->name}\" created successfully.");
    }

    // ── Show ──────────────────────────────────────────────────────────────────
    public function show(User $user)
    {
        $user->load('roles', 'permissions');
        return view('pages.users.show', compact('user'));
    }

    // ── Edit ──────────────────────────────────────────────────────────────────
    public function edit(User $user)
    {
        $roles       = Role::orderBy('name')->get();
        $currentRole = $user->roles->first()?->name;
        return view('pages.users.edit', compact('user', 'roles', 'currentRole'));
    }

    // ── Update ────────────────────────────────────────────────────────────────
    public function update(UserRequest $request, User $user)
    {
        $data = [
            'name'          => $request->name,
            'email'         => $request->email,
            'mobile_number' => $request->mobile_number,
            'date_of_birth' => $request->date_of_birth,
        ];

        // Only update password if a new one is provided
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        // Sync role — syncRoles replaces all existing roles
        if ($request->filled('role')) {
            $user->syncRoles([$request->role]);
        } else {
            $user->syncRoles([]); // Remove all roles if none selected
        }

        // Clear spatie permission cache
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('admin.users.index')
            ->with('success', "User \"{$user->name}\" updated successfully.");
    }

    // ── Destroy ───────────────────────────────────────────────────────────────
    public function destroy(User $user)
    {
        // Prevent self-delete
        if ($user->id === Auth::user()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "User \"{$user->name}\" deleted successfully.");
    }
}