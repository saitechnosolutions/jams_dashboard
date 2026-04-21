@extends('partials.layouts.master')

@section('title', $event->title . ' | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Event Details')
@section('pagetitle', 'Event Details')

@section('content')

<div class="container-fluid px-4 pb-5">

    {{-- ── Top Action Bar ──────────────────────────────────────── --}}
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('events.index') }}" class="text-decoration-none">
                            <i class="bi bi-calendar-event me-1"></i>Events
                        </a>
                    </li>
                    <li class="breadcrumb-item active text-truncate" style="max-width:260px;">
                        {{ $event->title }}
                    </li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('events.edit', $event) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
            <button type="button" class="btn btn-outline-danger btn-sm"
                    onclick="confirmDelete('{{ route('events.destroy', $event) }}')">
                <i class="bi bi-trash me-1"></i> Delete
            </button>
            <a href="{{ route('events.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    {{-- ── Alerts ───────────────────────────────────────────────── --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ══════════════════════════════════════════════════════════
         HERO BANNER
    ══════════════════════════════════════════════════════════ --}}
    @if ($event->image_path)
        <div class="rounded-3 overflow-hidden mb-4 position-relative shadow"
             style="height:380px;">
            <img src="{{ asset('storage/'.$event->image_path) }}"
                 class="w-100 h-100"
                 style="object-fit:cover;"
                 alt="{{ $event->title }}">
            {{-- Gradient overlay with title --}}
            <div class="position-absolute bottom-0 start-0 end-0 p-4"
                 style="background:linear-gradient(transparent, rgba(0,0,0,.75));">
                @if ($event->tag)
                    <span class="badge bg-warning text-dark fw-semibold mb-2"
                          style="font-size:11px;letter-spacing:.5px;">
                        {{ $event->tag }}
                    </span>
                @endif
                <h2 class="text-white fw-bold mb-2" style="text-shadow:0 2px 8px rgba(0,0,0,.4);">
                    {{ $event->title }}
                </h2>
                <div class="d-flex flex-wrap gap-2">
                    @if ($event->event_date)
                        <span class="badge bg-white bg-opacity-20 text-white border border-white border-opacity-25">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $event->event_date->format('d F Y') }}
                        </span>
                    @endif
                    @if ($event->timing)
                        <span class="badge bg-white bg-opacity-20 text-white border border-white border-opacity-25">
                            <i class="bi bi-clock me-1"></i>{{ $event->timing }}
                        </span>
                    @endif
                    @if ($event->location)
                        <span class="badge bg-white bg-opacity-20 text-white border border-white border-opacity-25">
                            <i class="bi bi-geo-alt me-1"></i>{{ $event->location }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    @else
        {{-- No image fallback --}}
        <div class="rounded-3 mb-4 p-4 p-md-5"
             style="background:linear-gradient(135deg,#1a1a2e,#16213e);min-height:180px;
                    display:flex;flex-direction:column;justify-content:flex-end;">
            @if ($event->tag)
                <span class="badge bg-warning text-dark fw-semibold mb-2"
                      style="font-size:11px;letter-spacing:.5px;align-self:flex-start;">
                    {{ $event->tag }}
                </span>
            @endif
            <h2 class="text-white fw-bold mb-3">{{ $event->title }}</h2>
            <div class="d-flex flex-wrap gap-2">
                @if ($event->event_date)
                    <span class="badge bg-white bg-opacity-15 text-white border border-white border-opacity-25">
                        <i class="bi bi-calendar3 me-1"></i>
                        {{ $event->event_date->format('d F Y') }}
                    </span>
                @endif
                @if ($event->timing)
                    <span class="badge bg-white bg-opacity-15 text-white border border-white border-opacity-25">
                        <i class="bi bi-clock me-1"></i>{{ $event->timing }}
                    </span>
                @endif
                @if ($event->location)
                    <span class="badge bg-white bg-opacity-15 text-white border border-white border-opacity-25">
                        <i class="bi bi-geo-alt me-1"></i>{{ $event->location }}
                    </span>
                @endif
            </div>
        </div>
    @endif

    {{-- ══════════════════════════════════════════════════════════
         TWO-COLUMN LAYOUT
    ══════════════════════════════════════════════════════════ --}}
    <div class="row g-4">

        {{-- ── LEFT: Main Content ──────────────────────────────── --}}
        <div class="col-lg-8">

            {{-- Short Description --}}
            @if ($event->short_description)
                <div class="card shadow-sm mb-4 border-0"
                     style="border-left:4px solid #0d6efd !important;">
                    <div class="card-body py-3">
                        <p class="mb-0 text-muted fs-6" style="line-height:1.75;">
                            {{ $event->short_description }}
                        </p>
                    </div>
                </div>
            @endif

            {{-- Long Description --}}
            @if ($event->long_description)
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-semibold">
                            <i class="bi bi-text-left text-primary me-2"></i>About This Event
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="event-description" style="line-height:1.85;color:#374151;">
                            {!! $event->long_description !!}
                        </div>
                    </div>
                </div>
            @endif

            {{-- Gallery Images --}}
            @if (!empty($event->event_images) && count($event->event_images) > 0)
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-semibold">
                            <i class="bi bi-images text-primary me-2"></i>Event Gallery
                        </h6>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                            {{ count($event->event_images) }} Photos
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="row g-2" id="galleryGrid">
                            @foreach ($event->event_images as $idx => $img)
                                <div class="col-6 col-sm-4 col-md-3">
                                    <div class="rounded overflow-hidden position-relative gallery-thumb"
                                         style="aspect-ratio:1;cursor:pointer;"
                                         onclick="openLightbox({{ $idx }})">
                                        <img src="{{ asset('storage/'.$img) }}"
                                             class="w-100 h-100 gallery-img"
                                             style="object-fit:cover;transition:transform .3s;"
                                             alt="Gallery photo {{ $idx + 1 }}"
                                             loading="lazy">
                                        <div class="gallery-overlay position-absolute inset-0
                                                    d-flex align-items-center justify-content-center"
                                             style="top:0;left:0;right:0;bottom:0;
                                                    background:rgba(0,0,0,.4);
                                                    opacity:0;transition:opacity .25s;">
                                            <i class="bi bi-zoom-in text-white fs-4"></i>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

        </div>

        {{-- ── RIGHT: Sidebar ──────────────────────────────────── --}}
        <div class="col-lg-4">

            {{-- Event Info Card --}}
            <div class="card shadow-sm mb-4" style="border-top:3px solid #0d6efd;">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-info-circle text-primary me-2"></i>Event Information
                    </h6>
                </div>
                <ul class="list-group list-group-flush">

                    @if ($event->event_date)
                    <li class="list-group-item d-flex align-items-start gap-3 py-3">
                        <div class="rounded-2 bg-primary-subtle d-flex align-items-center
                                    justify-content-center flex-shrink-0"
                             style="width:38px;height:38px;">
                            <i class="bi bi-calendar3 text-primary"></i>
                        </div>
                        <div>
                            <div class="text-muted" style="font-size:11px;font-weight:700;
                                 text-transform:uppercase;letter-spacing:.6px;">Date</div>
                            <div class="fw-semibold small mt-1">
                                {{ $event->event_date->format('l, d F Y') }}
                            </div>
                            @php $daysLeft = now()->diffInDays($event->event_date, false); @endphp
                            @if ($daysLeft > 0)
                                <div class="text-success" style="font-size:11px;font-weight:600;">
                                    <i class="bi bi-hourglass-split me-1"></i>{{ $daysLeft }} days to go
                                </div>
                            @elseif ($daysLeft == 0)
                                <div class="text-warning" style="font-size:11px;font-weight:600;">
                                    <i class="bi bi-star-fill me-1"></i>Today!
                                </div>
                            @else
                                <div class="text-muted" style="font-size:11px;">
                                    {{ $event->event_date->diffForHumans() }}
                                </div>
                            @endif
                        </div>
                    </li>
                    @endif

                    @if ($event->timing)
                    <li class="list-group-item d-flex align-items-start gap-3 py-3">
                        <div class="rounded-2 bg-success-subtle d-flex align-items-center
                                    justify-content-center flex-shrink-0"
                             style="width:38px;height:38px;">
                            <i class="bi bi-clock text-success"></i>
                        </div>
                        <div>
                            <div class="text-muted" style="font-size:11px;font-weight:700;
                                 text-transform:uppercase;letter-spacing:.6px;">Timing</div>
                            <div class="fw-semibold small mt-1">{{ $event->timing }}</div>
                        </div>
                    </li>
                    @endif

                    @if ($event->location)
                    <li class="list-group-item d-flex align-items-start gap-3 py-3">
                        <div class="rounded-2 bg-warning-subtle d-flex align-items-center
                                    justify-content-center flex-shrink-0"
                             style="width:38px;height:38px;">
                            <i class="bi bi-geo-alt text-warning"></i>
                        </div>
                        <div>
                            <div class="text-muted" style="font-size:11px;font-weight:700;
                                 text-transform:uppercase;letter-spacing:.6px;">Location</div>
                            <div class="fw-semibold small mt-1">{{ $event->location }}</div>
                        </div>
                    </li>
                    @endif

                    @if ($event->tag)
                    <li class="list-group-item d-flex align-items-start gap-3 py-3">
                        <div class="rounded-2 bg-info-subtle d-flex align-items-center
                                    justify-content-center flex-shrink-0"
                             style="width:38px;height:38px;">
                            <i class="bi bi-tag text-info"></i>
                        </div>
                        <div>
                            <div class="text-muted" style="font-size:11px;font-weight:700;
                                 text-transform:uppercase;letter-spacing:.6px;">Category</div>
                            <div class="mt-1">
                                <span class="badge bg-primary-subtle text-primary
                                             border border-primary-subtle px-2 py-1">
                                    {{ $event->tag }}
                                </span>
                            </div>
                        </div>
                    </li>
                    @endif

                    @if ($event->url)
                    <li class="list-group-item d-flex align-items-start gap-3 py-3">
                        <div class="rounded-2 bg-secondary-subtle d-flex align-items-center
                                    justify-content-center flex-shrink-0"
                             style="width:38px;height:38px;">
                            <i class="bi bi-link-45deg text-secondary"></i>
                        </div>
                        <div class="overflow-hidden">
                            <div class="text-muted" style="font-size:11px;font-weight:700;
                                 text-transform:uppercase;letter-spacing:.6px;">Event URL</div>
                            <a href="{{ $event->url }}" target="_blank"
                               class="small text-primary text-decoration-none fw-semibold text-break mt-1 d-block">
                                {{ Str::limit($event->url, 38) }}
                                <i class="bi bi-box-arrow-up-right ms-1" style="font-size:10px;"></i>
                            </a>
                        </div>
                    </li>
                    @endif

                </ul>

                {{-- Visit Event CTA --}}
                @if ($event->url)
                <div class="card-body pt-0">
                    <a href="{{ $event->url }}" target="_blank"
                       class="btn btn-primary w-100">
                        <i class="bi bi-box-arrow-up-right me-2"></i>Visit Event Page
                    </a>
                </div>
                @endif
            </div>

            {{-- Quick Actions --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-lightning text-primary me-2"></i>Quick Actions
                    </h6>
                </div>
                <div class="card-body d-grid gap-2">
                    <a href="{{ route('events.edit', $event) }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-pencil me-2"></i>Edit This Event
                    </a>
                    <a href="{{ route('events.create') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-plus-lg me-2"></i>Create New Event
                    </a>
                    <a href="{{ route('events.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-list-ul me-2"></i>All Events
                    </a>
                    <button type="button" class="btn btn-outline-danger btn-sm"
                            onclick="confirmDelete('{{ route('events.destroy', $event) }}')">
                        <i class="bi bi-trash me-2"></i>Delete Event
                    </button>
                </div>
            </div>

            {{-- Timestamps --}}
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted small">
                            <i class="bi bi-clock-history me-1"></i>Created
                        </span>
                        <span class="small fw-semibold">
                            {{ $event->created_at->format('d M Y, h:i A') }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">
                            <i class="bi bi-pencil-square me-1"></i>Updated
                        </span>
                        <span class="small fw-semibold">
                            {{ $event->updated_at->diffForHumans() }}
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

{{-- ══════════════════════════════════════════════════════════
     LIGHTBOX MODAL (for gallery)
══════════════════════════════════════════════════════════ --}}
@if (!empty($event->event_images) && count($event->event_images) > 0)
<div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-dark border-0">
            <div class="modal-header border-0 pb-0">
                <span class="text-white small" id="lightboxCaption">Photo 1 of {{ count($event->event_images) }}</span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center px-2 py-3 position-relative">
                {{-- Prev button --}}
                @if (count($event->event_images) > 1)
                <button type="button" class="btn btn-dark position-absolute top-50 start-0
                                             translate-middle-y ms-2 rounded-circle"
                        style="width:44px;height:44px;z-index:10;"
                        onclick="lightboxNav(-1)">
                    <i class="bi bi-chevron-left text-white"></i>
                </button>
                @endif

                <img id="lightboxImg" src="" alt="Gallery photo"
                     class="img-fluid rounded"
                     style="max-height:75vh;object-fit:contain;">

                {{-- Next button --}}
                @if (count($event->event_images) > 1)
                <button type="button" class="btn btn-dark position-absolute top-50 end-0
                                             translate-middle-y me-2 rounded-circle"
                        style="width:44px;height:44px;z-index:10;"
                        onclick="lightboxNav(1)">
                    <i class="bi bi-chevron-right text-white"></i>
                </button>
                @endif
            </div>
            {{-- Thumbnail strip --}}
            <div class="modal-footer border-0 justify-content-center py-2"
                 style="background:#111; overflow-x:auto; flex-wrap:nowrap; gap:6px;">
                @foreach ($event->event_images as $idx => $img)
                    <img src="{{ asset('storage/'.$img) }}"
                         class="rounded lightbox-thumb"
                         id="thumb-{{ $idx }}"
                         style="width:52px;height:52px;object-fit:cover;cursor:pointer;
                                opacity:.55;border:2px solid transparent;transition:.2s;flex-shrink:0;"
                         onclick="jumpLightbox({{ $idx }})"
                         alt="">
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif

{{-- Delete Confirm Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Delete Event</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-muted pt-0">
                Are you sure you want to delete
                <strong class="text-dark">{{ $event->title }}</strong>?
                All associated images will be permanently removed.
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i> Yes, Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
</main>

@section('js')
<style>
    /* Gallery hover */
    .gallery-thumb:hover .gallery-img  { transform: scale(1.07); }
    .gallery-thumb:hover .gallery-overlay { opacity: 1 !important; }

    /* Event description content styles */
    .event-description h1,
    .event-description h2,
    .event-description h3 { font-weight: 700; margin: 1.2em 0 .5em; }
    .event-description p  { margin-bottom: 1em; }
    .event-description ul,
    .event-description ol { padding-left: 1.5em; margin-bottom: 1em; }
    .event-description blockquote {
        border-left: 4px solid #0d6efd;
        padding: 10px 16px;
        background: #f0f4ff;
        border-radius: 0 6px 6px 0;
        color: #555;
        margin: 1em 0;
    }

    /* Active lightbox thumbnail */
    .lightbox-thumb.active {
        opacity: 1 !important;
        border-color: #0d6efd !important;
    }
</style>

<script>
// ── Delete confirm ─────────────────────────────────────────────
function confirmDelete(url) {
    document.getElementById('deleteForm').action = url;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

@if (!empty($event->event_images) && count($event->event_images) > 0)
// ── Lightbox ───────────────────────────────────────────────────
const galleryImages = @json(collect($event->event_images)->map(fn($img) => asset('storage/'.$img)));
const totalImages   = galleryImages.length;
let currentIdx      = 0;
let lightboxModal   = null;

function openLightbox(idx) {
    currentIdx   = idx;
    lightboxModal = new bootstrap.Modal(document.getElementById('lightboxModal'));
    updateLightbox();
    lightboxModal.show();
}

function jumpLightbox(idx) {
    currentIdx = idx;
    updateLightbox();
}

function lightboxNav(dir) {
    currentIdx = (currentIdx + dir + totalImages) % totalImages;
    updateLightbox();
}

function updateLightbox() {
    // Update image
    document.getElementById('lightboxImg').src = galleryImages[currentIdx];

    // Update caption
    document.getElementById('lightboxCaption').textContent =
        'Photo ' + (currentIdx + 1) + ' of ' + totalImages;

    // Update thumbnails
    document.querySelectorAll('.lightbox-thumb').forEach((t, i) => {
        t.classList.toggle('active', i === currentIdx);
    });
}

// Keyboard navigation
document.addEventListener('keydown', function (e) {
    const modal = document.getElementById('lightboxModal');
    if (!modal.classList.contains('show')) return;
    if (e.key === 'ArrowRight') lightboxNav(1);
    if (e.key === 'ArrowLeft')  lightboxNav(-1);
});
@endif
</script>
@endsection

@endsection
