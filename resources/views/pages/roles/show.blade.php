@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')


<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0 fw-bold text-capitalize">{{ $role->name }}</h4>
            <p class="text-muted small mb-0">
                {{ $role->permissions->count() }} permissions ·
                {{ $role->users()->count() }} users
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    @include('pages.roles.alerts')

    <div class="row g-4">

        {{-- Permissions grouped by module --}}
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-key text-primary me-2"></i>
                        Assigned Permissions
                        <span class="badge bg-primary ms-1">{{ $role->permissions->count() }}</span>
                    </h6>
                </div>
                <div class="card-body">
                    @php
                        $grouped = $role->permissions->groupBy(fn($p) => ucfirst(explode('.',$p->name)[0]));
                        $actionColors = ['view'=>'success','create'=>'primary','edit'=>'warning',
                                         'delete'=>'danger','approve'=>'info','reject'=>'secondary'];
                    @endphp

                    @forelse($grouped as $module => $perms)
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="bg-primary rounded-2 d-flex align-items-center justify-content-center"
                                 style="width:26px;height:26px;">
                                <i class="bi bi-puzzle-fill text-white" style="font-size:11px;"></i>
                            </div>
                            <span class="fw-bold small">{{ $module }}</span>
                            <hr class="flex-grow-1 my-0">
                        </div>
                        <div class="d-flex flex-wrap gap-1 ms-2">
                            @foreach($perms as $perm)
                            @php
                                $action = explode('.', $perm->name)[1] ?? $perm->name;
                                $ac = $actionColors[$action] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $ac }}-subtle text-{{ $ac }}
                                         border border-{{ $ac }}-subtle px-2 py-1"
                                  style="font-size:12px;">
                                {{ $action }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                    @empty
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-key fs-2 d-block mb-2"></i>
                            No permissions assigned.
                            <a href="{{ route('admin.roles.edit', $role) }}">Assign permissions →</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Users with this role --}}
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-people text-primary me-2"></i>Users
                        <span class="badge bg-primary ms-1">{{ $users->total() }}</span>
                    </h6>
                    <a href="{{ route('admin.users.roles.index', ['role' => $role->name]) }}"
                       class="btn btn-sm btn-outline-secondary">Manage</a>
                </div>
                @if($users->isEmpty())
                    <div class="card-body text-center text-muted py-4 small">
                        No users have this role yet.
                    </div>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($users as $u)
                        <li class="list-group-item d-flex align-items-center gap-2 py-2 px-3">
                            <div class="rounded-circle bg-primary-subtle d-flex align-items-center
                                        justify-content-center fw-bold text-primary flex-shrink-0"
                                 style="width:32px;height:32px;font-size:13px;">
                                {{ strtoupper(substr($u->name, 0, 1)) }}
                            </div>
                            <div class="overflow-hidden">
                                <div class="small fw-semibold text-truncate">{{ $u->name }}</div>
                                <div class="text-muted text-truncate" style="font-size:11px;">
                                    {{ $u->email }}
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                    @if($users->hasPages())
                    <div class="card-footer bg-white py-2">
                        {{ $users->links() }}
                    </div>
                    @endif
                @endif
            </div>
        </div>

    </div>
</div>
</div>
</main>
@endsection
