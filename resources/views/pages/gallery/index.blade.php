@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')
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
<div class="container-fluid px-4">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 fw-bold">Gallery</h4>
        <a href="{{ route('gallery.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Add Photo
        </a>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filters --}}
    <form method="GET" class="mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control"
                           placeholder="Search title, category…"
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-2">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-secondary">Filter</button>
                @if(request()->hasAny(['search','category','status']))
                    <a href="{{ route('gallery.index') }}" class="btn btn-outline-secondary">Clear</a>
                @endif
            </div>
        </div>
    </form>

    {{-- Category pills --}}
    @if($categories->isNotEmpty())
        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="{{ route('gallery.index') }}"
               class="btn btn-sm {{ !request('category') ? 'btn-dark' : 'btn-outline-secondary' }}">
                All
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('gallery.index', ['category' => $cat]) }}"
                   class="btn btn-sm {{ request('category') === $cat ? 'btn-dark' : 'btn-outline-secondary' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>
    @endif

    {{-- Empty state --}}
    @if($galleries->isEmpty())
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-images fs-1 text-muted d-block mb-3"></i>
                <p class="text-muted mb-3">No photos found.</p>
                <a href="{{ route('gallery.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> Add First Photo
                </a>
            </div>
        </div>
    @else

        {{-- Info bar --}}
        <div class="d-flex align-items-center justify-content-between mb-3">
            <small class="text-muted">
                {{ $galleries->total() }} photo{{ $galleries->total() !== 1 ? 's' : '' }}
                @if(request('category')) in <strong>{{ request('category') }}</strong> @endif
            </small>
        </div>

        {{-- Photo Grid --}}
        <div class="row g-3">
            @foreach($galleries as $item)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100 gallery-card"
                     style="border-radius:12px; overflow:hidden;">

                    {{-- Image --}}
                    <div class="position-relative overflow-hidden bg-light"
                         style="aspect-ratio:1;">
                        <img src="{{ asset('storage/'.$item->image_path) }}"
                             class="w-100 h-100 gallery-img"
                             style="object-fit:cover; transition:transform .3s ease;"
                             alt="{{ $item->title }}"
                             loading="lazy">

                        {{-- Hover overlay --}}
                        <div class="gallery-overlay position-absolute top-0 start-0 w-100 h-100
                                    d-flex align-items-center justify-content-center gap-2"
                             style="background:rgba(0,0,0,.45); opacity:0; transition:opacity .25s;">
                            <a href="{{ route('gallery.show', $item) }}"
                               class="btn btn-sm btn-light rounded-circle p-0 d-flex align-items-center justify-content-center"
                               style="width:36px;height:36px;" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('gallery.edit', $item) }}"
                               class="btn btn-sm btn-primary rounded-circle p-0 d-flex align-items-center justify-content-center"
                               style="width:36px;height:36px;" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button class="btn btn-sm btn-danger rounded-circle p-0 d-flex align-items-center justify-content-center"
                                    style="width:36px;height:36px;" title="Delete"
                                    onclick="confirmDelete('{{ route('gallery.destroy',$item) }}','{{ addslashes($item->title) }}')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>

                        {{-- Hidden badge --}}
                        @if(!$item->is_active)
                            <span class="position-absolute top-0 start-0 m-2 badge bg-secondary">
                                Hidden
                            </span>
                        @endif

                        {{-- Category badge --}}
                        @if($item->category)
                            <span class="position-absolute top-0 end-0 m-2 badge bg-dark bg-opacity-75">
                                {{ $item->category }}
                            </span>
                        @endif
                    </div>

                    {{-- Card body --}}
                    <div class="card-body p-3">
                        <h6 class="mb-1 fw-semibold text-truncate" title="{{ $item->title }}">
                            {{ $item->title }}
                        </h6>
                        @if($item->short_description)
                            <p class="text-muted small mb-2 text-truncate mb-0">
                                {{ $item->short_description }}
                            </p>
                        @endif
                    </div>

                    {{-- Footer --}}
                    <div class="card-footer bg-white border-top px-3 py-2
                                d-flex align-items-center justify-content-between">
                        {{-- Toggle --}}
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input toggle-active" type="checkbox"
                                   role="switch"
                                   id="toggle_{{ $item->id }}"
                                   {{ $item->is_active ? 'checked' : '' }}
                                   data-url="{{ route('gallery.toggle', $item) }}"
                                   title="{{ $item->is_active ? 'Active' : 'Hidden' }}">
                        </div>
                        <div class="d-flex gap-1">
                            <a href="{{ route('gallery.edit', $item) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-danger"
                                    onclick="confirmDelete('{{ route('gallery.destroy',$item) }}','{{ addslashes($item->title) }}')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>

                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
         @if($galleries->hasPages())
        <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap">

    <small class="text-muted">
        Showing {{ $galleries->firstItem() }}–{{ $galleries->lastItem() }} of {{ $galleries->total() }}
    </small>

    <div class="d-flex justify-content-end  w-md-auto">
        {{ $galleries->withQueryString()->links('pagination::bootstrap-5') }}
    </div>

</div>
        @endif

    @endif

</div>
</div>
</main>

{{-- Delete Confirm Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Delete Photo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-muted pt-0">
                Delete <strong id="deleteTitle" class="text-dark"></strong>?
                The image file will be permanently removed.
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

@push('styles')
<style>
.gallery-card:hover .gallery-overlay { opacity: 1 !important; }
.gallery-card:hover .gallery-img     { transform: scale(1.06); }
.gallery-card                        { transition: box-shadow .2s; }
.gallery-card:hover                  { box-shadow: 0 8px 28px rgba(0,0,0,.14) !important; }
</style>
@endpush

@section('js')
<script>
// ── Delete confirm ─────────────────────────────────────────────
function confirmDelete(url, title) {
    document.getElementById('deleteForm').action = url;
    document.getElementById('deleteTitle').textContent = '"' + title + '"';
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

// ── Toggle active (AJAX) ───────────────────────────────────────
document.querySelectorAll('.toggle-active').forEach(toggle => {
    toggle.addEventListener('change', async function () {
        const card = this.closest('.gallery-card');
        try {
            const res  = await fetch(this.dataset.url, {
                method : 'PATCH',
                headers: {
                    'X-CSRF-TOKEN' : document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type' : 'application/json',
                },
            });
            const data = await res.json();
            if (data.success) {
                // Toggle "Hidden" badge
                const badge = card.querySelector('.badge.bg-secondary');
                if (!data.is_active && !badge) {
                    const img = card.querySelector('.position-relative');
                    img.insertAdjacentHTML('beforeend',
                        '<span class="position-absolute top-0 start-0 m-2 badge bg-secondary">Hidden</span>');
                } else if (data.is_active && badge) {
                    badge.remove();
                }
                // Dim card if hidden
                card.style.opacity = data.is_active ? '1' : '0.55';
                this.title = data.is_active ? 'Active' : 'Hidden';
            }
        } catch (e) {
            this.checked = !this.checked; // revert on failure
        }
    });
});
</script>
@endsection
@endsection
