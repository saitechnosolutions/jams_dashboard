@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')

<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0 fw-bold">Create Permission</h4>
            <p class="text-muted small mb-0">Use <code>module.action</code> format for best results</p>
        </div>
        <a href="{{ route('admin.permissions.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    @include('pages.roles.alerts')

    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-key text-primary me-2"></i>Permission Details
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.permissions.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Permission Name <span class="text-danger">*</span>
                            </label>

                            {{-- Module + Action builder --}}
                            <div class="row g-2 mb-2">
                                <div class="col">
                                    <input type="text" id="moduleInput" class="form-control"
                                           placeholder="module (e.g. reports)"
                                           list="moduleList"
                                           oninput="buildPermName()">
                                    <datalist id="moduleList">
                                        @foreach($modules as $mod)
                                            <option value="{{ $mod }}">
                                        @endforeach
                                    </datalist>
                                </div>
                                <div class="col-auto d-flex align-items-center text-muted fw-bold">.</div>
                                <div class="col">
                                    <select id="actionSelect" class="form-select" onchange="buildPermName()">
                                        <option value="">-- action --</option>
                                        @foreach(['view','create','edit','delete','approve','reject','export'] as $a)
                                            <option value="{{ $a }}">{{ $a }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <input type="text" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="or type manually: e.g. reports.export"
                                   id="permNameInput"
                                   value="{{ old('name') }}"
                                   autofocus>
                            <div class="form-text">
                                Lowercase only.
                                <span class="text-muted">Tip: use builder above or type directly.</span>
                            </div>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.permissions.index') }}"
                               class="btn btn-outline-secondary flex-fill">Cancel</a>
                            <button type="submit" class="btn btn-primary flex-fill">
                                <i class="bi bi-plus-lg me-1"></i> Create
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</div>
</main>

@push('scripts')
<script>
function buildPermName() {
    const mod    = document.getElementById('moduleInput').value.trim().toLowerCase();
    const action = document.getElementById('actionSelect').value;
    const output = document.getElementById('permNameInput');
    if (mod && action) {
        output.value = mod + '.' + action;
    } else if (mod) {
        output.value = mod + '.';
    }
}
</script>
@endpush
@endsection
