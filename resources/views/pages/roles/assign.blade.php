@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')



<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0 fw-bold">Assign Roles</h4>
            <p class="text-muted small mb-0">
                Managing roles for
                <strong>{{ $user->name }}</strong> · {{ $user->email }}
            </p>
        </div>
        <a href="{{ route('admin.users.roles.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    @include('admin.roles._alerts')

    <div class="row g-4 justify-content-center">
        <div class="col-lg-6">

            {{-- User info card --}}
            <div class="card shadow-sm mb-4">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center
                                text-white fw-bold flex-shrink-0"
                         style="width:52px;height:52px;font-size:20px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="fw-bold fs-6">{{ $user->name }}</div>
                        <div class="text-muted small">{{ $user->email }}</div>
                        <div class="mt-1">
                            @forelse($user->roles as $r)
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle me-1">
                                    {{ $r->name }}
                                </span>
                            @empty
                                <span class="text-muted small">No roles assigned</span>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            {{-- Role assignment form --}}
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-shield-check text-primary me-2"></i>Select Roles
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST"
                          action="{{ route('admin.users.roles.update', $user) }}">
                        @csrf @method('PUT')

                        <div class="d-flex flex-column gap-3">
                            @foreach($roles as $role)
                            @php
                                $rc = ['super-admin'=>'danger','admin'=>'primary','staff'=>'info','student'=>'success'][$role->name] ?? 'secondary';
                                $isAssigned = in_array($role->id, $userRoleIds);
                            @endphp
                            <div class="border rounded-3 p-3
                                        {{ $isAssigned ? 'border-'.$rc.' bg-'.$rc.'-subtle' : '' }}"
                                 style="transition:.15s;">
                                <div class="form-check d-flex align-items-center gap-3 m-0">
                                    <input class="form-check-input flex-shrink-0"
                                           type="checkbox"
                                           name="roles[]"
                                           value="{{ $role->id }}"
                                           id="role_{{ $role->id }}"
                                           {{ $isAssigned ? 'checked' : '' }}
                                           style="width:20px;height:20px;">
                                    <label class="form-check-label w-100" for="role_{{ $role->id }}"
                                           style="cursor:pointer;">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <span class="badge bg-{{ $rc }}-subtle text-{{ $rc }}
                                                             border border-{{ $rc }}-subtle px-3 py-1"
                                                      style="font-size:13px;">
                                                    {{ $role->name }}
                                                </span>
                                            </div>
                                            <div class="text-muted small text-end">
                                                {{ $role->permissions()->count() }} permissions
                                            </div>
                                        </div>
                                        {{-- Show permissions preview --}}
                                        @php
                                            $perms = $role->permissions->pluck('name')->map(fn($n) => explode('.',$n)[1] ?? $n)->unique();
                                        @endphp
                                        @if($perms->isNotEmpty())
                                        <div class="mt-1 d-flex flex-wrap gap-1">
                                            @foreach($perms->take(8) as $p)
                                                <span class="badge bg-light text-muted border"
                                                      style="font-size:10px;">{{ $p }}</span>
                                            @endforeach
                                            @if($perms->count() > 8)
                                                <span class="badge bg-light text-muted border"
                                                      style="font-size:10px;">+{{ $perms->count() - 8 }} more</span>
                                            @endif
                                        </div>
                                        @endif
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary flex-fill">
                                <i class="bi bi-check-lg me-1"></i> Save Roles
                            </button>
                            <a href="{{ route('admin.users.roles.index') }}"
                               class="btn btn-outline-secondary">Cancel</a>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
