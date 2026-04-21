@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')
<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0 fw-bold">Permissions</h4>
            <p class="text-muted small mb-0">Manage all system permissions</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary btn-sm"
                    data-bs-toggle="modal" data-bs-target="#bulkModal">
                <i class="bi bi-stack me-1"></i> Bulk Create
            </button>
            <a href="{{ route('admin.permissions.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> New Permission
            </a>
        </div>
    </div>

    @include('pages.roles.alerts')

    {{-- Filters --}}
    <form method="GET" class="mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control"
                           placeholder="Search permissions…"
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="module" class="form-select">
                    <option value="">All Modules</option>
                    @foreach($modules as $mod)
                        <option value="{{ strtolower($mod) }}"
                            {{ request('module') === strtolower($mod) ? 'selected' : '' }}>
                            {{ $mod }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-secondary">Filter</button>
                @if(request()->hasAny(['search','module']))
                    <a href="{{ route('admin.permissions.index') }}" class="btn btn-outline-secondary">Clear</a>
                @endif
            </div>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <span class="fw-semibold">
                Permissions
                <span class="text-muted fw-normal small ms-1">({{ $permissions->total() }})</span>
            </span>
        </div>

        @if($permissions->isEmpty())
            <div class="card-body text-center py-5">
                <i class="bi bi-key fs-1 text-muted d-block mb-3"></i>
                <p class="text-muted mb-3">No permissions found.</p>
                <a href="{{ route('admin.permissions.create') }}" class="btn btn-primary">
                    Create First Permission
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Permission</th>
                            <th>Module</th>
                            <th>Action</th>
                            <th>Guard</th>
                            <th>Roles</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($permissions as $perm)
                        @php
                            $parts  = explode('.', $perm->name);
                            $module = ucfirst($parts[0] ?? $perm->name);
                            $action = $parts[1] ?? '';
                            $actionColors = ['view'=>'success','create'=>'primary','edit'=>'warning',
                                             'delete'=>'danger','approve'=>'info','reject'=>'secondary',
                                             'export'=>'dark'];
                            $ac = $actionColors[$action] ?? 'secondary';
                        @endphp
                        <tr>
                            <td>
                                <code class="small text-dark">{{ $perm->name }}</code>
                            </td>
                            <td>
                                <span class="badge bg-dark bg-opacity-10 text-dark border"
                                      style="font-size:11px;">
                                    {{ $module }}
                                </span>
                            </td>
                            <td>
                                @if($action)
                                <span class="badge bg-{{ $ac }}-subtle text-{{ $ac }}
                                             border border-{{ $ac }}-subtle"
                                      style="font-size:11px;">
                                    {{ $action }}
                                </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td><code class="small text-muted">{{ $perm->guard_name }}</code></td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                    {{ $perm->roles_count }} roles
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.permissions.edit', $perm) }}"
                                       class="btn btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button class="btn btn-outline-danger" title="Delete"
                                            onclick="confirmDelete('{{ route('admin.permissions.destroy',$perm) }}','{{ $perm->name }}')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($permissions->hasPages())
            <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    Showing {{ $permissions->firstItem() }}–{{ $permissions->lastItem() }} of {{ $permissions->total() }}
                </small>
                {{ $permissions->withQueryString()->links() }}
            </div>
            @endif
        @endif
    </div>
</div>

{{-- Bulk Create Modal --}}
<div class="modal fade" id="bulkModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-stack me-2 text-primary"></i>Bulk Create Permissions
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.permissions.bulk') }}">
                @csrf
                <div class="modal-body pt-0">
                    <p class="text-muted small">
                        Enter a module name and select actions to generate permissions automatically.
                        e.g. module <code>reports</code> + actions <code>view, export</code>
                        → creates <code>reports.view</code>, <code>reports.export</code>
                    </p>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Module Name <span class="text-danger">*</span></label>
                        <input type="text" name="module" class="form-control"
                               placeholder="e.g. reports, certificates, fees"
                               list="moduleList">
                        <datalist id="moduleList">
                            @foreach($modules as $mod)
                                <option value="{{ strtolower($mod) }}">
                            @endforeach
                        </datalist>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-semibold">Actions <span class="text-danger">*</span></label>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach(['view','create','edit','delete','approve','reject','export'] as $act)
                            @php
                                $ac2 = ['view'=>'success','create'=>'primary','edit'=>'warning',
                                        'delete'=>'danger','approve'=>'info','reject'=>'secondary','export'=>'dark'][$act];
                            @endphp
                            <div class="form-check m-0">
                                <input class="form-check-input"
                                       type="checkbox"
                                       name="actions[]"
                                       value="{{ $act }}"
                                       id="bulk_{{ $act }}"
                                       {{ in_array($act, ['view','create','edit','delete']) ? 'checked' : '' }}>
                                <label for="bulk_{{ $act }}"
                                       class="badge border px-3 py-2 cursor-pointer bulk-badge-{{ $act }}"
                                       style="cursor:pointer; font-size:13px;background-color:grey;width:70px"
                                       data-color="{{ $ac2 }}">
                                    {{ $act }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i> Generate Permissions
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Delete Permission</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-muted pt-0">
                Delete permission <strong id="deletePermName" class="text-dark"></strong>?
                It will be removed from all roles immediately.
            </div>
            <div class="modal-footer border-0">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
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
    document.getElementById('deletePermName').textContent = '"' + name + '"';
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

// Bulk modal badge toggle
document.querySelectorAll('[class*="bulk-badge-"]').forEach(label => {
    const color = label.dataset.color;
    const cb    = document.getElementById(label.getAttribute('for'));

    function updateStyle() {
        if (cb.checked) {
            label.className = label.className.replace(/bg-\w+-subtle|text-\w+|border-\w+-subtle/g, '').trim();
            label.classList.add('bg-' + color, 'text-white', 'border-' + color);
        } else {
            label.className = label.className.replace(/bg-\w+ |text-white|border-\w+ /g, ' ').trim();
            label.classList.add('bg-' + color + '-subtle', 'text-' + color, 'border-' + color + '-subtle');
        }
    }

    updateStyle();
    label.addEventListener('click', () => { cb.checked = !cb.checked; updateStyle(); return false; });
});
</script>
@endpush
@endsection
