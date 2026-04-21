@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@include('pages.agents.style')


@section('content')

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-users"></i></div>
        <div>
            <div class="stat-value">{{ $totalAgents }}</div>
            <div class="stat-label">Total Agents</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-user-check"></i></div>
        <div>
            <div class="stat-value">{{ $activeAgents }}</div>
            <div class="stat-label">Active Agents</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon grey"><i class="fas fa-user-slash"></i></div>
        <div>
            <div class="stat-value">{{ $inactiveAgents }}</div>
            <div class="stat-label">Inactive Agents</div>
        </div>
    </div>


</div>

{{-- Table Card --}}
<div class="card">

    {{-- Filter Bar --}}
    <form method="GET" action="">
        <div class="filter-bar">

            <div class="filter-group" style="flex:1;min-width:200px;">
                <div class="filter-label">Search</div>
                <input type="text" name="search" class="filter-control"
                    placeholder="Name, email, mobile, ID…"
                    value="{{ request('search') }}">
            </div>

            <div class="filter-group">
                <div class="filter-label">Status</div>
                <select name="status" class="filter-control">
                    <option value="">All Status</option>
                    <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="filter-group">
                <div class="filter-label">Date From</div>
                <input type="date" name="date_from" class="filter-control"
                    value="{{ request('date_from') }}">
            </div>

            <div class="filter-group">
                <div class="filter-label">Date To</div>
                <input type="date" name="date_to" class="filter-control"
                    value="{{ request('date_to') }}">
            </div>

            <div class="filter-group">
                <div class="filter-label">Sort By</div>
                <select name="sort_by" class="filter-control">
                    <option value="created_at" {{ request('sort_by','created_at') === 'created_at' ? 'selected' : '' }}>Date Created</option>
                    <option value="name"       {{ request('sort_by') === 'name'       ? 'selected' : '' }}>Name</option>
                    <option value="agent_id"   {{ request('sort_by') === 'agent_id'   ? 'selected' : '' }}>Agent ID</option>
                    <option value="status"     {{ request('sort_by') === 'status'     ? 'selected' : '' }}>Status</option>
                </select>
            </div>

            <div class="filter-group">
                <div class="filter-label">Order</div>
                <select name="sort_order" class="filter-control">
                    <option value="desc" {{ request('sort_order','desc') === 'desc' ? 'selected' : '' }}>Newest First</option>
                    <option value="asc"  {{ request('sort_order') === 'asc'  ? 'selected' : '' }}>Oldest First</option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <a href="" class="btn btn-secondary btn-sm">
                    <i class="fas fa-times"></i> Reset
                </a>
                 <a href="{{ route('admin.agents.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus"></i> Add Agent
    </a>
            </div>
        </div>
    </form>

    {{-- Table --}}
    <div class="table-wrap">
        @if($agents->isEmpty())
            <div class="empty-state">
                <i class="fas fa-users-slash"></i>
                <p>No agents found. <a href="/admin/agents/create" style="color:var(--accent);">Add the first agent</a>.</p>
            </div>
        @else
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Agent ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($agents as $index => $agent)
                <tr>
                    <td style="color:var(--muted);">{{ $agents->firstItem() + $index }}</td>
                    <td>
                        <span class="agent-id-chip">
                            <i class="fas fa-id-badge" style="font-size:10px;"></i>
                            {{ $agent->agent_id }}
                        </span>
                    </td>
                    <td style="font-weight:500;">{{ $agent->name }}</td>
                    <td style="color:var(--muted);">{{ $agent->email }}</td>
                    <td>{{ $agent->mobile_number }}</td>
                    <td>
                        <span class="badge badge-{{ $agent->status }}">
                            {{ ucfirst($agent->status) }}
                        </span>
                    </td>
                    <td style="color:var(--muted);">{{ $agent->created_at->format('d M Y') }}</td>
                    <td>
                        <div style="display:flex;gap:6px;justify-content:flex-end;">
                            <a href="{{ route('admin.agents.show', $agent) }}"
                               class="btn btn-secondary btn-sm btn-icon" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.agents.edit', $agent) }}"
                               class="btn btn-secondary btn-sm btn-icon" title="Edit">
                                <i class="fas fa-pen"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.agents.toggle-status', $agent) }}" style="display:inline;">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-icon
                                    {{ $agent->status === 'active' ? 'btn-danger' : 'btn-success' }}"
                                    title="{{ $agent->status === 'active' ? 'Deactivate' : 'Activate' }}">
                                    <i class="fas {{ $agent->status === 'active' ? 'fa-ban' : 'fa-check' }}"></i>
                                </button>
                            </form>
                            <button class="btn btn-danger btn-sm btn-icon" title="Delete"
                                onclick="confirmDelete('{{ route('admin.agents.destroy', $agent) }}')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

    {{-- Pagination --}}
    @if($agents->hasPages())
    <div class="pagination-wrap">
        <div class="pagination-info">
            Showing {{ $agents->firstItem() }}–{{ $agents->lastItem() }} of {{ $agents->total() }} agents
        </div>
        <div class="pagination">
            {{ $agents->links() }}
        </div>
    </div>
    @endif
</div>
</div>
</main>

@endsection
