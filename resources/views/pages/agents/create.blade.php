@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')
@include('pages.agents.style')
@section('breadcrumb')
    <span style="color:var(--muted);">/</span>
    <span>Create</span>
@endsection

@section('topbar-actions')
    <a href="" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Agents
    </a>
@endsection

@section('content')
<div class="card" style="max-width:760px;">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-user-plus" style="color:var(--accent);margin-right:8px;"></i>New Agent</div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.agents.store') }}">
            @csrf
            <div class="form-grid">

                {{-- Agent ID Preview --}}
                <div class="form-group">
                    <label class="form-label">Agent ID <span style="color:var(--muted);font-weight:400;text-transform:none;letter-spacing:0;">(Auto-generated)</span></label>
                    <div class="agent-id-preview"><i class="fas fa-id-badge"></i> {{ $previewId }}</div>
                </div>

                {{-- Status --}}
                <div class="form-group">
                    <label class="form-label" for="status">Status <span style="color:var(--danger);">*</span></label>
                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                        <option value="active"   {{ old('status','active') === 'active'   ? 'selected' : '' }}>
                            ● Active
                        </option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>
                            ○ Inactive
                        </option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Name --}}
                <div class="form-group">
                    <label class="form-label" for="name">Full Name <span style="color:var(--danger);">*</span></label>
                    <input type="text" id="name" name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" placeholder="Enter full name" autofocus>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Email --}}
                <div class="form-group">
                    <label class="form-label" for="email">Email Address <span style="color:var(--danger);">*</span></label>
                    <input type="email" id="email" name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}" placeholder="agent@example.com">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Mobile --}}
                <div class="form-group">
                    <label class="form-label" for="mobile_number">Mobile Number <span style="color:var(--danger);">*</span></label>
                    <input type="text" id="mobile_number" name="mobile_number"
                        class="form-control @error('mobile_number') is-invalid @enderror"
                        value="{{ old('mobile_number') }}" placeholder="+91 98765 43210">
                    @error('mobile_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Password --}}
                <div class="form-group">
                    <label class="form-label" for="password">Password <span style="color:var(--danger);">*</span></label>
                    <div style="position:relative;">
                        <input type="password" id="password" name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Min 8 chars, upper+lower+number"
                            style="padding-right:42px;">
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
                    <label class="form-label" for="password_confirmation">Confirm Password <span style="color:var(--danger);">*</span></label>
                    <div style="position:relative;">
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="form-control @error('password_confirmation') is-invalid @enderror"
                            placeholder="Re-enter password"
                            style="padding-right:42px;">
                        <button type="button" onclick="togglePwd('password_confirmation','eyeIcon2')"
                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);
                                   background:none;border:none;cursor:pointer;color:var(--muted);padding:0;">
                            <i class="fas fa-eye" id="eyeIcon2"></i>
                        </button>
                    </div>
                    @error('password_confirmation') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Address --}}
                <div class="form-group form-full">
                    <label class="form-label" for="address">Address <span style="color:var(--danger);">*</span></label>
                    <textarea id="address" name="address"
                        class="form-control @error('address') is-invalid @enderror"
                        placeholder="Full address…">{{ old('address') }}</textarea>
                    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

            </div>

            {{-- Password strength hint --}}
            <div style="margin-top:12px;padding:12px 14px;background:var(--surface2);border-radius:8px;
                        border-left:3px solid var(--accent);font-size:12px;color:var(--muted);">
                <i class="fas fa-shield-halved" style="color:var(--accent);margin-right:6px;"></i>
                Password must be at least <strong style="color:var(--text);">8 characters</strong> and contain
                <strong style="color:var(--text);">uppercase</strong>, <strong style="color:var(--text);">lowercase</strong>,
                and <strong style="color:var(--text);">at least one number</strong>.
            </div>

            <div style="display:flex;gap:10px;margin-top:24px;padding-top:20px;border-top:1px solid var(--border);">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Create Agent
                </button>
                <a href="{{ route('admin.agents.index') }}" class="btn btn-secondary">Cancel</a>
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
