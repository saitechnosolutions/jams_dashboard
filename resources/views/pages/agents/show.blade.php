@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')
@include('pages.agents.style')

@section('breadcrumb')
    <span style="color:var(--muted);">/</span>
    <span>{{ $agent->agent_id }}</span>
@endsection

@section('topbar-actions')
    <div style="display:flex;gap:8px;">
        <a href="{{ route('admin.agents.edit', $agent) }}" class="btn btn-primary">
            <i class="fas fa-pen"></i> Edit
        </a>
        <a href="{{ route('admin.agents.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
@endsection

@section('content')
<div style="max-width:720px;display:flex;flex-direction:column;gap:20px;">

    {{-- Header --}}
    <div class="card">
        <div class="card-body" style="display:flex;align-items:center;gap:20px;">
            <div style="width:64px;height:64px;border-radius:16px;
                        background:linear-gradient(135deg,rgba(59,130,246,.3),rgba(6,182,212,.2));
                        border:1px solid var(--border);
                        display:flex;align-items:center;justify-content:center;
                        font-size:26px;color:var(--accent);flex-shrink:0;">
                <i class="fas fa-user"></i>
            </div>
            <div style="flex:1;">
                <div style="font-family:var(--font-head);font-size:20px;font-weight:700;">{{ $agent->name }}</div>
                <div style="color:var(--muted);font-size:13px;margin-top:3px;">{{ $agent->email }}</div>
            </div>
            <div style="text-align:right;display:flex;flex-direction:column;align-items:flex-end;gap:8px;">
                <span class="agent-id-chip" style="font-size:14px;padding:6px 14px;">
                    <i class="fas fa-id-badge"></i> {{ $agent->agent_id }}
                </span>
                {{-- Status toggle inline --}}
                <form method="POST" action="{{ route('admin.agents.toggle-status', $agent) }}">
                    @csrf @method('PATCH')
                    <button type="submit"
                        class="badge badge-{{ $agent->status }}"
                        style="cursor:pointer;border:none;font-size:12px;padding:5px 12px;font-family:var(--font-body);"
                        title="Click to toggle status">
                        {{ ucfirst($agent->status) }}
                        <i class="fas fa-arrows-rotate" style="margin-left:4px;font-size:10px;opacity:.7;"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Details --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-info-circle" style="color:var(--accent);margin-right:8px;"></i>Agent Details</div>
        </div>
        <div class="card-body">
            <div class="detail-grid">

                <div class="detail-item">
                    <div class="detail-label"><i class="fas fa-id-badge" style="margin-right:5px;"></i>Agent ID</div>
                    <div class="detail-value" style="color:var(--accent);font-weight:700;letter-spacing:.5px;">{{ $agent->agent_id }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label"><i class="fas fa-circle-dot" style="margin-right:5px;"></i>Status</div>
                    <div class="detail-value">
                        <span class="badge badge-{{ $agent->status }}">{{ ucfirst($agent->status) }}</span>
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label"><i class="fas fa-user" style="margin-right:5px;"></i>Full Name</div>
                    <div class="detail-value">{{ $agent->name }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label"><i class="fas fa-envelope" style="margin-right:5px;"></i>Email Address</div>
                    <div class="detail-value">
                        <a href="mailto:{{ $agent->email }}" style="color:var(--accent2);text-decoration:none;">{{ $agent->email }}</a>
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label"><i class="fas fa-phone" style="margin-right:5px;"></i>Mobile Number</div>
                    <div class="detail-value">
                        <a href="tel:{{ $agent->mobile_number }}" style="color:var(--text);text-decoration:none;">{{ $agent->mobile_number }}</a>
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label"><i class="fas fa-lock" style="margin-right:5px;"></i>Password</div>
                    <div class="detail-value" style="color:var(--muted);letter-spacing:3px;font-size:16px;">••••••••</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label"><i class="fas fa-calendar-plus" style="margin-right:5px;"></i>Created At</div>
                    <div class="detail-value">{{ $agent->created_at->format('d M Y, h:i A') }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label"><i class="fas fa-calendar-check" style="margin-right:5px;"></i>Last Updated</div>
                    <div class="detail-value">{{ $agent->updated_at->format('d M Y, h:i A') }}</div>
                </div>

                <div class="detail-item" style="grid-column:1/-1;">
                    <div class="detail-label"><i class="fas fa-location-dot" style="margin-right:5px;"></i>Address</div>
                    <div class="detail-value" style="color:var(--muted);font-size:14px;line-height:1.6;">{{ $agent->address }}</div>
                </div>

            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-sliders" style="color:var(--accent);margin-right:8px;"></i>Actions</div>
        </div>
        <div class="card-body" style="display:flex;gap:10px;flex-wrap:wrap;">

            <a href="{{ route('admin.agents.edit', $agent) }}" class="btn btn-primary">
                <i class="fas fa-pen"></i> Edit Agent
            </a>

            <form method="POST" action="{{ route('admin.agents.toggle-status', $agent) }}">
                @csrf @method('PATCH')
                <button type="submit" class="btn {{ $agent->status === 'active' ? 'btn-danger' : 'btn-success' }}">
                    <i class="fas {{ $agent->status === 'active' ? 'fa-ban' : 'fa-check' }}"></i>
                    {{ $agent->status === 'active' ? 'Deactivate Agent' : 'Activate Agent' }}
                </button>
            </form>

            <button class="btn btn-danger"
                onclick="confirmDelete('{{ route('admin.agents.destroy', $agent) }}')">
                <i class="fas fa-trash"></i> Delete Agent
            </button>

        </div>
    </div>

</div>
</div>
</main>
@endsection
