{{-- Shared form partial for create & edit --}}
@php
    $isEdit = isset($event) && $event->exists;
    $action = $isEdit ? route('events.update', $event) : route('events.store');
@endphp

{{-- Quill CSS --}}
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" id="eventForm">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="row g-4">

        {{-- LEFT COLUMN --}}
        <div class="col-lg-8">

            {{-- Basic Info --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">Basic Information</h6>
                </div>
                <div class="card-body">

                    {{-- Title --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Title <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               placeholder="Event title"
                               value="{{ old('title', $event->title ?? '') }}">
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Short Description --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Short Description</label>
                        <textarea name="short_description" rows="3"
                                  class="form-control @error('short_description') is-invalid @enderror"
                                  placeholder="Brief summary shown in listings…">{{ old('short_description', $event->short_description ?? '') }}</textarea>
                        @error('short_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Long Description (Quill) --}}
                    <div class="mb-1">
                        <label class="form-label fw-semibold">Long Description</label>
                        <div id="quillEditor" style="min-height: 220px;">{!! old('long_description', $event->long_description ?? '') !!}</div>
                        <input type="hidden" name="long_description" id="longDescInput">
                        @error('long_description')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- Gallery Images --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">Event Gallery</h6>
                </div>
                <div class="card-body">

                    {{-- Existing gallery (edit mode) --}}
                    @if ($isEdit && !empty($event->event_images))
                        <label class="form-label fw-semibold">Current Images</label>
                        <div class="row g-2 mb-3" id="existingGallery">
                            @foreach ($event->event_images as $idx => $img)
                                <div class="col-auto" id="existing-{{ $idx }}">
                                    <div class="position-relative">
                                        <img src="{{ asset('storage/'.$img) }}"
                                             class="rounded border"
                                             width="90" height="90"
                                             style="object-fit:cover;" alt="">
                                        <button type="button"
                                                class="btn btn-danger btn-sm position-absolute top-0 end-0 p-0 d-flex align-items-center justify-content-center"
                                                style="width:20px;height:20px;border-radius:50%;transform:translate(40%,-40%);"
                                                onclick="removeExistingImage({{ $idx }}, {{ $event->id }})">
                                            <i class="bi bi-x" style="font-size:11px;"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <hr>
                        <label class="form-label fw-semibold">Add More Images</label>
                    @else
                        <label class="form-label fw-semibold">Upload Images</label>
                    @endif

                    {{-- Drop zone --}}
                    <div id="galleryZone"
                         class="border border-2 border-dashed rounded p-4 text-center bg-light"
                         style="cursor:pointer; transition:.2s;"
                         ondragover="event.preventDefault(); this.classList.add('border-primary','bg-primary-subtle');"
                         ondragleave="this.classList.remove('border-primary','bg-primary-subtle');"
                         ondrop="handleGalleryDrop(event)">
                        <input type="file" name="event_images[]" id="galleryInput"
                               accept="image/*" multiple class="d-none"
                               onchange="previewGallery(this)">
                        <i class="bi bi-images fs-2 text-muted d-block mb-2"></i>
                        <p class="mb-1 text-muted">
                            <a href="#" class="text-primary fw-semibold text-decoration-none"
                               onclick="event.preventDefault(); document.getElementById('galleryInput').click()">
                                Click to upload
                            </a>
                            or drag & drop
                        </p>
                        <small class="text-muted">JPG, PNG, GIF, WEBP — max 2 MB each</small>
                    </div>

                    <div id="galleryPreview" class="row g-2 mt-2"></div>

                    @error('event_images')   <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    @error('event_images.*') <div class="text-danger small mt-1">{{ $message }}</div> @enderror

                </div>
            </div>

        </div>

        {{-- RIGHT COLUMN --}}
        <div class="col-lg-4">

            {{-- Event Details --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">Event Details</h6>
                </div>
                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Event Date</label>
                        <input type="date" name="event_date"
                               class="form-control @error('event_date') is-invalid @enderror"
                               value="{{ old('event_date', isset($event->event_date) ? $event->event_date->format('Y-m-d') : '') }}">
                        @error('event_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Timing</label>
                        <input type="text" name="timing"
                               class="form-control @error('timing') is-invalid @enderror"
                               placeholder="e.g. 10:00 AM – 5:00 PM"
                               value="{{ old('timing', $event->timing ?? '') }}">
                        @error('timing') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Location</label>
                        <input type="text" name="location"
                               class="form-control @error('location') is-invalid @enderror"
                               placeholder="Venue or city"
                               value="{{ old('location', $event->location ?? '') }}">
                        @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tag</label>
                        <input type="text" name="tag"
                               class="form-control @error('tag') is-invalid @enderror"
                               placeholder="e.g. Conference, Workshop"
                               value="{{ old('tag', $event->tag ?? '') }}">
                        @error('tag') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-semibold">External URL</label>
                        <input type="url" name="url"
                               class="form-control @error('url') is-invalid @enderror"
                               placeholder="https://example.com"
                               value="{{ old('url', $event->url ?? '') }}">
                        @error('url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                </div>
            </div>

            {{-- Cover Image --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">Cover Image</h6>
                </div>
                <div class="card-body">

                    @if ($isEdit && $event->image_path)
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <img src="{{ asset('storage/'.$event->image_path) }}"
                                 class="rounded border" width="64" height="64"
                                 style="object-fit:cover;" alt="">
                            <small class="text-muted">Upload a new image to replace the current one.</small>
                        </div>
                    @endif

                    <div id="coverZone"
                         class="border border-2 border-dashed rounded p-3 text-center bg-light"
                         style="cursor:pointer; transition:.2s;"
                         ondragover="event.preventDefault(); this.classList.add('border-primary','bg-primary-subtle');"
                         ondragleave="this.classList.remove('border-primary','bg-primary-subtle');"
                         ondrop="handleCoverDrop(event)">
                        <input type="file" name="image_path" id="coverInput"
                               accept="image/*" class="d-none"
                               onchange="previewCover(this)">
                        <i class="bi bi-cloud-upload fs-3 text-muted d-block mb-1"></i>
                        <p class="mb-0 small text-muted">
                            <a href="#" class="text-primary text-decoration-none fw-semibold"
                               onclick="event.preventDefault(); document.getElementById('coverInput').click()">
                                Click to upload
                            </a>
                            or drag & drop
                        </p>
                        <small class="text-muted">Max 2 MB</small>
                    </div>

                    <div id="coverPreview" class="mt-3 d-none text-center">
                        <div class="position-relative d-inline-block">
                            <img id="coverPreviewImg" src="" alt="Cover preview"
                                 class="rounded border"
                                 style="max-width:100%; max-height:160px; object-fit:cover;">
                            <button type="button"
                                    class="btn btn-danger btn-sm position-absolute top-0 end-0 p-0 d-flex align-items-center justify-content-center"
                                    style="width:22px;height:22px;border-radius:50%;transform:translate(40%,-40%);"
                                    onclick="removeCoverPreview()">
                                <i class="bi bi-x" style="font-size:12px;"></i>
                            </button>
                        </div>
                    </div>

                    @error('image_path') <div class="text-danger small mt-2">{{ $message }}</div> @enderror

                </div>
            </div>

            {{-- Submit --}}
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-check-lg me-1"></i>
                    {{ $isEdit ? 'Update Event' : 'Create Event' }}
                </button>
                <a href="{{ route('events.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>

        </div>
    </div>

</form>

@section('js')
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script>
// ── Quill ─────────────────────────────────────────────────────
const quill = new Quill('#quillEditor', {
    theme: 'snow',
    placeholder: 'Write a detailed description of the event…',
    modules: {
        toolbar: [
            [{ header: [1, 2, 3, false] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ list: 'ordered' }, { list: 'bullet' }],
            ['blockquote', 'code-block', 'link'],
            [{ align: [] }],
            ['clean']
        ]
    }
});

document.getElementById('eventForm').addEventListener('submit', function () {
    document.getElementById('longDescInput').value = quill.root.innerHTML;
});

// ── Cover image ───────────────────────────────────────────────
function previewCover(input) {
    if (!input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('coverPreviewImg').src = e.target.result;
        document.getElementById('coverPreview').classList.remove('d-none');
    };
    reader.readAsDataURL(input.files[0]);
}

function removeCoverPreview() {
    document.getElementById('coverInput').value = '';
    document.getElementById('coverPreview').classList.add('d-none');
}

function handleCoverDrop(e) {
    e.preventDefault();
    document.getElementById('coverZone').classList.remove('border-primary', 'bg-primary-subtle');
    const file = e.dataTransfer.files[0];
    if (!file) return;
    const dt = new DataTransfer();
    dt.items.add(file);
    document.getElementById('coverInput').files = dt.files;
    previewCover(document.getElementById('coverInput'));
}

// ── Gallery images ────────────────────────────────────────────
let galleryFiles = [];

function previewGallery(input) {
    Array.from(input.files).forEach(addGalleryFile);
    rebuildGalleryInput();
}

function handleGalleryDrop(e) {
    e.preventDefault();
    document.getElementById('galleryZone').classList.remove('border-primary', 'bg-primary-subtle');
    Array.from(e.dataTransfer.files).forEach(addGalleryFile);
    rebuildGalleryInput();
}

function addGalleryFile(file) {
    const idx = galleryFiles.length;
    galleryFiles.push(file);
    const reader = new FileReader();
    reader.onload = e => {
        const col = document.createElement('div');
        col.className = 'col-auto';
        col.id = 'new-' + idx;
        col.innerHTML = `
            <div class="position-relative">
                <img src="${e.target.result}" class="rounded border"
                     width="90" height="90" style="object-fit:cover;" alt="">
                <button type="button"
                        class="btn btn-danger btn-sm position-absolute top-0 end-0 p-0
                               d-flex align-items-center justify-content-center"
                        style="width:20px;height:20px;border-radius:50%;transform:translate(40%,-40%);"
                        onclick="removeNewImage(${idx})">
                    <i class="bi bi-x" style="font-size:11px;"></i>
                </button>
            </div>`;
        document.getElementById('galleryPreview').appendChild(col);
    };
    reader.readAsDataURL(file);
}

function removeNewImage(idx) {
    galleryFiles[idx] = null;
    const el = document.getElementById('new-' + idx);
    if (el) el.remove();
    rebuildGalleryInput();
}

function rebuildGalleryInput() {
    const dt = new DataTransfer();
    galleryFiles.filter(Boolean).forEach(f => dt.items.add(f));
    document.getElementById('galleryInput').files = dt.files;
}

// ── Remove existing gallery image (AJAX) ──────────────────────
async function removeExistingImage(idx, eventId) {
    if (!confirm('Remove this image?')) return;
    try {
        const res = await fetch(`/events/${eventId}/gallery-image`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ index: idx })
        });
        if (res.ok) {
            document.getElementById('existing-' + idx)?.remove();
        } else {
            alert('Failed to remove image. Please try again.');
        }
    } catch {
        alert('Network error.');
    }
}
</script>
@endsection
