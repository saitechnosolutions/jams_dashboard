@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')

<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 fw-bold">{{ $gallery->title }}</h4>
        <div class="d-flex gap-2">
            <a href="{{ route('gallery.edit', $gallery) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
            <button onclick="confirmDelete('{{ route('gallery.destroy',$gallery) }}','{{ addslashes($gallery->title) }}')"
                    class="btn btn-outline-danger btn-sm">
                <i class="bi bi-trash me-1"></i> Delete
            </button>
            <a href="{{ route('gallery.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- Image --}}
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-3 bg-light text-center" style="border-radius:inherit;">
                    <img src="{{ asset('storage/'.$gallery->image_path) }}"
                         class="img-fluid rounded shadow-sm"
                         style="max-height:520px; object-fit:contain;"
                         alt="{{ $gallery->title }}">
                </div>
            </div>
        </div>

        {{-- Details panel --}}
        <div class="col-lg-4">

            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">Details</h6>
                </div>
                <ul class="list-group list-group-flush">

                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="text-muted small">Status</span>
                        <span class="badge {{ $gallery->is_active
                            ? 'bg-success-subtle text-success border border-success-subtle'
                            : 'bg-secondary-subtle text-secondary border' }}">
                            {{ $gallery->is_active ? 'Active' : 'Hidden' }}
                        </span>
                    </li>

                    @if($gallery->category)
                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="text-muted small">Category</span>
                        <a href="{{ route('gallery.index', ['category' => $gallery->category]) }}"
                           class="badge bg-dark bg-opacity-75 text-white text-decoration-none">
                            {{ $gallery->category }}
                        </a>
                    </li>
                    @endif

                    <li class="list-group-item py-3">
                        <div class="text-muted small mb-1">Title</div>
                        <div class="fw-semibold">{{ $gallery->title }}</div>
                    </li>

                    @if($gallery->short_description)
                    <li class="list-group-item py-3">
                        <div class="text-muted small mb-1">Description</div>
                        <div>{{ $gallery->short_description }}</div>
                    </li>
                    @endif

                    <li class="list-group-item d-flex justify-content-between py-3">
                        <span class="text-muted small">Sort Order</span>
                        <span>{{ $gallery->sort_order }}</span>
                    </li>

                    <li class="list-group-item py-3">
                        <div class="text-muted small">Added {{ $gallery->created_at->format('d M Y, h:i A') }}</div>
                        @if($gallery->updated_at->ne($gallery->created_at))
                            <div class="text-muted small">Updated {{ $gallery->updated_at->format('d M Y, h:i A') }}</div>
                        @endif
                    </li>

                </ul>
            </div>

            {{-- Quick actions --}}
            <div class="card shadow-sm">
                <div class="card-body d-grid gap-2">
                    <a href="{{ route('gallery.edit', $gallery) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-2"></i> Edit Photo
                    </a>

                    {{-- Toggle visibility --}}
                    <form method="POST" action="{{ route('gallery.toggle', $gallery) }}" id="toggleForm">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-{{ $gallery->is_active ? 'eye-slash' : 'eye' }} me-2"></i>
                            {{ $gallery->is_active ? 'Hide from Gallery' : 'Show in Gallery' }}
                        </button>
                    </form>

                    <a href="{{ asset('storage/'.$gallery->image_path) }}"
                       download class="btn btn-outline-secondary">
                        <i class="bi bi-download me-2"></i> Download Image
                    </a>

                    <button onclick="confirmDelete('{{ route('gallery.destroy',$gallery) }}','{{ addslashes($gallery->title) }}')"
                            class="btn btn-outline-danger">
                        <i class="bi bi-trash me-2"></i> Delete Photo
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- Delete Modal --}}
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

@push('scripts')
<script>
function confirmDelete(url, title) {
    document.getElementById('deleteForm').action = url;
    document.getElementById('deleteTitle').textContent = '"' + title + '"';
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

// AJAX toggle on show page
document.getElementById('toggleForm').addEventListener('submit', function (e) {
    e.preventDefault();
    fetch(this.action, {
        method : 'PATCH',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
    }).then(() => location.reload());
});
</script>
@endpush
@endsection
