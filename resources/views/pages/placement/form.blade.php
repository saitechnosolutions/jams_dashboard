{{-- resources/views/placement/_form.blade.php --}}
{{-- Shared by create.blade.php and edit.blade.php --}}
@php
    $isEdit  = isset($placement) && $placement->exists;
    $current = $placement ?? null;
@endphp

<div class="row g-4">

    {{-- ── LEFT: Photo Upload ── --}}
    <div class="col-lg-4">
        <div class="card shadow-sm h-100" style="border-radius:12px; overflow:hidden;">
            <div class="card-header py-3"
                 style="background:linear-gradient(135deg,#0d6efd,#0b5ed7); color:#fff;">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-person-bounding-box me-2"></i>
                    Photo @if(!$isEdit)<span style="color:#ffc107;">*</span>@endif
                </h6>
            </div>
            <div class="card-body d-flex flex-column align-items-center gap-3 py-4">

                {{-- Hidden file input --}}
                <input type="file"
                       name="photo"
                       id="photoInput"
                       accept="image/jpeg,image/jpg,image/png,image/webp"
                       class="d-none @error('photo') is-invalid @enderror">

                {{-- Photo preview circle --}}
                <div id="photoWrap"
                     style="width:140px;height:140px;border-radius:50%;
                            overflow:hidden;border:3px dashed #ced4da;
                            background:#f8f9fa;cursor:pointer;
                            display:flex;align-items:center;justify-content:center;
                            transition:border-color .2s;"
                     title="Click to upload photo">

                    {{-- Show current photo in edit mode --}}
                    @if($isEdit && $current->photo)
                        <img id="photoPreview"
                             src="{{ asset('storage/' . $current->photo) }}"
                             alt="{{ $current->name }}"
                             style="width:100%;height:100%;object-fit:cover;">
                    @else
                        <img id="photoPreview"
                             src=""
                             alt="Preview"
                             style="width:100%;height:100%;object-fit:cover;display:none;">
                        <div id="photoPlaceholder"
                             style="display:flex;flex-direction:column;
                                    align-items:center;justify-content:center;
                                    color:#adb5bd;text-align:center;">
                            <i class="bi bi-person-fill" style="font-size:48px;"></i>
                            <small style="font-size:11px;margin-top:4px;">Click to upload</small>
                        </div>
                    @endif
                </div>

                {{-- File name / meta --}}
                <div id="photoMeta" class="text-muted text-center" style="font-size:12px;">
                    @if($isEdit && $current->photo)
                        <i class="bi bi-check-circle text-success me-1"></i>Photo uploaded
                        <br><span class="text-muted" style="font-size:11px;">Click circle to replace</span>
                    @else
                        JPG, PNG, WEBP &middot; max 2 MB
                    @endif
                </div>

                {{-- Browse button --}}
                <button type="button" id="photoBrowseBtn"
                        class="btn btn-outline-primary btn-sm px-4">
                    <i class="bi bi-upload me-1"></i>
                    {{ $isEdit ? 'Change Photo' : 'Browse Photo' }}
                </button>

                @error('photo')
                    <div class="text-danger small text-center">
                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                    </div>
                @enderror

            </div>
        </div>
    </div>

    {{-- ── RIGHT: Details ── --}}
    <div class="col-lg-8">
        <div class="card shadow-sm" style="border-radius:12px; overflow:hidden;">
            <div class="card-header py-3"
                 style="background:linear-gradient(135deg,#0d6efd,#0b5ed7); color:#fff;">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-info-circle me-2"></i>Details
                </h6>
            </div>
            <div class="card-body p-4">

                <div class="row g-3">

                    {{-- Category --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            Category <span class="text-danger">*</span>
                        </label>
                        <div class="d-flex gap-3 flex-wrap">
                            @foreach(\App\Models\Placement::categories() as $val => $label)
                                <div class="form-check category-radio-card flex-fill">
                                    <input class="form-check-input visually-hidden"
                                           type="radio"
                                           name="category"
                                           id="cat_{{ $val }}"
                                           value="{{ $val }}"
                                           {{ old('category', $current?->category ?? $defaultCategory ?? '') === $val ? 'checked' : '' }}>
                                    <label class="form-check-label d-block text-center
                                                  border rounded-3 py-3 px-2 fw-semibold"
                                           for="cat_{{ $val }}"
                                           style="cursor:pointer;transition:all .2s;font-size:13px;">
                                        @if($val === 'all_india_rank')
                                            <i class="bi bi-trophy-fill d-block mb-1" style="font-size:22px;color:#f59e0b;"></i>
                                        @else
                                            <i class="bi bi-award-fill d-block mb-1" style="font-size:22px;color:#0d6efd;"></i>
                                        @endif
                                        {{ $label }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('category')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Name --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            Name <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $current?->name) }}"
                               placeholder="Enter full name"
                               required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Batch Year --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Batch Year <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="batch_year"
                               class="form-control @error('batch_year') is-invalid @enderror"
                               value="{{ old('batch_year', $current?->batch_year) }}"
                               placeholder="e.g. 2023–24"
                               required>
                        @error('batch_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                     <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Rank <span class="text-danger">*</span>
                        </label>
                        <input type="number"
                               name="rank"
                               class="form-control @error('rank') is-invalid @enderror"
                               value="{{ old('rank', $current?->rank) }}"
                               placeholder="e.g. 5"
                               required>
                        @error('rank') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Course Name --}}
                    <div class="col-md-7">
                        <label class="form-label fw-semibold">
                            Course Name <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="course_name"
                               class="form-control @error('course_name') is-invalid @enderror"
                               value="{{ old('course_name', $current?->course_name) }}"
                               placeholder="e.g. Deck Cadet, GP Rating"
                               required>
                        @error('course_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Sort Order + Active --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Sort Order</label>
                        <input type="number"
                               name="sort_order"
                               min="0"
                               class="form-control @error('sort_order') is-invalid @enderror"
                               value="{{ old('sort_order', $current?->sort_order ?? 0) }}"
                               placeholder="0">
                        <div class="form-text">Lower number = appears first.</div>
                        @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-8 d-flex align-items-center" style="padding-top:28px;">
                        <div class="form-check form-switch">
                            <input type="hidden" name="is_active" value="0">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="is_active"
                                   id="isActive"
                                   value="1"
                                   {{ old('is_active', $current?->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="isActive">
                                Active (visible on website)
                            </label>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

{{-- ── Styles for category radio cards ── --}}
<style>
.category-radio-card input:checked + label {
    border-color: #0d6efd !important;
    background: #e7f1ff;
    color: #0d6efd;
}
.category-radio-card label:hover {
    border-color: #0d6efd !important;
    background: #f0f5ff;
}
</style>

{{-- ── JS: image preview using @push (NOT @section) ── --}}
@section('js')
<script>
(function () {
    const input         = document.getElementById('photoInput');
    const photoWrap     = document.getElementById('photoWrap');
    const photoPreview  = document.getElementById('photoPreview');
    const photoPlaceholder = document.getElementById('photoPlaceholder');
    const photoMeta     = document.getElementById('photoMeta');
    const browseBtn     = document.getElementById('photoBrowseBtn');

    // Click on the circle OR the browse button → open file picker
    photoWrap.addEventListener('click', () => input.click());
    browseBtn.addEventListener('click', () => input.click());

    // File selected → show preview
    input.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (e) {
            // Show preview image
            photoPreview.src          = e.target.result;
            photoPreview.style.display = 'block';

            // Hide placeholder if present
            if (photoPlaceholder) photoPlaceholder.style.display = 'none';

            // Update border to green = file selected
            photoWrap.style.borderColor  = '#198754';
            photoWrap.style.borderStyle  = 'solid';

            // Update meta text
            photoMeta.innerHTML =
                '<i class="bi bi-check-circle text-success me-1"></i>' +
                file.name + '<br>' +
                '<span class="text-muted" style="font-size:11px;">' +
                (file.size / 1024).toFixed(0) + ' KB</span>';
        };
        reader.readAsDataURL(file);
    });

    // Drag & drop onto the circle
    photoWrap.addEventListener('dragover', function (e) {
        e.preventDefault();
        photoWrap.style.borderColor = '#0d6efd';
        photoWrap.style.background  = '#eef3ff';
    });
    photoWrap.addEventListener('dragleave', function () {
        photoWrap.style.borderColor = '#ced4da';
        photoWrap.style.background  = '#f8f9fa';
    });
    photoWrap.addEventListener('drop', function (e) {
        e.preventDefault();
        photoWrap.style.borderColor = '#ced4da';
        photoWrap.style.background  = '#f8f9fa';

        const file = e.dataTransfer.files[0];
        if (!file || !file.type.startsWith('image/')) return;

        const dt    = new DataTransfer();
        dt.items.add(file);
        input.files = dt.files;
        input.dispatchEvent(new Event('change')); // trigger preview
    });
})();
</script>
@endsection
