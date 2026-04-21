@extends('partials.layouts.master')

@section('title', 'Testimonials | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Testimonials')
@section('pagetitle', 'Testimonials')

@section('css')
<style>
.t-card {
    border: 1px solid #e9ecef; border-radius: 14px; overflow: hidden;
    transition: box-shadow .2s, transform .2s; background: #fff;
    height: 100%;
}
.t-card:hover { box-shadow: 0 6px 20px rgba(0,0,0,.09); transform: translateY(-2px); }
.t-card-body  { padding: 18px; }
.t-avatar {
    width: 56px; height: 56px; border-radius: 50%;
    object-fit: cover; border: 3px solid #e7f1ff; flex-shrink: 0;
}
.t-avatar-placeholder {
    width: 56px; height: 56px; border-radius: 50%;
    background: #e7f1ff; display: flex; align-items: center;
    justify-content: center; font-size: 22px; font-weight: 700;
    color: #0d6efd; flex-shrink: 0;
}
.t-name   { font-size: 15px; font-weight: 600; color: #212529; margin-bottom: 2px; }
.t-meta   { font-size: 12px; color: #6c757d; }
.t-stars  { color: #f59e0b; font-size: 16px; letter-spacing: 1px; }
.t-empty  { color: #d1d5db; }
.t-content {
    font-size: 13px; color: #495057; line-height: 1.65;
    display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical;
    overflow: hidden;
}
.t-card-footer {
    padding: 10px 18px; background: #f8f9fa;
    border-top: 1px solid #e9ecef;
    display: flex; justify-content: space-between; align-items: center;
}
.badge-active   { background: #d1fae5; color: #065f46; font-size: 11px; padding: 3px 10px; border-radius: 20px; }
.badge-inactive { background: #fee2e2; color: #991b1b; font-size: 11px; padding: 3px 10px; border-radius: 20px; }
</style>
@endsection

@section('content')
<div class="container-fluid py-4">

    {{-- ── Header ── --}}
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-0">Testimonials</h4>
            <div class="text-muted small">{{ $testimonials->total() }} total testimonials</div>
        </div>
        <a href="{{ route('testimonials.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Add Testimonial
        </a>
    </div>

    {{-- Flash --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2 px-3 mb-4">
            <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ── Filters ── --}}
    <form method="GET" action="{{ route('testimonials.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control"
                       placeholder="Search by name, batch or department…"
                       value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-2">
            <select name="rating" class="form-select">
                <option value="">All Ratings</option>
                @for ($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>
                        {{ $i }} Star{{ $i > 1 ? 's' : '' }}
                    </option>
                @endfor
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">All Status</option>
                <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill">Filter</button>
            <a href="{{ route('testimonials.index') }}" class="btn btn-outline-secondary flex-fill">Reset</a>
        </div>
    </form>

    {{-- ── Cards Grid ── --}}
    @if ($testimonials->isEmpty())
        <div class=" text-center py-5 text-muted justify-content-center align-center">
            <i class="bi bi-chat-quote fs-1 d-block mb-3 opacity-25"></i>
            <div class="fw-semibold">No testimonials found.</div>
            <div class="small">Add your first testimonial to get started.</div>
            <a href="{{ route('testimonials.create') }}" style="width:150px;" class="btn btn-primary btn-sm mt-3">
                <i class="bi bi-plus-circle me-1"></i> Add Testimonial
            </a>
        </div>
    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4 mb-4">
            @foreach ($testimonials as $t)
                <div class="col">
                    <div class="card shadow-sm">
                        <div class="card-body">

                            {{-- Avatar + Name --}}
                            <div class="d-flex align-items-center gap-3 mb-3">
                                @if ($t->photo)
                                    <img src="{{ Storage::url($t->photo) }}"
                                         alt="{{ $t->name }}" class="t-avatar">
                                @else
                                    <div class="t-avatar-placeholder">
                                        {{ strtoupper(substr($t->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="t-name">{{ $t->name }}</div>
                                    <div class="t-meta">
                                        <i class="bi bi-mortarboard me-1"></i>{{ $t->batch }}
                                        &nbsp;·&nbsp;
                                        <i class="bi bi-building me-1"></i>{{ $t->department }}
                                    </div>
                                </div>
                            </div>

                            {{-- Stars --}}
                            <div class="t-stars mb-2">
                                @for ($i = 1; $i <= 5; $i++)
                                    <span class="{{ $i <= $t->star_rating ? '' : 't-empty' }}">★</span>
                                @endfor
                            </div>

                            {{-- Content --}}
                            <p class="t-content mb-0">"{{ $t->content }}"</p>

                        </div>
                        <div class="t-card-footer">
                            {{-- Status badge + toggle --}}
                            <form action="{{ route('testimonials.toggle', $t) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit"
                                        class="btn btn-link p-0 text-decoration-none"
                                        title="Click to toggle status">
                                    @if ($t->is_active)
                                        <span class="badge-active"><i class="bi bi-eye me-1"></i>Active</span>
                                    @else
                                        <span class="badge-inactive"><i class="bi bi-eye-slash me-1"></i>Inactive</span>
                                    @endif
                                </button>
                            </form>

                            {{-- Actions --}}
                            <div class="d-flex gap-1">
                                <a href="{{ route('testimonials.show', $t) }}"
                                   class="btn btn-outline-info btn-sm" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('testimonials.edit', $t) }}"
                                   class="btn btn-outline-warning btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('testimonials.destroy', $t) }}" method="POST"
                                      onsubmit="return confirm('Delete testimonial by {{ addslashes($t->name) }}?')">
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
        @if ($testimonials->hasPages())
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="text-muted small">
                    Showing {{ $testimonials->firstItem() }}–{{ $testimonials->lastItem() }}
                    of {{ $testimonials->total() }} testimonials
                </div>
                {{ $testimonials->links() }}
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
