@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')

<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0 fw-bold">Edit Role</h4>
            <p class="text-muted small mb-0">
                Modify permissions for
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-1">
                    {{ $role->name }}
                </span>
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.roles.show', $role) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-eye me-1"></i> View
            </a>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    @include('pages.roles.alerts')

    <form method="POST" action="{{ route('admin.roles.update', $role) }}">
        @csrf @method('PUT')

        <div class="row g-4">

            {{-- Left: Role details --}}
            <div class="col-lg-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-semibold">
                            <i class="bi bi-shield text-primary me-2"></i>Role Details
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Role Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $role->name) }}"
                                   {{ in_array($role->name, ['super-admin']) ? 'readonly' : '' }}>
                            @if(in_array($role->name, ['super-admin']))
                                <div class="form-text text-warning">
                                    <i class="bi bi-lock me-1"></i> System role name cannot be changed.
                                </div>
                            @endif
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold text-muted small">Guard</label>
                            <div><code>{{ $role->guard_name }}</code></div>
                        </div>
                    </div>
                </div>

                {{-- Stats --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Permissions assigned</span>
                            <span class="fw-bold text-primary">{{ count($assignedIds) }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Users with this role</span>
                            <a href="{{ route('admin.users.roles.index', ['role' => $role->name]) }}"
                               class="fw-bold text-success text-decoration-none">
                                {{ $role->users()->count() }}
                            </a>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Save Changes
                    </button>
                    <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>

            {{-- Right: Permission matrix --}}
            <div class="col-lg-8">
                @include('pages.roles.permissionmatrix')
            </div>

        </div>
    </form>
</div>
</div>
</main>
@endsection
