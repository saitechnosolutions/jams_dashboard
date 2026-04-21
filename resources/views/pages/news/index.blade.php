@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'News')
@section('content')

<div class="container-fluid px-4">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 fw-bold">News</h4>
        <a href="{{ route('news.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Add Article
        </a>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['label'=>'Total Articles', 'key'=>'total',    'icon'=>'bi-newspaper',  'color'=>'primary'],
            ['label'=>'Active',          'key'=>'active',   'icon'=>'bi-eye',         'color'=>'success'],
            ['label'=>'Inactive',        'key'=>'inactive', 'icon'=>'bi-eye-slash',   'color'=>'secondary'],
        ] as $s)
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="rounded-3 bg-{{ $s['color'] }}-subtle d-flex align-items-center justify-content-center"
                         style="width:46px;height:46px;flex-shrink:0;">
                        <i class="bi {{ $s['icon'] }} text-{{ $s['color'] }} fs-5"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold lh-1">{{ $stats[$s['key']] }}</div>
                        <div class="text-muted small">{{ $s['label'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Filters --}}
    <form method="GET" class="mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control"
                           placeholder="Search title, category, location…"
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
                    <a href="{{ route('news.index') }}" class="btn btn-outline-secondary">Clear</a>
                @endif
            </div>
        </div>
    </form>

    {{-- Table --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <span class="fw-semibold">
                Articles
                <span class="text-muted fw-normal fs-6 ms-1">({{ $news->total() }})</span>
            </span>
        </div>

        @if($news->isEmpty())
            <div class="card-body text-center py-5">
                <i class="bi bi-newspaper fs-1 text-muted d-block mb-3"></i>
                <p class="text-muted mb-3">No news articles found.</p>
                <a href="{{ route('news.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> Add First Article
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="60">Cover</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th class="text-end" width="130">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($news as $item)
                        <tr>
                            <td>
                                @if($item->featured_image)
                                    <img src="{{ asset('storage/'.$item->featured_image) }}"
                                         class="rounded border"
                                         width="48" height="48"
                                         style="object-fit:cover;"
                                         alt="">
                                @else
                                    <div class="rounded bg-light border d-flex align-items-center
                                                justify-content-center"
                                         style="width:48px;height:48px;">
                                        <i class="bi bi-image text-muted"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold text-truncate" style="max-width:240px;">
                                    {{ $item->title }}
                                </div>
                                <small class="text-muted font-monospace">{{ $item->slug }}</small>
                            </td>
                            <td>
                                @if($item->category)
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                        {{ $item->category }}
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-nowrap text-muted small">
                                {{ $item->date ? $item->date->format('d M Y') : '—' }}
                            </td>
                            <td class="text-muted small">{{ $item->location ?: '—' }}</td>
                            <td>
                                <span class="badge
                                    {{ $item->status === 'active'
                                        ? 'bg-success-subtle text-success border border-success-subtle'
                                        : 'bg-secondary-subtle text-secondary border' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('news.show', $item) }}"
                                       class="btn btn-outline-secondary" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('news.edit', $item) }}"
                                       class="btn btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button class="btn btn-outline-danger" title="Delete"
                                            onclick="confirmDelete('{{ route('news.destroy',$item) }}','{{ addslashes($item->title) }}')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($news->hasPages())
            <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small class="text-muted">
                    Showing {{ $news->firstItem() }}–{{ $news->lastItem() }} of {{ $news->total() }}
                </small>
                {{ $news->withQueryString()->links() }}
            </div>
            @endif
        @endif
    </div>
</div>


</div>
</main>
{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Delete Article</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-muted pt-0">
                Delete <strong id="deleteTitle" class="text-dark"></strong>?
                All associated images will also be removed permanently.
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

@section('js')
<script>
function confirmDelete(url, title) {
    document.getElementById('deleteForm').action = url;
    document.getElementById('deleteTitle').textContent = '"' + title + '"';
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
@endsection
@endsection
