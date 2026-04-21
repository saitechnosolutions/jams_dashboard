{{-- resources/views/pages/gallery/form.blade.php --}}
@php
    $isEdit = isset($gallery) && $gallery->exists;
    $action = $isEdit ? route('gallery.update', $gallery) : route('gallery.store');
    $PRESEA = 'Presea Campus';
    $currentCategory = old('category', $gallery->category ?? '');

    // Existing saved photos from DB (JSON column → array)
    $existingPhotos = $isEdit ? ($gallery->extra_photos ?? []) : [];
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" id="galleryForm">
    @csrf
    @if($isEdit) @method('PUT') @endif

    {{-- ════════════════════════════════════════════════════════════
         IMPORTANT: Both file inputs MUST live OUTSIDE any
         display:none container — browsers refuse to submit
         files from hidden inputs on some browsers.
         We keep them here at the top and visually hide with
         position:absolute / opacity:0 / pointer-events:none
         so they are always in the DOM and always submitted.
    ════════════════════════════════════════════════════════════ --}}

    {{-- Cover image input (single, always present) --}}
    <input type="file"
           name="image_path"
           id="imageInput"
           accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
           style="position:absolute;width:1px;height:1px;opacity:0;pointer-events:none;">

    {{-- Multiple photos input — always rendered in DOM, never inside display:none --}}
    <input type="file"
           name="photos[]"
           id="multiInput"
           accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
           multiple
           style="position:absolute;width:1px;height:1px;opacity:0;pointer-events:none;">

    <div class="row g-4">

        {{-- ── LEFT ── --}}
        <div class="col-lg-5">

            {{-- Card 1: Cover / single image --}}
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-image text-primary me-2"></i>
                        Category Image @if(!$isEdit)<span class="text-danger">*</span>@endif
                    </h6>
                </div>
                <div class="card-body">

                    {{-- Current image (edit mode) --}}
                    @if($isEdit && $gallery->image_path)
                        <div class="text-center mb-3" id="currentWrap">
                            <img src="{{ asset('storage/' . $gallery->image_path) }}"
                                 class="img-fluid rounded shadow-sm"
                                 style="max-height:200px; object-fit:contain;"
                                 alt="{{ $gallery->title }}">
                            <p class="text-muted small mt-1 mb-0">Current image — upload a new one to replace it</p>
                        </div>
                    @endif

                    {{-- Drop zone --}}
                    <div id="dropZone"
                         class="border border-2 border-dashed rounded-3 text-center p-4"
                         style="cursor:pointer; min-height:160px; background:#f8f9fa;
                                display:flex; flex-direction:column;
                                align-items:center; justify-content:center;
                                transition: border-color .2s, background .2s;">
                        <i class="bi bi-cloud-upload fs-2 text-muted mb-2"></i>
                        <p class="mb-1 small fw-semibold text-primary">Click to upload</p>
                        <small class="text-muted">or drag &amp; drop here</small>
                        <small class="text-muted d-block mt-1">JPG, PNG, GIF, WEBP — max 4 MB</small>
                    </div>

                    {{-- Single preview --}}
                    <div id="newPreview" class="mt-3 text-center" style="display:none;">
                        <div class="position-relative d-inline-block">
                            <img id="previewImg" src="" alt="Preview"
                                 class="img-fluid rounded shadow-sm"
                                 style="max-height:200px; object-fit:contain;">
                            <button type="button" id="clearBtn"
                                    class="btn btn-danger btn-sm rounded-circle p-0 position-absolute top-0 end-0
                                           d-flex align-items-center justify-content-center"
                                    style="width:24px;height:24px;transform:translate(40%,-40%);">
                                <i class="bi bi-x" style="font-size:13px;"></i>
                            </button>
                        </div>
                        <p class="text-muted small mt-1 mb-0" id="previewMeta"></p>
                    </div>

                    @error('image_path')
                        <div class="text-danger small mt-2">
                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror

                </div>
            </div>

            {{-- ══════════════════════════════════════════════════════════
                 Card 2: Multiple photos — hidden for Presea Campus
                 ─────────────────────────────────────────────────────────
                 FIX: Added "Existing Saved Photos" section that shows
                 all photos already stored in DB with individual
                 delete buttons (AJAX). New uploads are shown below.
            ══════════════════════════════════════════════════════════ --}}
            <div class="card shadow-sm mt-4"
                 id="multiUploadCard"
                 style="{{ $currentCategory === $PRESEA ? 'display:none;' : '' }}">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-images text-primary me-2"></i>
                        Additional Photos
                        <span class="badge bg-primary ms-1" style="font-size:.7rem;">Multiple</span>
                    </h6>

                    @if($isEdit && !empty($existingPhotos))
                        <span class="badge bg-success-subtle text-success border border-success-subtle"
                              style="font-size:.7rem;">
                            <i class="bi bi-check-circle me-1"></i>
                            <span id="existingCount">{{ count($existingPhotos) }}</span> saved
                        </span>
                    @endif
                </div>
                <div class="card-body">

                    {{-- ══ EXISTING SAVED PHOTOS (edit mode only) ══ --}}
                    @if($isEdit && !empty($existingPhotos))
                        <div id="existingPhotosSection">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <p class="text-muted small mb-0 fw-semibold">
                                    <i class="bi bi-folder2-open text-success me-1"></i>
                                    Saved Photos ({{ count($existingPhotos) }})
                                    {{--  <span class="text-muted fw-normal">— click ✕ to remove</span>  --}}
                                </p>
                            </div>

                            <div class="row g-2 mb-3" id="existingPhotosGrid">
                                @foreach($existingPhotos as $idx => $photo)
                                    <div class="col-4 col-md-3" id="existing-photo-{{ $idx }}">
                                        <div class="position-relative">
                                            <img src="{{ asset('storage/' . $photo) }}"
                                                 class="img-fluid rounded shadow-sm w-100"
                                                 style="height:90px; object-fit:cover;"
                                                 alt="Saved photo {{ $idx + 1 }}"
                                                 loading="lazy">
                                            {{-- Delete button: AJAX call to remove this photo --}}
                                            {{--  <button type="button"
                                                    class="btn btn-danger btn-sm rounded-circle p-0
                                                           position-absolute top-0 end-0
                                                           d-flex align-items-center justify-content-center
                                                           delete-existing-btn"
                                                    data-idx="{{ $idx }}"
                                                    data-gallery-id="{{ $gallery->id }}"
                                                    data-url="{{ route('gallery.photo.delete', $gallery) }}"
                                                    title="Remove this photo"
                                                    style="width:22px;height:22px;transform:translate(40%,-40%);font-size:11px;">
                                                <i class="bi bi-x"></i>
                                            </button>  --}}
                                            <p class="text-muted text-truncate mb-0"
                                               style="font-size:.65rem;">
                                               Photo {{ $idx + 1 }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <hr class="my-3">
                            <p class="text-muted small fw-semibold mb-2">
                                <i class="bi bi-cloud-upload text-primary me-1"></i>
                                Add More Photos
                            </p>
                        </div>
                    @endif

                    {{-- Multi drop zone (triggers #multiInput click via JS) --}}
                    <div id="multiDropZone"
                         class="border border-2 border-dashed rounded-3 text-center p-4"
                         style="cursor:pointer; min-height:160px; background:#f8f9fa;
                                display:flex; flex-direction:column;
                                align-items:center; justify-content:center;
                                transition: border-color .2s, background .2s;">
                        <i class="bi bi-cloud-upload fs-2 text-muted mb-2"></i>
                        <p class="mb-1 small fw-semibold text-primary">Click to select images</p>
                        <small class="text-muted">or drag &amp; drop multiple files here</small>
                        <small class="text-muted d-block mt-1">JPG, PNG, GIF, WEBP — max 4 MB each</small>
                    </div>

                    {{-- Preview grid (new uploads) --}}
                    <div id="multiPreviewGrid" class="row g-2 mt-2"></div>

                    {{-- Count badge --}}
                    <div id="multiCountBadge" class="mt-2 align-items-center" style="display:none;">
                        <span class="badge bg-success">
                            <i class="bi bi-check-circle me-1"></i>
                            <span id="multiCount">0</span> new file(s) selected
                        </span>
                        <button type="button" id="clearMultiBtn"
                                class="btn btn-outline-danger btn-sm ms-2 py-0 px-2">
                            <i class="bi bi-x me-1"></i>Clear all
                        </button>
                    </div>

                    @error('photos')
                        <div class="text-danger small mt-2">
                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                    @error('photos.*')
                        <div class="text-danger small mt-2">
                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror

                </div>
            </div>

        </div>{{-- end col-lg-5 --}}

        {{-- ── RIGHT: Details ── --}}
        <div class="col-lg-7">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-info-circle text-primary me-2"></i>Details
                    </h6>
                </div>
                <div class="card-body">

                    {{-- Title --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Title <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               placeholder="Enter photo title"
                               value="{{ old('title', $gallery->title ?? '') }}">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Category — fixed 4 options --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Category <span class="text-danger">*</span>
                        </label>
                        <select name="category" id="categorySelect"
                                class="form-select @error('category') is-invalid @enderror">
                            <option value="">— Select Category —</option>
                            @foreach ([
                                'Presea Campus'         => 'Presea Campus (Single Image)',
                                'Trainings'         => 'Trainings',
                                'JAMS Celebration'      => 'JAMS Celebration (Multiple Images)',
                                'Dignitaries Visit'     => 'Dignitaries Visit (Multiple Images)',
                                'Events & Achievements' => 'Events & Achievements (Multiple Images)',
                            ] as $val => $label)
                                <option value="{{ $val }}"
                                    {{ $currentCategory === $val ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            <i class="bi bi-info-circle me-1"></i>
                            <em>Presea Campus</em> = one cover image only.
                            Other categories support multiple photos.
                        </div>
                    </div>

                    {{-- Short Description --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Short Description</label>
                        <textarea name="short_description"
                                  id="descTextarea"
                                  rows="3"
                                  class="form-control @error('short_description') is-invalid @enderror"
                                  placeholder="Brief caption or note…"
                                  maxlength="500">{{ old('short_description', $gallery->short_description ?? '') }}</textarea>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            @error('short_description')
                                <div class="text-danger small">{{ $message }}</div>
                            @else
                                <div></div>
                            @enderror
                            <small class="text-muted">
                                <span id="charCount">{{ strlen(old('short_description', $gallery->short_description ?? '')) }}</span>/500
                            </small>
                        </div>
                    </div>

                    {{-- Sort Order + Active --}}
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Sort Order</label>
                            <input type="number" name="sort_order" min="0"
                                   class="form-control @error('sort_order') is-invalid @enderror"
                                   placeholder="0"
                                   value="{{ old('sort_order', $gallery->sort_order ?? 0) }}">
                            <div class="form-text">Lower = appears first.</div>
                            @error('sort_order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-7 d-flex align-items-center pt-3">
                            <div class="form-check form-switch mb-0">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input" type="checkbox"
                                       name="is_active" value="1" id="isActive"
                                       {{ old('is_active', $gallery->is_active ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="isActive">
                                    Visible in Gallery
                                </label>
                                <div class="form-text">Uncheck to hide from public.</div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Actions --}}
            <div class="d-flex gap-2 justify-content-end">
                <a href="{{ route('gallery.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                <button type="submit" class="btn btn-primary px-5">
                    <i class="bi bi-{{ $isEdit ? 'check-lg' : 'cloud-upload' }} me-1"></i>
                    {{ $isEdit ? 'Update Photo' : 'Upload Photo' }}
                </button>
            </div>

        </div>
    </div>

</form>

@section('js')
<script>
(function () {

    /* ══════════════════════════════════════════
       CARD 1 — Single cover image
    ══════════════════════════════════════════ */
    const input       = document.getElementById('imageInput');
    const dropZone    = document.getElementById('dropZone');
    const previewDiv  = document.getElementById('newPreview');
    const previewImg  = document.getElementById('previewImg');
    const previewMeta = document.getElementById('previewMeta');
    const clearBtn    = document.getElementById('clearBtn');
    const currentWrap = document.getElementById('currentWrap');

    dropZone.addEventListener('click', () => input.click());

    input.addEventListener('change', function () {
        if (this.files[0]) showSinglePreview(this.files[0]);
    });

    dropZone.addEventListener('dragover', e => {
        e.preventDefault();
        dropZone.style.borderColor = '#0d6efd';
        dropZone.style.background  = '#eef3ff';
    });
    dropZone.addEventListener('dragleave', () => {
        dropZone.style.borderColor = '';
        dropZone.style.background  = '#f8f9fa';
    });
    dropZone.addEventListener('drop', e => {
        e.preventDefault();
        dropZone.style.borderColor = '';
        dropZone.style.background  = '#f8f9fa';
        const file = e.dataTransfer.files[0];
        if (!file || !file.type.startsWith('image/')) return;
        const dt = new DataTransfer();
        dt.items.add(file);
        input.files = dt.files;
        showSinglePreview(file);
    });

    if (clearBtn) {
        clearBtn.addEventListener('click', e => {
            e.stopPropagation();
            input.value            = '';
            previewDiv.style.display   = 'none';
            dropZone.style.borderColor = '';
            if (currentWrap) currentWrap.style.display = '';
        });
    }

    function showSinglePreview(file) {
        const reader = new FileReader();
        reader.onload = e => {
            previewImg.src           = e.target.result;
            previewMeta.textContent  = file.name + ' (' + (file.size / 1024).toFixed(0) + ' KB)';
            previewDiv.style.display = 'block';
            dropZone.style.borderColor = '#198754';
            if (currentWrap) currentWrap.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }

    /* ══════════════════════════════════════════
       EXISTING SAVED PHOTOS — AJAX DELETE
       Removes a single saved photo from the DB
       without refreshing the page.
    ══════════════════════════════════════════ */
    document.querySelectorAll('.delete-existing-btn').forEach(function (btn) {
        btn.addEventListener('click', async function () {
            if (!confirm('Remove this photo? This cannot be undone.')) return;

            const idx       = this.dataset.idx;
            const galleryId = this.dataset.galleryId;
            const url       = this.dataset.url;
            const card      = document.getElementById('existing-photo-' + idx);
            const countEl   = document.getElementById('existingCount');

            // Disable button while deleting
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" style="width:10px;height:10px;"></span>';

            try {
                const res = await fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type'  : 'application/json',
                        'X-CSRF-TOKEN'  : document.querySelector('meta[name="csrf-token"]').content,
                        'Accept'        : 'application/json',
                    },
                    body: JSON.stringify({ index: parseInt(idx) }),
                });

                if (res.ok) {
                    // Fade out and remove the card
                    card.style.transition = 'opacity .3s, transform .3s';
                    card.style.opacity    = '0';
                    card.style.transform  = 'scale(.85)';
                    setTimeout(() => {
                        card.remove();
                        // Update saved count badge
                        if (countEl) {
                            const current = parseInt(countEl.textContent);
                            const updated = Math.max(0, current - 1);
                            countEl.textContent = updated;

                            // Hide the entire existing photos section if none left
                            if (updated === 0) {
                                const section = document.getElementById('existingPhotosSection');
                                if (section) {
                                    section.innerHTML = '<p class="text-muted small mb-3"><i class="bi bi-info-circle me-1"></i>All saved photos removed. Upload new photos below.</p>';
                                }
                            }
                        }
                    }, 300);
                } else {
                    const data = await res.json().catch(() => ({}));
                    alert(data.message || 'Failed to remove photo. Please try again.');
                    btn.disabled  = false;
                    btn.innerHTML = '<i class="bi bi-x"></i>';
                }
            } catch (err) {
                alert('Network error. Please check your connection and try again.');
                btn.disabled  = false;
                btn.innerHTML = '<i class="bi bi-x"></i>';
            }
        });
    });

    /* ══════════════════════════════════════════
       CARD 2 — Multiple images (new uploads)
       KEY FIX: multiInput is always in the DOM
       (position:absolute, opacity:0) so browsers
       WILL include its files on form submit.
       We use a DataTransfer ONLY for preview
       rendering — we reset the real input via
       a fresh DataTransfer on every change so
       the input always reflects the full list.
    ══════════════════════════════════════════ */
    const multiInput      = document.getElementById('multiInput');
    const multiDropZone   = document.getElementById('multiDropZone');
    const multiGrid       = document.getElementById('multiPreviewGrid');
    const multiCountBadge = document.getElementById('multiCountBadge');
    const multiCount      = document.getElementById('multiCount');
    const clearMultiBtn   = document.getElementById('clearMultiBtn');

    // Master list of accumulated File objects
    let filePool = [];

    multiDropZone.addEventListener('click', () => multiInput.click());

    // On every native file pick, MERGE into filePool
    multiInput.addEventListener('change', function () {
        Array.from(this.files).forEach(f => {
            // Deduplicate by name + size
            const exists = filePool.some(x => x.name === f.name && x.size === f.size);
            if (!exists) filePool.push(f);
        });
        // IMPORTANT: push the full pool back into the real input
        pushPoolToInput();
        renderPreviews();
    });

    multiDropZone.addEventListener('dragover', e => {
        e.preventDefault();
        multiDropZone.style.borderColor = '#0d6efd';
        multiDropZone.style.background  = '#eef3ff';
    });
    multiDropZone.addEventListener('dragleave', () => {
        multiDropZone.style.borderColor = '';
        multiDropZone.style.background  = '#f8f9fa';
    });
    multiDropZone.addEventListener('drop', e => {
        e.preventDefault();
        multiDropZone.style.borderColor = '';
        multiDropZone.style.background  = '#f8f9fa';
        Array.from(e.dataTransfer.files).forEach(f => {
            if (!f.type.startsWith('image/')) return;
            const exists = filePool.some(x => x.name === f.name && x.size === f.size);
            if (!exists) filePool.push(f);
        });
        pushPoolToInput();
        renderPreviews();
    });

    if (clearMultiBtn) {
        clearMultiBtn.addEventListener('click', () => {
            filePool = [];
            pushPoolToInput();
            renderPreviews();
        });
    }

    // Writes current filePool into the actual <input type="file">
    function pushPoolToInput() {
        const dt = new DataTransfer();
        filePool.forEach(f => dt.items.add(f));
        multiInput.files = dt.files;
    }

    function removeFile(index) {
        filePool.splice(index, 1);
        pushPoolToInput();
        renderPreviews();
    }

    function renderPreviews() {
        multiGrid.innerHTML = '';

        if (filePool.length === 0) {
            multiCountBadge.style.display   = 'none';
            multiDropZone.style.borderColor = '';
            return;
        }

        multiCount.textContent           = filePool.length;
        multiCountBadge.style.display    = 'flex';
        multiDropZone.style.borderColor  = '#198754';

        filePool.forEach((file, i) => {
            const reader = new FileReader();
            reader.onload = e => {
                const col = document.createElement('div');
                col.className = 'col-4 col-md-3';
                col.innerHTML = `
                    <div class="position-relative">
                        <img src="${e.target.result}"
                             class="img-fluid rounded shadow-sm w-100"
                             style="height:90px; object-fit:cover;"
                             alt="${file.name}">
                        <button type="button"
                                class="btn btn-danger btn-sm rounded-circle p-0
                                       position-absolute top-0 end-0 remove-btn
                                       d-flex align-items-center justify-content-center"
                                data-idx="${i}"
                                style="width:22px;height:22px;transform:translate(40%,-40%);font-size:11px;">
                            <i class="bi bi-x"></i>
                        </button>
                        <p class="text-muted text-truncate mb-0" style="font-size:.68rem;">${file.name}</p>
                    </div>`;
                col.querySelector('.remove-btn').addEventListener('click', function () {
                    removeFile(parseInt(this.dataset.idx));
                });
                multiGrid.appendChild(col);
            };
            reader.readAsDataURL(file);
        });
    }

    /* ══════════════════════════════════════════
       Category toggle — show/hide Card 2
    ══════════════════════════════════════════ */
    const categorySelect  = document.getElementById('categorySelect');
    const multiUploadCard = document.getElementById('multiUploadCard');

    function toggleMultiCard() {
        const isPresea = categorySelect.value === 'Presea Campus';
        multiUploadCard.style.display = isPresea ? 'none' : '';

        // Clear multi files when switching to Presea
        if (isPresea && filePool.length > 0) {
            filePool = [];
            pushPoolToInput();
            renderPreviews();
        }
    }

    categorySelect.addEventListener('change', toggleMultiCard);
    toggleMultiCard(); // run on load

    /* ══════════════════════════════════════════
       Char counter + keyboard submit
    ══════════════════════════════════════════ */
    const descArea  = document.getElementById('descTextarea');
    const charCount = document.getElementById('charCount');

    if (descArea && charCount) {
        descArea.addEventListener('input', function () {
            charCount.textContent = this.value.length;
        });
    }

    const form = document.getElementById('galleryForm');
    if (form) {
        form.addEventListener('keydown', e => {
            if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') form.submit();
        });
    }

})();
</script>
@endsection
