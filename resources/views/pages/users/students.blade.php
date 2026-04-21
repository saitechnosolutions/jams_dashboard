@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
<style>
    .pagination {
    margin: 0;
}

.page-link {
    padding: 6px 12px;
}

.card-footer {
    gap: 10px;
}

@media (max-width: 768px) {
    .card-footer {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>
@section('content')

<div class="container-fluid px-4">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0 fw-bold">Students</h4>
            <p class="text-muted small mb-0">Manage all system users and their roles</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i> Add User
        </a>
    </div>

    {{-- Alerts --}}
    @foreach(['success','error','info','warning'] as $type)
        @if(session($type))
            <div class="alert alert-{{ $type === 'error' ? 'danger' : $type }} alert-dismissible fade show">
                <i class="bi bi-{{ $type === 'success' ? 'check-circle' : 'exclamation-circle' }}-fill me-2"></i>
                {{ session($type) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-4 col-lg-2">
            <div class="card border-0 shadow-sm text-center">
                <div class="fs-3 fw-bold text-primary">{{ $stats['total'] }}</div>
                <div class="text-muted small">Total Students</div>
            </div>
        </div>
        <div class="col-sm-4 col-lg-2">
            <div class="card border-0 shadow-sm text-center">
                <div class="fs-3 fw-bold text-success">{{ $stats['applied_students'] }}</div>
                <div class="text-muted small">Applied Students</div>
            </div>
        </div>

        <div class="col-sm-4 col-lg-2">
            <div class="card border-0 shadow-sm text-center">
                <div class="fs-3 fw-bold text-success">{{ $stats['not_applied_students'] }}</div>
                <div class="text-muted small">Not Applied Students</div>
            </div>
        </div>

    </div>

    {{-- Filters --}}
    <form method="GET" class="mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control"
                           placeholder="Search name, email, mobile…"
                           value="{{ request('search') }}">
                </div>
            </div>

               <div class="col-md-3">
                <select name="application_status" class="form-select">
                    <option value="">Application Status</option>
                    <option value="0">No Application</option>
                </select>
            </div>

            <div class="col-md-3">
                <select name="student_type" class="form-select">
                    <option value="">-- Choose Type --</option>
                    <option value="agent_refered_students">Agent Refered Students</option>
                    <option value="direct_students">Direct Students</option>
                </select>
            </div>

            <div class="col-md-3">
                <select name="agent_id" class="form-select">
                    <option value="">-- Choose Agents --</option>
                    @foreach($agents as $agent)
                        <option value="{{ $agent->id }}"
                           >
                            {{ ucfirst($agent->name) }}
                        </option>
                    @endforeach
                </select>
            </div>


                 <div class="col-md-3">
                    <label class="block text-xs font-medium text-gray-600 mb-1">Joined From</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                           class="w-full rounded-lg border border-gray-300 bg-gray-50 py-2 px-3 text-sm focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500 transition">
                </div>

                {{-- Joined To --}}
                <div class="col-md-3">
                    <label class="block text-xs font-medium text-gray-600 mb-1">Joined To</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                           class="w-full rounded-lg border border-gray-300 bg-gray-50 py-2 px-3 text-sm focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500 transition">
                </div>




            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-secondary">Filter</button>
                @if(request()->hasAny(['search','role']))
                    <a href="/admin/students" class="btn btn-outline-secondary">Clear</a>
                @endif
            </div>
        </div>
    </form>

    {{-- Table --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <span class="fw-semibold">
                All Users
                <span class="text-muted fw-normal small ms-1">({{ $users->total() }})</span>
            </span>
        </div>

        @if($users->isEmpty())
            <div class="card-body text-center py-5">
                <i class="bi bi-people fs-1 text-muted d-block mb-3"></i>
                <p class="text-muted mb-3">No users found.</p>
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                    <i class="bi bi-person-plus me-1"></i> Add First User
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="50">#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Date of Birth</th>
                            <th>Role</th>
                            <th>Application Count</th>
                            <th>Joined</th>
                            <th class="text-end" width="130">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        @php
                            $roleName  = $user->roles->first()?->name ?? null;
                            $roleColor = match($roleName) {
                                'super-admin' => 'danger',
                                'admin'       => 'primary',
                                'staff'       => 'info',
                                'student'     => 'success',
                                default       => 'secondary',
                            };
                        @endphp
                        <tr>
                            <td class="text-muted small">{{ $user->id }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    {{-- Avatar --}}
                                    <div class="rounded-circle bg-primary-subtle d-flex align-items-center
                                                justify-content-center fw-bold text-primary flex-shrink-0"
                                         style="width:36px;height:36px;font-size:14px;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}

                                    </div>
                                    <div>
                                        <div class="fw-semibold small">{{ $user->name }}</div>
                                        @if(!empty($user->refered_agent_id))
    <span class="badge bg-success-subtle text-success border" style="font-size:9px;">
        Agent Lead
    </span>
@endif
                                        @if($user->id === auth()->id())
                                            <span class="badge bg-secondary-subtle text-secondary border"
                                                  style="font-size:9px;">You</span>
                                        @endif

                                    </div>
                                </div>
                            </td>
                            <td class="small text-muted">{{ $user->email }}</td>
                            <td class="small text-muted">{{ $user->mobile_number ?: '—' }}</td>
                            <td class="small text-muted">
                                {{ $user->date_of_birth }}
                            </td>

                            <td>
                                @if($roleName)
                                    <span class="badge bg-{{ $roleColor }}-subtle
                                                 text-{{ $roleColor }}
                                                 border border-{{ $roleColor }}-subtle">
                                        {{ $roleName }}
                                    </span>
                                @else
                                    <span class="text-muted small">No role</span>
                                @endif
                            </td>
                            <td class="text-muted small text-nowrap">{{ $user->studentApplications?->count() }}</td>
                            <td class="text-muted small text-nowrap">
                                {{ $user->created_at->format('d M Y') }}
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.users.show', $user) }}"
                                       class="btn btn-outline-secondary" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="btn btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @if($user->id !== auth()->id())
                                        <button class="btn btn-outline-danger" title="Delete"
                                                onclick="confirmDelete('{{ route('admin.users.destroy',$user) }}','{{ addslashes($user->name) }}')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

           @if($users->hasPages())
        <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap">

    <small class="text-muted">
        Showing {{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ $users->total() }}
    </small>

    <div class="d-flex justify-content-end  w-md-auto">
        {{ $users->withQueryString()->links('pagination::bootstrap-5') }}
    </div>

</div>
        @endif
        @endif
    </div>
</div>

{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Delete User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-muted pt-0">
                Delete user <strong id="deleteUserName" class="text-dark"></strong>?
                This action cannot be undone.
            </div>
            <div class="modal-footer border-0">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i> Delete
                    </button>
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
    document.getElementById('deleteUserName').textContent = '"' + name + '"';
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
@endpush
@endsection
