{{-- Shared user form partial --}}
@php
    $isEdit = isset($user) && $user->exists;
    $action = $isEdit ? route('admin.users.update', $user) : route('admin.users.store');
@endphp

<form method="POST" action="{{ $action }}" id="userForm">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="row g-4">

        {{-- ── LEFT: User Details ─────────────────────────────── --}}
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-person text-primary me-2"></i>Personal Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">

                        {{-- Name --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Full Name <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-person text-muted"></i>
                                </span>
                                <input type="text" name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       placeholder="Enter full name"
                                       value="{{ old('name', $user->name ?? '') }}"
                                       autofocus>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- Date of Birth --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Date of Birth</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-calendar3 text-muted"></i>
                                </span>
                                <input type="date" name="date_of_birth"
                                       class="form-control @error('date_of_birth') is-invalid @enderror"
                                       value="{{ old('date_of_birth', isset($user->date_of_birth) ? $user->date_of_birth->format('Y-m-d') : '') }}">
                                @error('date_of_birth') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Email Address <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-envelope text-muted"></i>
                                </span>
                                <input type="email" name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       placeholder="email@example.com"
                                       value="{{ old('email', $user->email ?? '') }}">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- Mobile --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Mobile Number</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-phone text-muted"></i>
                                </span>
                                <input type="tel" name="mobile_number"
                                       class="form-control @error('mobile_number') is-invalid @enderror"
                                       placeholder="+91 XXXXX XXXXX"
                                       maxlength="15"
                                       value="{{ old('mobile_number', $user->mobile_number ?? '') }}">
                                @error('mobile_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- ── Password Card ──────────────────────────────── --}}
            @if($roleName == 'super admin' || $roleName == 'super-admin' || $roleName == 'staff')
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-lock text-primary me-2"></i>
                        Password
                        @if($isEdit)
                            <span class="text-muted fw-normal small ms-1">
                                — Leave blank to keep current password
                            </span>
                        @endif
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">

                        {{-- Password --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                {{ $isEdit ? 'New Password' : 'Password' }}
                                @if(!$isEdit) <span class="text-danger">*</span> @endif
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock text-muted"></i>
                                </span>
                                <input type="password" name="password" id="passwordInput"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="{{ $isEdit ? 'Leave blank to keep current' : 'Min 8 characters' }}"
                                       autocomplete="new-password">
                                <button type="button" class="btn btn-outline-secondary"
                                        onclick="togglePassword('passwordInput', 'eyeIcon1')">
                                    <i class="bi bi-eye" id="eyeIcon1"></i>
                                </button>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            {{-- Strength meter --}}
                            <div class="mt-2" id="strengthMeter" style="display:none;">
                                <div class="progress" style="height:5px;border-radius:10px;">
                                    <div class="progress-bar" id="strengthBar"
                                         style="width:0%;transition:.3s;border-radius:10px;"></div>
                                </div>
                                <div class="d-flex justify-content-between mt-1">
                                    <small id="strengthText" class="text-muted"></small>
                                    <small class="text-muted">Min 8 characters</small>
                                </div>
                            </div>
                        </div>

                        {{-- Confirm Password --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Confirm Password
                                @if(!$isEdit) <span class="text-danger">*</span> @endif
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock-fill text-muted"></i>
                                </span>
                                <input type="password" name="password_confirmation" id="confirmInput"
                                       class="form-control"
                                       placeholder="Re-enter password"
                                       autocomplete="new-password">
                                <button type="button" class="btn btn-outline-secondary"
                                        onclick="togglePassword('confirmInput', 'eyeIcon2')">
                                    <i class="bi bi-eye" id="eyeIcon2"></i>
                                </button>
                            </div>
                            <div id="matchMsg" class="mt-1" style="display:none;font-size:12px;"></div>
                        </div>

                    </div>
                </div>
            </div>
            @endif
        </div>

        {{-- ── RIGHT: Role & Actions ───────────────────────────── --}}
        <div class="col-lg-4">

            {{-- Role Assignment --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-shield-check text-primary me-2"></i>Role
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Assign Role </label>

                        <select name="role"
                                class="form-select @error('role') is-invalid @enderror">
                            <option value="">— No Role —</option>
                            @foreach($roles as $role)

    @if($roleName == 'agent')
        @if($role->name == 'student')
            <option value="{{ $role->name }}" selected>
                {{ ucfirst($role->name) }}
            </option>
        @endif
    @else
        <option value="{{ $role->name }}"
            {{ old('role', $currentRole ?? '') === $role->name ? 'selected' : '' }}>
            {{ ucfirst($role->name) }}
        </option>
    @endif

@endforeach
                        </select>
                        @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        {{--  <div class="form-text">
                            <a href="{{ route('admin.roles.index') }}" target="_blank">
                                Manage roles →
                            </a>
                        </div>  --}}
                    </div>
                </div>
            </div>

            {{-- User Info (edit mode) --}}
            @if($isEdit)
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-info-circle text-primary me-2"></i>Account Info
                    </h6>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between py-2 px-3">
                        <span class="text-muted small">User ID</span>
                        <span class="small fw-semibold">#{{ $user->id }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between py-2 px-3">
                        <span class="text-muted small">Verified</span>
                        @if($user->email_verified_at)
                            <span class="badge bg-success-subtle text-success border border-success-subtle"
                                  style="font-size:10px;">
                                Verified
                            </span>
                        @else
                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle"
                                  style="font-size:10px;">
                                Unverified
                            </span>
                        @endif
                    </li>
                    <li class="list-group-item d-flex justify-content-between py-2 px-3">
                        <span class="text-muted small">Joined</span>
                        <span class="small">{{ $user->created_at->format('d M Y') }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between py-2 px-3">
                        <span class="text-muted small">Last Updated</span>
                        <span class="small">{{ $user->updated_at->diffForHumans() }}</span>
                    </li>
                </ul>
            </div>
            @endif

            {{-- Actions --}}
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-{{ $isEdit ? 'check-lg' : 'person-plus' }} me-1"></i>
                    {{ $isEdit ? 'Update User' : 'Create User' }}
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>

        </div>
    </div>
</form>

@push('scripts')
<script>
// ── Toggle password visibility ─────────────────────────────────────────────
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}

// ── Password strength meter ────────────────────────────────────────────────
const pwInput  = document.getElementById('passwordInput');
const strengthBar  = document.getElementById('strengthBar');
const strengthText = document.getElementById('strengthText');
const strengthMeter = document.getElementById('strengthMeter');

pwInput.addEventListener('input', function () {
    const val = this.value;

    if (!val) {
        strengthMeter.style.display = 'none';
        return;
    }

    strengthMeter.style.display = 'block';

    let score = 0;
    if (val.length >= 8)  score++;
    if (val.length >= 12) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const levels = [
        { pct: 20,  color: 'bg-danger',   text: 'Very Weak',  textColor: 'text-danger'  },
        { pct: 40,  color: 'bg-warning',  text: 'Weak',       textColor: 'text-warning' },
        { pct: 60,  color: 'bg-warning',  text: 'Fair',       textColor: 'text-warning' },
        { pct: 80,  color: 'bg-info',     text: 'Strong',     textColor: 'text-info'    },
        { pct: 100, color: 'bg-success',  text: 'Very Strong',textColor: 'text-success' },
    ];

    const level = levels[Math.max(0, score - 1)] || levels[0];
    strengthBar.style.width   = level.pct + '%';
    strengthBar.className     = 'progress-bar ' + level.color;
    strengthText.textContent  = level.text;
    strengthText.className    = 'small ' + level.textColor;

    checkMatch();
});

// ── Password match indicator ───────────────────────────────────────────────
const confirmInput = document.getElementById('confirmInput');
const matchMsg     = document.getElementById('matchMsg');

function checkMatch() {
    const pw  = pwInput.value;
    const cfm = confirmInput.value;
    if (!pw || !cfm) { matchMsg.style.display = 'none'; return; }

    matchMsg.style.display = 'block';
    if (pw === cfm) {
        matchMsg.innerHTML = '<i class="bi bi-check-circle-fill text-success me-1"></i><span class="text-success">Passwords match</span>';
    } else {
        matchMsg.innerHTML = '<i class="bi bi-x-circle-fill text-danger me-1"></i><span class="text-danger">Passwords do not match</span>';
    }
}

confirmInput.addEventListener('input', checkMatch);
</script>
@endpush
