@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')

@section('content')

<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 fw-bold">Events</h4>
        <a href="{{ route('events.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> New Event
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filters --}}
    <form method="GET" action="{{ route('events.index') }}" class="mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control"
                           placeholder="Search title, tag, location…"
                           value="{{ request('search') }}">
                </div>
            </div>
            @if (!empty($tags) && $tags->isNotEmpty())
                <div class="col-md-3">
                    <select name="tag" class="form-select">
                        <option value="">All Tags</option>
                        @foreach ($tags as $tag)
                            <option value="{{ $tag }}" {{ request('tag') == $tag ? 'selected' : '' }}>
                                {{ $tag }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-secondary">Filter</button>
                @if (request()->hasAny(['search', 'tag']))
                    <a href="{{ route('events.index') }}" class="btn btn-outline-secondary">Clear</a>
                @endif
            </div>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <span class="fw-semibold">
                All Events
                <span class="text-muted fw-normal fs-6 ms-1">({{ $events->total() }})</span>
            </span>
        </div>

        @if ($events->isEmpty())
            <div class="card-body text-center py-5">
                <i class="bi bi-calendar-x fs-1 text-muted d-block mb-3"></i>
                <p class="text-muted mb-3">No events found.</p>
                <a href="{{ route('events.create') }}" class="btn btn-primary">Create First Event</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="50">#</th>
                            <th width="60">Cover</th>
                            <th>Title</th>
                            <th>Date</th>
                            <th>Location</th>
                            <th>Tag</th>
                            <th>Timing</th>
                            <th class="text-end" width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($events as $event)
                        <tr>
                            <td class="text-muted small">{{ $event->id }}</td>
                            <td>
                                @if ($event->image_path)
                                    <img src="{{ asset('storage/'.$event->image_path) }}"
                                         class="rounded" width="44" height="44"
                                         style="object-fit:cover;" alt="">
                                @else
                                    <div class="rounded bg-light d-flex align-items-center justify-content-center"
                                         style="width:44px;height:44px;">
                                        <i class="bi bi-image text-muted"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold text-truncate" style="max-width:220px;">
                                    {{ $event->title }}
                                </div>
                                @if ($event->short_description)
                                    <small class="text-muted text-truncate d-block" style="max-width:220px;">
                                        {{ $event->short_description }}
                                    </small>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                {{ $event->event_date ? $event->event_date->format('d M Y') : '—' }}
                            </td>
                            <td>{{ $event->location ?: '—' }}</td>
                            <td>
                                @if ($event->tag)
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                        {{ $event->tag }}
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-muted small">{{ $event->timing ?: '—' }}</td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('events.show', $event) }}"
                                       class="btn btn-outline-secondary" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('events.edit', $event) }}"
                                       class="btn btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button"
                                            class="btn btn-outline-danger" title="Delete"
                                            onclick="confirmDelete('{{ route('events.destroy', $event) }}')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($events->hasPages())
                <div class="card-footer bg-white d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <small class="text-muted">
                        Showing {{ $events->firstItem() }}–{{ $events->lastItem() }} of {{ $events->total() }}
                    </small>
                    {{ $events->withQueryString()->links() }}
                </div>
            @endif
        @endif
    </div>
</div>


{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Delete Event</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-muted pt-0">
                Are you sure you want to delete this event? This will remove all associated images and cannot be undone.
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
    </main>

@section('js')
<script>
function confirmDelete(url) {
    document.getElementById('deleteForm').action = url;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
@endsection
@endsection
