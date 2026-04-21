@extends('partials.layouts.master')

@section('title', 'Recruiters | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Recruiters')
@section('pagetitle', 'Recruiters')

@section('css')
<style>
/* ── Recruiter Card ── */
.rc-card {
    border: 1px solid #e9ecef; border-radius: 14px;
    overflow: hidden; background: #fff;
    transition: box-shadow .2s, transform .2s; height: 100%;
    display: flex; flex-direction: column;
}
.rc-card:hover { box-shadow: 0 6px 24px rgba(0,0,0,.10); transform: translateY(-2px); }

/* Logo area */
.rc-logo-wrap {
    height: 120px; background: #f8f9fa;
    display: flex; align-items: center; justify-content: center;
    padding: 16px; border-bottom: 1px solid #f0f0f0;
}
.rc-logo-wrap img { max-width: 100%; max-height: 88px; object-fit: contain; }
.rc-logo-placeholder {
    width: 64px; height: 64px; border-radius: 12px;
    background: #e7f1ff; display: flex; align-items: center;
    justify-content: center; font-size: 20px; font-weight: 700;
    color: #0d6efd; letter-spacing: -1px;
}

/* Card body */
.rc-card-body { padding: 16px; flex: 1; }
.rc-company   { font-size: 15px; font-weight: 700; color: #212529; margin-bottom: 6px; }
.rc-desc {
    font-size: 12px; color: #6c757d; line-height: 1.6;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
    overflow: hidden; margin-bottom: 8px;
}
.rc-testimonial {
    font-size: 12px; color: #495057; line-height: 1.6;
    font-style: italic;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
    overflow: hidden; border-left: 3px solid #dee2e6; padding-left: 8px;
}

/* Card footer */
.rc-card-footer {
    padding: 10px 16px; background: #f8f9fa;
    border-top: 1px solid #e9ecef;
    display: flex; justify-content: space-between; align-items: center;
    margin-top: auto;
}
.badge-active   { background:#d1fae5; color:#065f46; font-size:10px; padding:3px 9px; border-radius:20px; }
.badge-inactive { background:#fee2e2; color:#991b1b; font-size:10px; padding:3px 9px; border-radius:20px; }
</style>
@endsection

@section('content')
<div class="container-fluid py-4">

    {{-- ── Top Bar ── --}}
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-0">Recruiters</h4>
            <div class="text-muted small">{{ $recruiters->total() }} companies listed</div>
        </div>
        <a href="{{ route('recruiters.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Add Recruiter
        </a>
    </div>

    {{-- Flash --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2 px-3 mb-4">
            <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ── Search & Filter ── --}}
    <form method="GET" action="{{ route('recruiters.index') }}" class="row g-2 mb-4">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control"
                       placeholder="Search by company name or description…"
                       value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">All Status</option>
                <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill">Filter</button>
            <a href="{{ route('recruiters.index') }}" class="btn btn-outline-secondary flex-fill">Reset</a>
        </div>
    </form>

    {{-- ── Cards Grid ── --}}
    @if ($recruiters->isEmpty())
        <div class="text-center py-5 text-muted"
             style="background:#f8f9fa; border-radius:12px; border:2px dashed #dee2e6;">
            <i class="bi bi-building fs-1 d-block mb-3 opacity-25"></i>
            <div class="fw-semibold">No recruiters found.</div>
            <div class="small">Add your first recruiter to get started.</div>
            <a href="{{ route('recruiters.create') }}" class="btn btn-primary btn-sm mt-3">
                <i class="bi bi-plus-circle me-1"></i> Add Recruiter
            </a>
        </div>
    @else
        <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 row-cols-xxl-5 g-3 mb-4">
            @foreach ($recruiters as $r)
                <div class="col">
                    <div class="rc-card shadow-sm">

                        {{-- Logo --}}
                        <div class="rc-logo-wrap">
                            @if ($r->company_logo)
                                <img src="{{ asset('storage/' . $r->company_logo) }}"
                                     alt="{{ $r->company_name }}" loading="lazy">
                            @else
                                <div class="rc-logo-placeholder">{{ $r->initials }}</div>
                            @endif
                        </div>

                        {{-- Body --}}
                        <div class="rc-card-body">
                            <div class="rc-company">{{ $r->company_name }}</div>

                            @if ($r->description)
                                <div class="rc-desc">{{ $r->description }}</div>
                            @endif

                            @if ($r->testimonial_content)
                                <div class="rc-testimonial">
                                    "{{ $r->testimonial_content }}"
                                </div>
                            @endif
                        </div>

                        {{-- Footer --}}
                        <div class="rc-card-footer">
                            {{-- Status toggle --}}
                            <form action="{{ route('recruiters.toggle', $r) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-link p-0 text-decoration-none"
                                        title="Click to toggle">
                                    @if ($r->is_active)
                                        <span class="badge-active"><i class="bi bi-eye me-1"></i>Active</span>
                                    @else
                                        <span class="badge-inactive"><i class="bi bi-eye-slash me-1"></i>Inactive</span>
                                    @endif
                                </button>
                            </form>

                            {{-- Actions --}}
                            <div class="d-flex gap-1">
                                <a href="{{ route('recruiters.show', $r) }}"
                                   class="btn btn-outline-info btn-sm" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('recruiters.edit', $r) }}"
                                   class="btn btn-outline-warning btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('recruiters.destroy', $r) }}" method="POST"
                                      onsubmit="return confirm('Delete {{ addslashes($r->company_name) }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if ($recruiters->hasPages())
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="text-muted small">
                    Showing {{ $recruiters->firstItem() }}–{{ $recruiters->lastItem() }}
                    of {{ $recruiters->total() }} recruiters
                </div>
                {{ $recruiters->links() }}
            </div>
        @endif
    @endif

</div>
</div>
</main>
@endsection

@section('js')
<script>
setTimeout(function () {
    const a = document.querySelector('.alert-success');
    if (a) bootstrap.Alert.getOrCreateInstance(a).close();
}, 4000);
</script>
@endsection
