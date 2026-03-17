@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')


<div class="container-fluid px-4">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 fw-bold text-truncate pe-3" style="max-width:70%;">{{ $news->title }}</h4>
        <div class="d-flex gap-2 flex-shrink-0">
            <a href="{{ route('news.edit', $news) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
            <button onclick="confirmDelete('{{ route('news.destroy',$news) }}','{{ addslashes($news->title) }}')"
                    class="btn btn-outline-danger btn-sm">
                <i class="bi bi-trash me-1"></i> Delete
            </button>
            <a href="{{ route('news.index') }}" class="btn btn-outline-secondary btn-sm">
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

        {{-- ── Main Content ─────────────────────────────────────── --}}
        <div class="col-lg-8">

            {{-- Cover image --}}
            @if($news->featured_image)
                <div class="mb-4">
                    <img src="{{ asset('storage/'.$news->featured_image) }}"
                         class="img-fluid w-100 rounded shadow-sm"
                         style="max-height:420px; object-fit:cover;"
                         alt="{{ $news->title }}">
                </div>
            @endif

            {{-- Short description --}}
            @if($news->short_description)
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <p class="lead mb-0 text-muted">{{ $news->short_description }}</p>
                    </div>
                </div>
            @endif

            {{-- Long description --}}
            @if($news->long_description)
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-semibold">Full Article</h6>
                    </div>
                    <div class="card-body">
                        <div class="news-content" style="line-height:1.8;">
                            {!! $news->long_description !!}
                        </div>
                    </div>
                </div>
            @endif

            {{-- Gallery --}}
            @if(!empty($news->images))
                <div class="card shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-semibold">Gallery</h6>
                        <span class="badge bg-secondary">{{ count($news->images) }} images</span>
                    </div>
                    <div class="card-body">
                        <div class="row g-2">
                            @foreach($news->images as $img)
                                <div class="col-6 col-md-4 col-lg-3">
                                    <a href="{{ asset('storage/'.$img) }}" target="_blank">
                                        <img src="{{ asset('storage/'.$img) }}"
                                             class="img-fluid rounded border w-100"
                                             style="height:110px; object-fit:cover;"
                                             alt="">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

        </div>

        {{-- ── Sidebar ───────────────────────────────────────────── --}}
        <div class="col-lg-4">

            {{-- Status & Meta --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">Article Info</h6>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between py-3">
                        <span class="text-muted small">Status</span>
                        <span class="badge
                            {{ $news->status === 'active'
                                ? 'bg-success-subtle text-success border border-success-subtle'
                                : 'bg-secondary-subtle text-secondary border' }}">
                            {{ ucfirst($news->status) }}
                        </span>
                    </li>

                    @if($news->date)
                    <li class="list-group-item d-flex justify-content-between py-3">
                        <span class="text-muted small"><i class="bi bi-calendar3 me-1"></i>Date</span>
                        <span class="fw-semibold small">{{ $news->date->format('d M Y') }}</span>
                    </li>
                    @endif

                    @if($news->category)
                    <li class="list-group-item d-flex justify-content-between py-3">
                        <span class="text-muted small"><i class="bi bi-tag me-1"></i>Category</span>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                            {{ $news->category }}
                        </span>
                    </li>
                    @endif

                    @if($news->location)
                    <li class="list-group-item d-flex justify-content-between py-3">
                        <span class="text-muted small"><i class="bi bi-geo-alt me-1"></i>Location</span>
                        <span class="fw-semibold small">{{ $news->location }}</span>
                    </li>
                    @endif

                    <li class="list-group-item py-3">
                        <div class="text-muted small mb-1">Slug</div>
                        <code class="small">/news/{{ $news->slug }}</code>
                    </li>

                    <li class="list-group-item py-3">
                        <div class="text-muted small">
                            Published: {{ $news->created_at->format('d M Y, h:i A') }}
                        </div>
                        @if($news->updated_at->ne($news->created_at))
                            <div class="text-muted small">
                                Updated: {{ $news->updated_at->format('d M Y, h:i A') }}
                            </div>
                        @endif
                    </li>
                </ul>
            </div>

            {{-- SEO --}}
            @if($news->meta_title || $news->meta_description)
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold"><i class="bi bi-search me-2 text-primary"></i>SEO</h6>
                </div>
                <div class="card-body">
                    {{-- Google Preview --}}
                    <div class="p-3 bg-white border rounded" style="font-size:13px;">
                        <div class="text-muted small mb-1">
                            yoursite.com › news › {{ $news->slug }}
                        </div>
                        <div class="text-primary fw-semibold" style="font-size:16px;">
                            {{ $news->meta_title ?: $news->title }}
                        </div>
                        @if($news->meta_description)
                            <div class="text-muted mt-1" style="font-size:13px; line-height:1.5;">
                                {{ Str::limit($news->meta_description, 160) }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            {{-- Quick actions --}}
            <div class="card shadow-sm">
                <div class="card-body d-grid gap-2">
                    <a href="{{ route('news.edit', $news) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-2"></i> Edit Article
                    </a>
                    <button onclick="confirmDelete('{{ route('news.destroy',$news) }}','{{ addslashes($news->title) }}')"
                            class="btn btn-outline-danger">
                        <i class="bi bi-trash me-2"></i> Delete Article
                    </button>
                </div>
            </div>

        </div>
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
                All images will be permanently removed.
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
.news-content h1, .news-content h2, .news-content h3 { margin: 1em 0 .5em; }
.news-content p  { margin-bottom: 1em; }
.news-content ul, .news-content ol { padding-left: 1.5em; margin-bottom: 1em; }
.news-content blockquote {
    border-left: 4px solid #dee2e6;
    padding-left: 1em;
    color: #6c757d;
    margin: 1em 0;
}
</style>
@endpush

@push('scripts')
<script>
function confirmDelete(url, title) {
    document.getElementById('deleteForm').action = url;
    document.getElementById('deleteTitle').textContent = '"' + title + '"';
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
@endpush
@endsection
