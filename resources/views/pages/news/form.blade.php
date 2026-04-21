{{-- Shared form partial --}}
@php
    $isEdit = isset($news) && $news->exists;
    $action = $isEdit ? route('news.update', $news) : route('news.store');
@endphp

{{-- Quill CSS --}}
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" id="newsForm">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="row g-4">

        {{-- ══════════════════════════════════════════════════════
             LEFT COLUMN  (col-lg-8)
        ══════════════════════════════════════════════════════ --}}
        <div class="col-lg-8">

            {{-- ── Main Content ──────────────────────────────────── --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-newspaper text-primary me-2"></i>Article Content
                    </h6>
                </div>
                <div class="card-body">

                    {{-- Title --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Title <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="title" id="titleInput"
                               class="form-control form-control-lg @error('title') is-invalid @enderror"
                               placeholder="Article title"
                               value="{{ old('title', $news->title ?? '') }}"
                               oninput="autoSlug(this.value)">
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Short Description --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Short Description</label>
                        <textarea name="short_description" rows="3"
                                  class="form-control @error('short_description') is-invalid @enderror"
                                  placeholder="Brief summary shown in listings…"
                                  maxlength="500"
                                  oninput="document.getElementById('sdCount').textContent=this.value.length+'/500'">{{ old('short_description', $news->short_description ?? '') }}</textarea>
                        <div class="d-flex justify-content-between mt-1">
                            @error('short_description')
                                <div class="text-danger small">{{ $message }}</div>
                            @else
                                <div></div>
                            @enderror
                            <small class="text-muted" id="sdCount">
                                {{ strlen(old('short_description', $news->short_description ?? '')) }}/500
                            </small>
                        </div>
                    </div>

                    {{-- Long Description (Quill) --}}
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Long Description</label>
                        {{--  <div id="quillEditor" style="min-height:240px;">{{ old('long_description', $news->long_description ?? '') }}</div>  --}}
                        <div id="quillEditor" style="min-height:240px;">{!! old('long_description', $news->long_description ?? '') !!}</div>
                        <input type="hidden" name="long_description" id="longDescInput">
                        @error('long_description')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- ── Cover Image ────────────────────────────────────── --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-card-image text-primary me-2"></i>Cover / Featured Image
                    </h6>
                </div>
                <div class="card-body">

                    {{-- Current cover --}}
                    @if($isEdit && $news->featured_image)
                        <div class="d-flex align-items-center gap-3 mb-3 p-3
                                    bg-success-subtle rounded border border-success-subtle"
                             id="currentCoverWrap">
                            <img src="{{ asset('storage/'.$news->featured_image) }}"
                                 class="rounded border"
                                 style="width:72px;height:72px;object-fit:cover;"
                                 alt="">
                            <div>
                                <div class="small fw-semibold text-success">Current cover image</div>
                                <div class="small text-muted">Upload a new one to replace it.</div>
                            </div>
                        </div>
                    @endif

                    <div id="coverDropZone"
                         class="border border-2 border-dashed rounded-3 text-center p-4"
                         style="cursor:pointer; background:#f8f9fa; transition:.2s;"
                         ondragover="event.preventDefault(); this.style.borderColor='#0d6efd'; this.style.background='#eef3ff';"
                         ondragleave="this.style.borderColor=''; this.style.background='#f8f9fa';"
                         ondrop="handleCoverDrop(event)">
                        <input type="file" name="featured_image" id="coverInput"
                               accept="image/*" class="d-none @error('featured_image') is-invalid @enderror"
                               onchange="previewCover(this)">
                        <i class="bi bi-cloud-upload fs-2 text-muted mb-2 d-block"></i>
                        <p class="mb-1 small">
                            <a href="#" class="fw-semibold text-decoration-none"
                               onclick="event.preventDefault(); document.getElementById('coverInput').click()">
                                Click to upload
                            </a>
                            or drag & drop
                        </p>
                        <small class="text-muted">JPG, PNG, WEBP — max 4 MB</small>
                    </div>

                    <div id="coverPreview" class="mt-3 text-center d-none">
                        <div class="position-relative d-inline-block">
                            <img id="coverPreviewImg" src="" alt="Cover preview"
                                 class="img-fluid rounded shadow-sm"
                                 style="max-height:180px; object-fit:contain;">
                            <button type="button"
                                    class="btn btn-sm btn-danger rounded-circle p-0 position-absolute
                                           top-0 end-0 d-flex align-items-center justify-content-center"
                                    style="width:24px;height:24px;transform:translate(40%,-40%);"
                                    onclick="clearCoverPreview()">
                                <i class="bi bi-x" style="font-size:13px;"></i>
                            </button>
                        </div>
                    </div>

                    @error('featured_image')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror

                </div>
            </div>

            {{-- ── Gallery Images ─────────────────────────────────── --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-images text-primary me-2"></i>Gallery Images
                        <small class="text-muted fw-normal">(multiple)</small>
                    </h6>
                </div>
                <div class="card-body">

                    {{-- Existing gallery images (edit mode) --}}
                    @if($isEdit && !empty($news->images))
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase"
                                   style="letter-spacing:.5px;">Current Images</label>
                            <div class="row g-2" id="existingImages">
                                @foreach($news->images as $idx => $img)
                                    <div class="col-auto" id="existing-{{ $idx }}">
                                        <div class="position-relative">
                                            <img src="{{ asset('storage/'.$img) }}"
                                                 class="rounded border"
                                                 style="width:80px;height:80px;object-fit:cover;"
                                                 alt="">
                                            <button type="button"
                                                    class="btn btn-sm btn-danger rounded-circle p-0
                                                           position-absolute top-0 end-0
                                                           d-flex align-items-center justify-content-center"
                                                    style="width:20px;height:20px;transform:translate(40%,-40%);"
                                                    onclick="removeExistingImage({{ $idx }}, {{ $news->id }})">
                                                <i class="bi bi-x" style="font-size:11px;"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <hr class="mt-3">
                        </div>
                    @endif

                    {{-- New images drop zone --}}
                    <div id="galleryDropZone"
                         class="border border-2 border-dashed rounded-3 text-center p-4"
                         style="cursor:pointer; background:#f8f9fa; transition:.2s;"
                         ondragover="event.preventDefault(); this.style.borderColor='#0d6efd'; this.style.background='#eef3ff';"
                         ondragleave="this.style.borderColor=''; this.style.background='#f8f9fa';"
                         ondrop="handleGalleryDrop(event)">
                        <input type="file" name="images[]" id="galleryInput"
                               accept="image/*" multiple class="d-none"
                               onchange="previewGallery(this)">
                        <i class="bi bi-cloud-upload fs-2 text-muted mb-2 d-block"></i>
                        <p class="mb-1 small">
                            <a href="#" class="fw-semibold text-decoration-none"
                               onclick="event.preventDefault(); document.getElementById('galleryInput').click()">
                                Click to select images
                            </a>
                            or drag & drop multiple
                        </p>
                        <small class="text-muted">JPG, PNG, WEBP — max 4 MB each</small>
                    </div>

                    <div class="row g-2 mt-2" id="galleryPreview"></div>

                    @error('images')   <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    @error('images.*') <div class="text-danger small mt-1">{{ $message }}</div> @enderror

                </div>
            </div>

            {{-- ── SEO ────────────────────────────────────────────── --}}
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-search text-primary me-2"></i>SEO Settings
                    </h6>
                </div>
                <div class="card-body">

                    {{-- Slug --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Slug (URL)</label>
                        <div class="input-group">
                            <span class="input-group-text text-muted">/news/</span>
                            <input type="text" name="slug" id="slugInput"
                                   class="form-control @error('slug') is-invalid @enderror"
                                   placeholder="auto-generated-from-title"
                                   value="{{ old('slug', $news->slug ?? '') }}">
                            <button type="button" class="btn btn-outline-secondary"
                                    onclick="regenerateSlug()" title="Regenerate from title">
                                <i class="bi bi-arrow-clockwise"></i>
                            </button>
                            @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-text">Leave blank to auto-generate from title.</div>
                    </div>

                    {{-- Meta Title --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Meta Title</label>
                        <input type="text" name="meta_title"
                               class="form-control @error('meta_title') is-invalid @enderror"
                               placeholder="SEO page title (max 160 chars)"
                               maxlength="160"
                               value="{{ old('meta_title', $news->meta_title ?? '') }}"
                               oninput="document.getElementById('mtCount').textContent=this.value.length+'/160'">
                        <div class="d-flex justify-content-between mt-1">
                            @error('meta_title')
                                <div class="text-danger small">{{ $message }}</div>
                            @else
                                <div class="form-text">Shown in browser tab and search engine results.</div>
                            @enderror
                            <small class="text-muted" id="mtCount">
                                {{ strlen(old('meta_title', $news->meta_title ?? '')) }}/160
                            </small>
                        </div>
                    </div>

                    {{-- Meta Description --}}
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Meta Description</label>
                        <textarea name="meta_description" rows="3"
                                  class="form-control @error('meta_description') is-invalid @enderror"
                                  placeholder="SEO description shown in Google results (max 320 chars)"
                                  maxlength="320"
                                  oninput="document.getElementById('mdCount').textContent=this.value.length+'/320'">{{ old('meta_description', $news->meta_description ?? '') }}</textarea>
                        <div class="d-flex justify-content-between mt-1">
                            @error('meta_description')
                                <div class="text-danger small">{{ $message }}</div>
                            @else
                                <div></div>
                            @enderror
                            <small class="text-muted" id="mdCount">
                                {{ strlen(old('meta_description', $news->meta_description ?? '')) }}/320
                            </small>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        {{-- ══════════════════════════════════════════════════════
             RIGHT COLUMN  (col-lg-4)
        ══════════════════════════════════════════════════════ --}}
        <div class="col-lg-4">

            {{-- ── Publish Settings ───────────────────────────────── --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-send text-primary me-2"></i>Publish
                    </h6>
                </div>
                <div class="card-body">

                    {{-- Status --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Status <span class="text-danger">*</span>
                        </label>
                        <select name="status"
                                class="form-select @error('status') is-invalid @enderror">
                            <option value="active"
                                {{ old('status', $news->status ?? 'active') === 'active' ? 'selected' : '' }}>
                                ✅ Active
                            </option>
                            <option value="inactive"
                                {{ old('status', $news->status ?? '') === 'inactive' ? 'selected' : '' }}>
                                ⏸ Inactive
                            </option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Date --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-calendar3 text-muted me-1"></i>Date
                        </label>
                        <input type="date" name="date"
                               class="form-control @error('date') is-invalid @enderror"
                               value="{{ old('date', isset($news->date) ? $news->date->format('Y-m-d') : '') }}">
                        @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Action buttons --}}
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-{{ $isEdit ? 'check-lg' : 'send' }} me-1"></i>
                            {{ $isEdit ? 'Update Article' : 'Publish Article' }}
                        </button>
                        <a href="{{ route('news.index') }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>

                </div>
            </div>

            {{-- ── Article Details ─────────────────────────────────── --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-info-circle text-primary me-2"></i>Article Details
                    </h6>
                </div>
                <div class="card-body">

                    {{-- Category --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category</label>
                        <input type="text" name="category"
                               list="categoryList"
                               autocomplete="off"
                               class="form-control @error('category') is-invalid @enderror"
                               placeholder="e.g. Events, Announcements…"
                               value="{{ old('category', $news->category ?? '') }}">
                        <datalist id="categoryList">
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}">
                            @endforeach
                        </datalist>
                        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text">Type or pick from existing categories.</div>
                    </div>

                    {{-- Location --}}
                    <div class="mb-0">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-geo-alt text-muted me-1"></i>Location
                        </label>
                        <input type="text" name="location"
                               class="form-control @error('location') is-invalid @enderror"
                               placeholder="City, Venue, or Region"
                               value="{{ old('location', $news->location ?? '') }}">
                        @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                </div>
            </div>

            {{-- ── SEO Preview ─────────────────────────────────────── --}}
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-google text-primary me-2"></i>Search Preview
                    </h6>
                </div>
                <div class="card-body">
                    <div class="p-3 bg-white border rounded" style="font-size:13px;">
                        <div class="text-muted small mb-1">yoursite.com › news › <span id="previewSlug">slug</span></div>
                        <div class="text-primary fw-semibold" style="font-size:16px;" id="previewTitle">
                            Article Title
                        </div>
                        <div class="text-muted mt-1" style="font-size:13px; line-height:1.5;" id="previewDesc">
                            Meta description will appear here…
                        </div>
                    </div>
                    <div class="form-text mt-2">
                        Live preview of how this article may appear in search results.
                    </div>
                </div>
            </div>

        </div>
    </div>

</form>

@section('js')
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script>
// ── Quill Editor ───────────────────────────────────────────────
const quill = new Quill('#quillEditor', {
    theme  : 'snow',
    placeholder: 'Write the full article content here…',
    modules: {
        toolbar: [
            [{ header: [1, 2, 3, false] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ list: 'ordered' }, { list: 'bullet' }],
            ['blockquote', 'code-block', 'link'],
            [{ align: [] }],
            ['clean'],
        ],
    },
});

document.getElementById('newsForm').addEventListener('submit', () => {
    document.getElementById('longDescInput').value = quill.root.innerHTML;
});

// ── Slug helpers ───────────────────────────────────────────────
function toSlug(str) {
    return str.toLowerCase()
              .replace(/[^a-z0-9\s-]/g, '')
              .trim()
              .replace(/\s+/g, '-')
              .replace(/-+/g, '-');
}

let slugLocked = {{ ($isEdit && !empty($news->slug ?? '')) ? 'true' : 'false' }};

function autoSlug(value) {
    if (!slugLocked) {
        const slug = toSlug(value);
        document.getElementById('slugInput').value = slug;
        updateSeoPreview();
    }
    // Update SEO preview title
    document.getElementById('previewTitle').textContent =
        document.getElementById('titleInput').value || 'Article Title';
}

function regenerateSlug() {
    slugLocked = false;
    const title = document.getElementById('titleInput').value;
    document.getElementById('slugInput').value = toSlug(title);
    updateSeoPreview();
}

// Lock slug if user manually edits it
document.getElementById('slugInput').addEventListener('input', function () {
    slugLocked = true;
    updateSeoPreview();
});

// ── SEO live preview ───────────────────────────────────────────
function updateSeoPreview() {
    const slug  = document.getElementById('slugInput').value || 'article-slug';
    const title = document.querySelector('[name="meta_title"]').value
               || document.getElementById('titleInput').value
               || 'Article Title';
    const desc  = document.querySelector('[name="meta_description"]').value
               || 'Meta description will appear here…';

    document.getElementById('previewSlug').textContent  = slug;
    document.getElementById('previewTitle').textContent = title;
    document.getElementById('previewDesc').textContent  = desc;
}

document.querySelector('[name="meta_title"]').addEventListener('input', updateSeoPreview);
document.querySelector('[name="meta_description"]').addEventListener('input', updateSeoPreview);
document.getElementById('slugInput').addEventListener('input', updateSeoPreview);

// Init preview
updateSeoPreview();

// ── Cover image preview ────────────────────────────────────────
function previewCover(input) {
    if (!input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('coverPreviewImg').src = e.target.result;
        document.getElementById('coverPreview').classList.remove('d-none');
        document.getElementById('coverDropZone').style.borderColor = '#198754';
        const cur = document.getElementById('currentCoverWrap');
        if (cur) cur.style.display = 'none';
    };
    reader.readAsDataURL(input.files[0]);
}

function clearCoverPreview() {
    document.getElementById('coverInput').value = '';
    document.getElementById('coverPreview').classList.add('d-none');
    document.getElementById('coverDropZone').style.borderColor = '';
    const cur = document.getElementById('currentCoverWrap');
    if (cur) cur.style.display = '';
}

function handleCoverDrop(e) {
    e.preventDefault();
    e.currentTarget.style.borderColor = '';
    e.currentTarget.style.background  = '#f8f9fa';
    const file = e.dataTransfer.files[0];
    if (!file || !file.type.startsWith('image/')) return;
    const dt = new DataTransfer(); dt.items.add(file);
    const inp = document.getElementById('coverInput');
    inp.files = dt.files;
    previewCover(inp);
}

// ── Gallery images ─────────────────────────────────────────────
let galleryFiles = [];

function previewGallery(input) {
    Array.from(input.files).forEach(addGalleryFile);
    rebuildGalleryInput();
}

function handleGalleryDrop(e) {
    e.preventDefault();
    e.currentTarget.style.borderColor = '';
    e.currentTarget.style.background  = '#f8f9fa';
    Array.from(e.dataTransfer.files)
         .filter(f => f.type.startsWith('image/'))
         .forEach(addGalleryFile);
    rebuildGalleryInput();
}

function addGalleryFile(file) {
    const idx    = galleryFiles.length;
    galleryFiles.push(file);
    const reader = new FileReader();
    reader.onload = e => {
        const col = document.createElement('div');
        col.className = 'col-auto';
        col.id        = 'new-img-' + idx;
        col.innerHTML = `
            <div class="position-relative">
                <img src="${e.target.result}"
                     class="rounded border"
                     style="width:80px;height:80px;object-fit:cover;"
                     alt="">
                <button type="button"
                        class="btn btn-sm btn-danger rounded-circle p-0 position-absolute
                               top-0 end-0 d-flex align-items-center justify-content-center"
                        style="width:20px;height:20px;transform:translate(40%,-40%);"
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
    document.getElementById('new-img-' + idx)?.remove();
    rebuildGalleryInput();
}

function rebuildGalleryInput() {
    const dt = new DataTransfer();
    galleryFiles.filter(Boolean).forEach(f => dt.items.add(f));
    document.getElementById('galleryInput').files = dt.files;
}

// ── Remove existing gallery image (AJAX) ──────────────────────
async function removeExistingImage(idx, newsId) {
    if (!confirm('Remove this image?')) return;
    try {
        const res = await fetch(`/news/${newsId}/image`, {
            method : 'DELETE',
            headers: {
                'Content-Type' : 'application/json',
                'X-CSRF-TOKEN' : document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ index: idx }),
        });
        if (res.ok) {
            document.getElementById('existing-' + idx)?.remove();
        } else {
            alert('Could not remove image. Please try again.');
        }
    } catch { alert('Network error.'); }
}
</script>
@endsection
