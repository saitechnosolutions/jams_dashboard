<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Mail\WelcomeMail;
use App\Models\Agent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class UserController extends Controller
{
    // ── Index ─────────────────────────────────────────────────────────────────
    public function index(Request $request)
{
    $query = User::with(['roles', 'studentApplications'])
        ->where('user_type', '!=', 'student'); // apply once here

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

    // ✅ Apply same condition for stats also
    $stats = [
        'total'  => User::where('user_type', '!=', 'student')->count(),
        'active' => User::where('user_type', '!=', 'student')
                        ->whereNotNull('email_verified_at')
                        ->count(),
    ];

    return view('pages.users.index', compact('users', 'roles', 'stats'));
}

 public function getStudents(Request $request)
{

    $loggedUser = auth()->user();
    $roleName = $loggedUser->roles->first()->name ?? null;

    $query = User::with(['roles', 'studentApplications'])
        ->where('user_type', 'student');

    // ✅ Agent filter
    if ($roleName == 'agent') {
        $query->where('refered_agent_id', $loggedUser->id);
    }

    // 🔍 Search Filter
    if ($request->filled('search')) {
        $s = $request->search;
        $query->where(function ($q) use ($s) {
            $q->where('name', 'like', "%{$s}%")
              ->orWhere('email', 'like', "%{$s}%")
              ->orWhere('mobile_number', 'like', "%{$s}%");
        });
    }

    // 🎯 Role Filter
    if ($request->filled('role')) {
        $query->role($request->role);
    }

   if ($request->filled('student_type')) {

    if ($request->student_type === 'agent_refered_students') {
        $query->whereNotNull('refered_agent_id')
              ->where('refered_agent_id', '!=', ''); // handle empty string case

    } elseif ($request->student_type === 'direct_students') {
        $query->where(function ($q) {
            $q->whereNull('refered_agent_id')
              ->orWhere('refered_agent_id', '');
        });
    }
}

    // 📌 Application Status Filter
    if ($request->filled('application_status')) {
        if ($request->application_status == '0') {
            $query->doesntHave('studentApplications');
        } elseif ($request->application_status == '1') {
            $query->has('studentApplications');
        }
    }

    if ($request->filled('agent_id')) {
        $query->where('refered_agent_id', $request->agent_id);
    }



    // 📅 Date Filters
    if ($request->filled('date_from')) {
        $query->whereDate('created_at', '>=', $request->date_from);
    }

    if ($request->filled('date_to')) {
        $query->whereDate('created_at', '<=', $request->date_to);
    }

    $users = $query->latest()->paginate(15)->withQueryString();

    // ✅ Roles (optional filter for agent)
    $roles = Role::orderBy('name')->get();

    // 📊 Stats (Agent based filter apply pannalam)
    $statsQuery = User::where('user_type', 'student');

    if ($roleName == 'agent') {
        $statsQuery->where('refered_agent_id', $loggedUser->id);
    }

    $agents = User::where('user_type', 'agent')->get();

    $stats = [
        'applied_students' => (clone $statsQuery)->has('studentApplications')->count(),
        'not_applied_students' => (clone $statsQuery)->doesntHave('studentApplications')->count(),
        'total'  => (clone $statsQuery)->count(),
        'active' => (clone $statsQuery)->whereNotNull('email_verified_at')->count(),
    ];

    return view('pages.users.students', compact('users', 'roles', 'stats', 'agents'));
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

        $role = Auth::user()->roles->first(); // if using Spatie
            $roleName = $role ? $role->name : null;

        if ($request->role == 'student') {
            $password = Carbon::parse($request->date_of_birth)->format('d-m-Y');
            $userType = 'student';
        } else {
            $password = $request->password;
            $userType = null;
        }


        if($roleName == 'agent')
            {
                $agentId = Auth::user()->id;
            }
            else
                {
            $agentId = null;
                }

        $user = User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'mobile_number' => $request->mobile_number,
            'date_of_birth' => $request->date_of_birth,
            'password'      => Hash::make($password),
            'user_type'      => $userType ?? null,
            'otp_verfication_status' => 'verified',
            'refered_agent_id' => $agentId
        ]);

        if ($request->filled('role')) {
            $user->assignRole($request->role);
        }

        if ($request->role === 'student') {
            Mail::to($user->email)->send(new WelcomeMail($user));
        }

        if($roleName == 'agent')
            {
                    return redirect('/admin/students')->with('success', "Student \"{$user->name}\" created successfully.");
            }
            else
                {
                    return redirect()->route('admin.users.index')
            ->with('success', "User \"{$user->name}\" created successfully.");
                }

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