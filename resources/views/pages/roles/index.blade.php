@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')

<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0 fw-bold">Roles</h4>
            <p class="text-muted small mb-0">Manage roles and their permissions</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.roles.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-people me-1"></i> Assign to Users
            </a>
            <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> New Role
            </a>
        </div>
    </div>

    @include('pages.roles.alerts')

    {{-- Search --}}
    <form method="GET" class="mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control"
                           placeholder="Search roles…"
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-secondary">Search</button>
                @if(request('search'))
                    <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary">Clear</a>
                @endif
            </div>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <span class="fw-semibold">
                All Roles 
                <span class="text-muted fw-normal small ms-1">({{ $roles->count() }})</span>
            </span>
        </div>

        @if($roles->isEmpty())
            <div class="card-body text-center py-5">
                <i class="bi bi-shield-x fs-1 text-muted d-block mb-3"></i>
                <p class="text-muted mb-3">No roles found.</p>
                <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">Create First Role</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Role Name</th>
                            <th>Guard</th>
                            <th>Permissions</th>
                            <th>Users</th>
                            <th>Created</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($roles as $role)
                        @php
                            $isSystem = in_array($role->name, ['super-admin', 'admin']);
                            $colors   = ['super-admin'=>'danger','admin'=>'primary','staff'=>'info','student'=>'success'];
                            $color    = $colors[$role->name] ?? 'secondary';
                        @endphp
                        <tr>
                            <td class="text-muted small">{{ $role->id }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-{{ $color }}-subtle text-{{ $color }}
                                                 border border-{{ $color }}-subtle px-3 py-2"
                                          style="font-size:13px;">
                                        {{ $role->name }}
                                    </span>
                                    @if($isSystem)
                                        <span class="badge bg-secondary-subtle text-secondary border"
                                              style="font-size:10px;">
                                            System
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td><code class="small text-muted">{{ $role->guard_name }}</code></td>
                            <td>
                                <a href="{{ route('admin.roles.edit', $role) }}"
                                   class="badge bg-primary-subtle text-primary border border-primary-subtle
                                          text-decoration-none">
                                    <i class="bi bi-key me-1"></i>
                                    {{ $role->permissions_count }} permissions
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('admin.users.roles.index', ['role' => $role->name]) }}"
                                   class="badge bg-success-subtle text-success border border-success-subtle
                                          text-decoration-none">
                                    <i class="bi bi-people me-1"></i>
                                    {{ $role->users_count }} users
                                </a>
                            </td>
                            <td class="text-muted small">{{ $role->created_at->format('d M Y') }}</td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.roles.show', $role) }}"
                                       class="btn btn-outline-secondary" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.roles.edit', $role) }}"
                                       class="btn btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @if(!$isSystem)
                                        <button class="btn btn-outline-danger" title="Delete"
                                                onclick="confirmDelete('{{ route('admin.roles.destroy',$role) }}','{{ $role->name }}')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @else
                                        <button class="btn btn-outline-secondary" disabled title="System role">
                                            <i class="bi bi-lock"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{--  @if($roles->hasPages())  --}}
            <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    Showing {{ $roles->firstItem() }}–{{ $roles->lastItem() }} of {{ $roles->total() }}
                </small>
                {{ $roles->withQueryString()->links() }}
            </div>
            {{--  @endif  --}}
        @endif
    </div>
</div>

{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Delete Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-muted pt-0">
                Delete role <strong id="deleteRoleName" class="text-dark"></strong>?
                All users with this role will have it removed.
            </div>
            <div class="modal-footer border-0">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Role</button>
                </form>
            </div>
        </div>
    </div>
</div>

</div>
</main>

@push('scripts')
<script>
function confirmDelete(url, name) {
    document.getElementById('deleteForm').action = url;
    document.getElementById('deleteRoleName').textContent = '"' + name + '"';
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
@endpush
@endsection
