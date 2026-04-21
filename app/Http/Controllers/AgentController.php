<?php

namespace App\Http\Controllers;

use App\Http\Requests\AgentRequest;
use App\Models\Agent;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AgentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Agent::query();

        if ($request->filled('status')) {
            $query->status($request->status);
        }
        if ($request->filled('search')) {
            $query->search($request->search);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $sortBy    = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $allowedSorts = ['name', 'email', 'agent_id', 'status', 'created_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder === 'asc' ? 'asc' : 'desc');
        }

        $agents         = $query->paginate(10)->withQueryString();
        $totalAgents    = Agent::count();
        $activeAgents   = Agent::where('status', 'active')->count();
        $inactiveAgents = Agent::where('status', 'inactive')->count();

        return view('pages.agents.index', compact('agents', 'totalAgents', 'activeAgents', 'inactiveAgents'));
    }

    public function create(): View
    {
        $previewId = Agent::generateAgentId();
        return view('pages.agents.create', compact('previewId'));
    }

    public function store(AgentRequest $request): RedirectResponse
    {
        $agent = Agent::create($request->validated());

         $user = User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'mobile_number' => $request->mobile_number,
            'password'      => Hash::make($request->password),
            'user_type'      => 'agent',
            'otp_verfication_status' => 'verified'
        ]);


            $user->assignRole('agent');



        return redirect()
            ->route('admin.agents.show', $agent)
            ->with('success', "Agent {$agent->agent_id} created successfully.");
    }

    public function show(Agent $agent): View
    {
        return view('pages.agents.show', compact('agent'));
    }

    public function edit(Agent $agent): View
    {
        return view('pages.agents.edit', compact('agent'));
    }

    public function update(AgentRequest $request, Agent $agent): RedirectResponse
    {
        $data = $request->validated();

        // Only update password if a new one was provided
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $agent->update($data);

        return redirect()
            ->route('admin.agents.show', $agent)
            ->with('success', "Agent {$agent->agent_id} updated successfully.");
    }

    public function destroy(Agent $agent): RedirectResponse
    {
        $agentId = $agent->agent_id;
        $agent->delete();

        return redirect()
            ->route('admin.agents.index')
            ->with('success', "Agent {$agentId} has been deleted.");
    }

    public function toggleStatus(Agent $agent): RedirectResponse
    {
        $agent->update([
            'status' => $agent->status === 'active' ? 'inactive' : 'active',
        ]);

        return back()->with('success', "Agent status updated to {$agent->status}.");
    }
}
