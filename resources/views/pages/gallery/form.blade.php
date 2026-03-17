{{-- Shared form partial: create & edit --}}
@php
    $isEdit = isset($gallery) && $gallery->exists;
    $action = $isEdit ? route('gallery.update', $gallery) : route('gallery.store');
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" id="galleryForm">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="row g-4">

        {{-- ── LEFT: Upload ─────────────────────────────────────────── --}}
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-image text-primary me-2"></i>
                        Photo @if(!$isEdit)<span class="text-danger">*</span>@endif
                    </h6>
                </div>
                <div class="card-body">

                    {{-- Current image (edit mode) --}}
                    @if($isEdit && $gallery->image_path)
                        <div class="text-center mb-3" id="currentWrap">
                            <img src="{{ asset('storage/'.$gallery->image_path) }}"
                                 class="img-fluid rounded shadow-sm"
                                 style="max-height:200px; object-fit:contain;"
                                 alt="{{ $gallery->title }}">
                            <p class="text-muted small mt-1 mb-0">
                                Current image — upload a new one to replace it
                            </p>
                        </div>
                    @endif

                    {{-- Drop zone --}}
                    <div id="dropZone"
                         class="border border-2 border-dashed rounded-3 text-center p-4"
                         style="cursor:pointer; min-height:160px; background:#f8f9fa;
                                display:flex; flex-direction:column;
                                align-items:center; justify-content:center;
                                transition: border-color .2s, background .2s;"
                         ondragover="event.preventDefault();
                                     this.style.borderColor='#0d6efd';
                                     this.style.background='#eef3ff';"
                         ondragleave="this.style.borderColor='';
                                      this.style.background='#f8f9fa';"
                         ondrop="handleDrop(event)">

                        <input type="file" name="image_path" id="imageInput"
                               accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
                               class="d-none @error('image_path') is-invalid @enderror"
                               onchange="previewImage(this)">

                        <i class="bi bi-cloud-upload fs-2 text-muted mb-2"></i>
                        <p class="mb-1 small">
                            <a href="#" class="fw-semibold text-decoration-none"
                               onclick="event.preventDefault(); document.getElementById('imageInput').click()">
                                Click to upload
                            </a>
                            or drag & drop
                        </p>
                        <small class="text-muted">JPG, PNG, GIF, WEBP — max 4 MB</small>
                    </div>

                    {{-- New image preview --}}
                    <div id="newPreview" class="mt-3 text-center d-none">
                        <div class="position-relative d-inline-block">
                            <img id="previewImg" src="" alt="Preview"
                                 class="img-fluid rounded shadow-sm"
                                 style="max-height:200px; object-fit:contain;">
                            <button type="button"
                                    class="btn btn-danger btn-sm rounded-circle p-0
                                           position-absolute top-0 end-0
                                           d-flex align-items-center justify-content-center"
                                    style="width:24px;height:24px;transform:translate(40%,-40%);"
                                    onclick="clearPreview()">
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
        </div>

        {{-- ── RIGHT: Details ────────────────────────────────────────── --}}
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

                    {{-- Category (plain text + datalist suggestions) --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category</label>
                        <input type="text" name="category"
                               class="form-control @error('category') is-invalid @enderror"
                               placeholder="e.g. Events, Campus, Sports…"
                               list="categoryList"
                               autocomplete="off"
                               value="{{ old('category', $gallery->category ?? '') }}">
                        {{-- Datalist: reuse existing categories as suggestions --}}
                        <datalist id="categoryList">
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}">
                            @endforeach
                        </datalist>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            Type freely or pick from existing categories.
                        </div>
                    </div>

                    {{-- Short Description --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Short Description</label>
                        <textarea name="short_description" rows="3"
                                  class="form-control @error('short_description') is-invalid @enderror"
                                  placeholder="Brief caption or note…"
                                  maxlength="500"
                                  oninput="document.getElementById('charCount').textContent=this.value.length+'/500'">{{ old('short_description', $gallery->short_description ?? '') }}</textarea>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            @error('short_description')
                                <div class="text-danger small">{{ $message }}</div>
                            @else
                                <div></div>
                            @enderror
                            <small class="text-muted" id="charCount">
                                {{ strlen(old('short_description', $gallery->short_description ?? '')) }}/500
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
                <a href="{{ route('gallery.index') }}" class="btn btn-outline-secondary px-4">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary px-5">
                    <i class="bi bi-{{ $isEdit ? 'check-lg' : 'cloud-upload' }} me-1"></i>
                    {{ $isEdit ? 'Update Photo' : 'Upload Photo' }}
                </button>
            </div>

        </div>
    </div>

</form>

@push('scripts')
<script>
// ── Preview uploaded image ─────────────────────────────────────
function previewImage(input) {
    if (!input.files || !input.files[0]) return;
    const file   = input.files[0];
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('previewImg').src      = e.target.result;
        document.getElementById('previewMeta').textContent =
            file.name + ' (' + (file.size / 1024).toFixed(0) + ' KB)';
        document.getElementById('newPreview').classList.remove('d-none');
        document.getElementById('dropZone').style.borderColor = '#198754';

        // Hide current image panel in edit mode
        const cur = document.getElementById('currentWrap');
        if (cur) cur.style.display = 'none';
    };
    reader.readAsDataURL(file);
}

function clearPreview() {
    document.getElementById('imageInput').value = '';
    document.getElementById('newPreview').classList.add('d-none');
    document.getElementById('dropZone').style.borderColor = '';

    const cur = document.getElementById('currentWrap');
    if (cur) cur.style.display = '';
}

// ── Drag-and-drop onto drop zone ───────────────────────────────
function handleDrop(e) {
    e.preventDefault();
    e.currentTarget.style.borderColor = '';
    e.currentTarget.style.background  = '#f8f9fa';
    const file = e.dataTransfer.files[0];
    if (!file || !file.type.startsWith('image/')) return;
    const dt    = new DataTransfer();
    dt.items.add(file);
    const input = document.getElementById('imageInput');
    input.files = dt.files;
    previewImage(input);
}

// ── Ctrl/Cmd + Enter to submit ─────────────────────────────────
document.getElementById('galleryForm').addEventListener('keydown', e => {
    if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') e.target.closest('form').submit();
});
</script>
@endpush
