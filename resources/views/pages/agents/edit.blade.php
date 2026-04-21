@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')
@include('pages.agents.style')

@section('breadcrumb')
    <span style="color:var(--muted);">/</span>
    <a href="{{ route('admin.agents.show', $agent) }}">{{ $agent->agent_id }}</a>
    <span style="color:var(--muted);">/</span>
    <span>Edit</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.agents.show', $agent) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Agent
    </a>
@endsection

@section('content')
<div class="card" style="max-width:760px;">
    <div class="card-header">
        <div class="card-title">
            <i class="fas fa-pen" style="color:var(--accent);margin-right:8px;"></i>Edit Agent
        </div>
        <span class="agent-id-chip">{{ $agent->agent_id }}</span>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.agents.update', $agent) }}">
            @csrf @method('PUT')
            <div class="form-grid">

                {{-- Agent ID (read-only) --}}
                <div class="form-group">
                    <label class="form-label">Agent ID</label>
                    <div class="agent-id-preview"><i class="fas fa-id-badge"></i> {{ $agent->agent_id }}</div>
                </div>

                {{-- Status --}}
                <div class="form-group">
                    <label class="form-label" for="status">Status <span style="color:var(--danger);">*</span></label>
                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                        <option value="active"   {{ old('status', $agent->status) === 'active'   ? 'selected' : '' }}>● Active</option>
                        <option value="inactive" {{ old('status', $agent->status) === 'inactive' ? 'selected' : '' }}>○ Inactive</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Name --}}
                <div class="form-group">
                    <label class="form-label" for="name">Full Name <span style="color:var(--danger);">*</span></label>
                    <input type="text" id="name" name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $agent->name) }}" placeholder="Enter full name">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Email --}}
                <div class="form-group">
                    <label class="form-label" for="email">Email Address <span style="color:var(--danger);">*</span></label>
                    <input type="email" id="email" name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $agent->email) }}" placeholder="agent@example.com">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Mobile --}}
                <div class="form-group">
                    <label class="form-label" for="mobile_number">Mobile Number <span style="color:var(--danger);">*</span></label>
                    <input type="text" id="mobile_number" name="mobile_number"
                        class="form-control @error('mobile_number') is-invalid @enderror"
                        value="{{ old('mobile_number', $agent->mobile_number) }}" placeholder="+91 98765 43210">
                    @error('mobile_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Address --}}
                <div class="form-group form-full">
                    <label class="form-label" for="address">Address <span style="color:var(--danger);">*</span></label>
                    <textarea id="address" name="address"
                        class="form-control @error('address') is-invalid @enderror"
                        placeholder="Full address…">{{ old('address', $agent->address) }}</textarea>
                    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Divider --}}
                <div class="form-full" style="border-top:1px solid var(--border);padding-top:16px;margin-top:4px;">
                    <div style="font-family:var(--font-head);font-size:13px;font-weight:700;color:var(--muted);
                                margin-bottom:4px;letter-spacing:.3px;">
                        <i class="fas fa-lock" style="margin-right:6px;color:var(--accent);"></i>
                        Change Password
                        <span style="font-weight:400;font-size:11px;color:var(--muted);margin-left:6px;">
                            (leave blank to keep current password)
                        </span>
                    </div>
                </div>

                {{-- New Password --}}
                <div class="form-group">
                    <label class="form-label" for="password">New Password</label>
                    <div style="position:relative;">
                        <input type="password" id="password" name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Leave blank to keep current"
                            style="padding-right:42px;" autocomplete="new-password">
                        <button type="button" onclick="togglePwd('password','eyeIcon1')"
                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);
                                   background:none;border:none;cursor:pointer;color:var(--muted);padding:0;">
                            <i class="fas fa-eye" id="eyeIcon1"></i>
                        </button>
                    </div>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Confirm Password --}}
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirm New Password</label>
                    <div style="position:relative;">
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="form-control"
                            placeholder="Re-enter new password"
                            style="padding-right:42px;" autocomplete="new-password">
                        <button type="button" onclick="togglePwd('password_confirmation','eyeIcon2')"
                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);
                                   background:none;border:none;cursor:pointer;color:var(--muted);padding:0;">
                            <i class="fas fa-eye" id="eyeIcon2"></i>
                        </button>
                    </div>
                </div>

            </div>

            <div style="display:flex;gap:10px;margin-top:24px;padding-top:20px;border-top:1px solid var(--border);">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <a href="{{ route('admin.agents.show', $agent) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
</div>
</main>
@endsection

@push('scripts')
<script>
function togglePwd(fieldId, iconId) {
    const field = document.getElementById(fieldId);
    const icon  = document.getElementById(iconId);
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
@endpush
