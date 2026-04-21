{{-- Permission matrix partial --}}
{{-- $permissions: grouped collection, $assignedIds: array of assigned permission IDs --}}
@php $assignedIds = $assignedIds ?? []; @endphp

<div class="card shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h6 class="mb-0 fw-semibold">
            <i class="bi bi-key text-primary me-2"></i>Assign Permissions
        </h6>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-success" onclick="selectAll()">
                <i class="bi bi-check-all me-1"></i> Select All
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="deselectAll()">
                <i class="bi bi-x-lg me-1"></i> Deselect All
            </button>
        </div>
    </div>
    <div class="card-body">

        @forelse($permissions as $module => $perms)
        <div class="mb-4">
            {{-- Module header --}}
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="bg-primary rounded-2 d-flex align-items-center justify-content-center"
                     style="width:28px;height:28px;">
                    <i class="bi bi-puzzle-fill text-white" style="font-size:12px;"></i>
                </div>
                <h6 class="mb-0 fw-bold text-dark">{{ $module }}</h6>
                <hr class="flex-grow-1 my-0">
                <button type="button"
                        class="btn btn-xs btn-outline-secondary py-0 px-2"
                        style="font-size:11px;"
                        onclick="selectModule('{{ $module }}')">
                    All
                </button>
                <button type="button"
                        class="btn btn-xs btn-outline-secondary py-0 px-2"
                        style="font-size:11px;"
                        onclick="deselectModule('{{ $module }}')">
                    None
                </button>
            </div>

            {{-- Permission checkboxes --}}
            <div class="row g-2 ms-1">
                @foreach($perms as $perm)
                @php
                    $action = explode('.', $perm->name)[1] ?? $perm->name;
                    $actionColors = [
                        'view'    => 'success',
                        'create'  => 'primary',
                        'edit'    => 'warning',
                        'delete'  => 'danger',
                        'approve' => 'info',
                        'reject'  => 'secondary',
                        'export'  => 'dark',
                    ];
                    $ac = $actionColors[$action] ?? 'secondary';
                @endphp
                <div class="col-auto">
                    <div class="form-check d-flex align-items-center gap-0 m-0">

    <input class="form-check-input perm-checkbox module-{{ $module }}"
           type="checkbox"
           name="permissions[]"
           value="{{ $perm->id }}"
           id="perm_{{ $perm->id }}"
           {{ in_array($perm->id, $assignedIds) ? 'checked' : '' }}
           onchange="togglePerm({{ $perm->id }}, '{{ $ac }}')">

    <label class="form-check-label" for="perm_{{ $perm->id }}">
        <span class="badge border
                     {{ in_array($perm->id, $assignedIds)
                         ? 'bg-'.$ac.' text-white'
                         : 'bg-'.$ac.'-subtle text-'.$ac.' border-'.$ac.'-subtle' }}"
              id="badge_{{ $perm->id }}"
              style="font-size:12px; cursor:pointer;">
            {{ $action }}
        </span>
    </label>

</div>
                </div>
                @endforeach
            </div>
        </div>
        @empty
            <div class="text-center text-muted py-4">
                <i class="bi bi-key fs-2 d-block mb-2"></i>
                No permissions found.
                <a href="{{ route('admin.permissions.create') }}">Create some first.</a>
            </div>
        @endforelse

    </div>
</div>

@section('js')

<script>
// Toggle a single permission badge
{{--  function togglePerm(id, color) {
    alert("checked");
    const cb    = document.getElementById('perm_' + id);
    const badge = document.getElementById('badge_' + id);
    cb.checked  = !cb.checked;

    if (cb.checked) {
        badge.classList.remove('bg-' + color + '-subtle', 'text-' + color, 'border-' + color + '-subtle');
        badge.classList.add('bg-' + color, 'text-white');
    } else {
        badge.classList.remove('bg-' + color, 'text-white');
        badge.classList.add('bg-' + color + '-subtle', 'text-' + color, 'border-' + color + '-subtle');
    }
}  --}}

function togglePerm(id, color) {
    const cb    = document.getElementById('perm_' + id);
    const badge = document.getElementById('badge_' + id);

    if (cb.checked) {
        badge.classList.remove('bg-' + color + '-subtle', 'text-' + color, 'border-' + color + '-subtle');
        badge.classList.add('bg-' + color, 'text-white');
    } else {
        badge.classList.remove('bg-' + color, 'text-white');
        badge.classList.add('bg-' + color + '-subtle', 'text-' + color, 'border-' + color + '-subtle');
    }
}

// Select / deselect all permissions
function selectAll() {

    document.querySelectorAll('.perm-checkbox').forEach(cb => {
        if (!cb.checked) cb.closest('label').previousElementSibling.click()
            || cb.closest('.form-check').querySelector('label').click();
        // Trigger toggle via click on badge
        const badge = document.getElementById('badge_' + cb.value);
        if (!cb.checked && badge) badge.click();
    });
}

function deselectAll() {
    document.querySelectorAll('.perm-checkbox:checked').forEach(cb => {
        const badge = document.getElementById('badge_' + cb.value);
        if (badge) badge.click();
    });
}

// Select / deselect by module
function selectModule(module) {
    alert("clicked");
    document.querySelectorAll('.module-' + module).forEach(cb => {
        if (!cb.checked) {
            const badge = document.getElementById('badge_' + cb.value);
            if (badge) badge.click();
        }
    });
}

function deselectModule(module) {
    document.querySelectorAll('.module-' + module + ':checked').forEach(cb => {
        const badge = document.getElementById('badge_' + cb.value);
        if (badge) badge.click();
    });
}
</script>
@endsection
