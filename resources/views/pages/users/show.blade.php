@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')


<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 fw-bold">User Profile</h4>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
            @if($user->id !== auth()->id())
                <button onclick="confirmDelete('{{ route('admin.users.destroy',$user) }}','{{ addslashes($user->name) }}')"
                        class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash me-1"></i> Delete
                </button>
            @endif
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- Profile Card --}}
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center py-4">
                    {{-- Avatar --}}
                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center
                                text-white fw-bold mx-auto mb-3"
                         style="width:80px;height:80px;font-size:32px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>

                    <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                    <p class="text-muted small mb-3">{{ $user->email }}</p>

                    {{-- Role badge --}}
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
                    @if($roleName)
                        <span class="badge bg-{{ $roleColor }}-subtle text-{{ $roleColor }}
                                     border border-{{ $roleColor }}-subtle px-3 py-2"
                              style="font-size:13px;">
                            {{ $roleName }}
                        </span>
                    @else
                        <span class="badge bg-secondary-subtle text-secondary border px-3 py-2"
                              style="font-size:13px;">No Role</span>
                    @endif

                    <hr>

                    {{-- Verify badge --}}
                    <div class="d-flex justify-content-center gap-2">
                        @if($user->email_verified_at)
                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                <i class="bi bi-patch-check me-1"></i> Email Verified
                            </span>
                        @else
                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                <i class="bi bi-exclamation-triangle me-1"></i> Unverified
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Quick actions --}}
            <div class="card shadow-sm">
                <div class="card-body d-grid gap-2">
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-2"></i> Edit Profile
                    </a>
                    <a href="{{ route('admin.users.roles.edit', $user) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-shield-check me-2"></i> Change Role
                    </a>
                    @if($user->id !== auth()->id())
                        <button onclick="confirmDelete('{{ route('admin.users.destroy',$user) }}','{{ addslashes($user->name) }}')"
                                class="btn btn-outline-danger">
                            <i class="bi bi-trash me-2"></i> Delete User
                        </button>
                    @endif
                </div>
            </div>
        </div>

        {{-- Details --}}
        <div class="col-lg-8">

            {{-- Account Details --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-person-lines-fill text-primary me-2"></i>Account Details
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach([
                            ['label'=>'Full Name',       'value'=> $user->name,              'icon'=>'bi-person'],
                            ['label'=>'Email Address',   'value'=> $user->email,             'icon'=>'bi-envelope'],
                            ['label'=>'Mobile Number',   'value'=> $user->mobile_number,     'icon'=>'bi-phone'],
                            ['label'=>'Date of Birth',   'value'=> $user->date_of_birth ? $user->date_of_birth->format('d M Y') : null, 'icon'=>'bi-calendar3'],
                            ['label'=>'Role',            'value'=> $roleName ?? 'No role assigned', 'icon'=>'bi-shield-check'],
                            ['label'=>'Member Since',    'value'=> $user->created_at->format('d M Y, h:i A'), 'icon'=>'bi-clock'],
                        ] as $field)
                        <div class="col-md-6">
                            <div class="d-flex align-items-start gap-3 p-3 bg-light rounded-3">
                                <div class="bg-white rounded-2 d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm"
                                     style="width:36px;height:36px;">
                                    <i class="bi {{ $field['icon'] }} text-primary" style="font-size:15px;"></i>
                                </div>
                                <div>
                                    <div class="text-muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;font-weight:700;">
                                        {{ $field['label'] }}
                                    </div>
                                    <div class="fw-semibold small mt-1">
                                        {{ $field['value'] ?: '—' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Permissions (from role) --}}
            @if($user->roles->isNotEmpty())
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-key text-primary me-2"></i>
                        Permissions via Role
                        <span class="badge bg-primary ms-1">
                            {{ $user->getPermissionsViaRoles()->count() }}
                        </span>
                    </h6>
                </div>
                <div class="card-body">
                    @php
                        $grouped = $user->getPermissionsViaRoles()->groupBy(fn($p) => ucfirst(explode('.',$p->name)[0]));
                        $actionColors = ['view'=>'success','create'=>'primary','edit'=>'warning',
                                         'delete'=>'danger','approve'=>'info','reject'=>'secondary'];
                    @endphp
                    @if($grouped->isEmpty())
                        <p class="text-muted small mb-0">No permissions assigned to this role.</p>
                    @else
                        @foreach($grouped as $module => $perms)
                        <div class="mb-3">
                            <div class="small fw-bold text-muted text-uppercase mb-2"
                                 style="font-size:11px;letter-spacing:.5px;">
                                {{ $module }}
                            </div>
                            <div class="d-flex flex-wrap gap-1">
                                @foreach($perms as $perm)
                                @php
                                    $action = explode('.', $perm->name)[1] ?? $perm->name;
                                    $ac = $actionColors[$action] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $ac }}-subtle text-{{ $ac }}
                                             border border-{{ $ac }}-subtle"
                                      style="font-size:11px;">
                                    {{ $action }}
                                </span>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>
            @endif

        </div>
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
