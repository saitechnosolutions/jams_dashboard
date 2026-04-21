@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')


<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0 fw-bold">Edit Permission</h4>
            <p class="text-muted small mb-0">
                Editing <code>{{ $permission->name }}</code>
            </p>
        </div>
        <a href="{{ route('admin.permissions.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    {{--  @include('pages.roles._alerts')  --}}

    <div class="row g-4 justify-content-center">
        <div class="col-lg-5">

            {{-- Edit name --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-key text-primary me-2"></i>Permission Name
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST"
                          action="{{ route('admin.permissions.update', $permission) }}">
                        @csrf @method('PUT')

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $permission->name) }}"
                                   autofocus>
                            <div class="form-text">
                                Changing this will affect all roles that have this permission.
                            </div>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.permissions.index') }}"
                               class="btn btn-outline-secondary flex-fill">Cancel</a>
                            <button type="submit" class="btn btn-primary flex-fill">
                                <i class="bi bi-check-lg me-1"></i> Update
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            {{-- Roles that use this permission --}}
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-shield text-primary me-2"></i>
                        Used by Roles
                        <span class="badge bg-primary ms-1">{{ count($assignedRoleIds) }}</span>
                    </h6>
                </div>
                @if(empty($assignedRoleIds))
                    <div class="card-body text-center text-muted small py-4">
                        No roles have this permission yet.
                    </div>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($roles->whereIn('id', $assignedRoleIds) as $r)
                        @php $rc = ['super-admin'=>'danger','admin'=>'primary','staff'=>'info','student'=>'success'][$r->name] ?? 'secondary'; @endphp
                        <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                            <span class="badge bg-{{ $rc }}-subtle text-{{ $rc }}
                                         border border-{{ $rc }}-subtle px-3">
                                {{ $r->name }}
                            </span>
                            <a href="{{ route('admin.roles.edit', $r) }}"
                               class="btn btn-sm btn-outline-secondary py-0 px-2"
                               style="font-size:11px;">Edit Role</a>
                        </li>
                        @endforeach
                    </ul>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection
