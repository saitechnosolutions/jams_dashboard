{{-- resources/views/testimonials/_form.blade.php --}}
{{-- Shared by create.blade.php and edit.blade.php --}}
@php $t = $testimonial ?? null; @endphp

<div class="row g-4">

    {{-- Name --}}
    <div class="col-md-6">
        <label class="form-label fw-semibold">
            Name <span class="text-danger">*</span>
        </label>
        <input type="text"
               name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $t?->name) }}"
               placeholder="e.g. Arjun Kumar"
               required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Batch --}}
    <div class="col-md-3">
        <label class="form-label fw-semibold">
            Batch <span class="text-danger">*</span>
        </label>
        <input type="text"
               name="batch"
               class="form-control @error('batch') is-invalid @enderror"
               value="{{ old('batch', $t?->batch) }}"
               placeholder="e.g. 2023–24"
               required>
        @error('batch') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Department --}}
    <div class="col-md-3">
        <label class="form-label fw-semibold">
            Department <span class="text-danger">*</span>
        </label>
        <input type="text"
               name="department"
               class="form-control @error('department') is-invalid @enderror"
               value="{{ old('department', $t?->department) }}"
               placeholder="e.g. Deck Cadet"
               required>
        @error('department') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Testimonial Content --}}
    <div class="col-12">
        <label class="form-label fw-semibold">
            Testimonial Content <span class="text-danger">*</span>
        </label>
        <textarea name="content"
                  id="testimonialContent"
                  rows="5"
                  class="form-control @error('content') is-invalid @enderror"
                  placeholder="Write the testimonial here…"
                  maxlength="1000"
                  required>{{ old('content', $t?->content) }}</textarea>
        <div class="d-flex justify-content-between mt-1">
            @error('content')
                <div class="text-danger small">{{ $message }}</div>
            @else
                <div class="text-muted small">Min 10 characters</div>
            @enderror
            <div class="text-muted small">
                <span id="charCount">{{ strlen(old('content', $t?->content ?? '')) }}</span> / 1000
            </div>
        </div>
    </div>

    {{-- Star Rating --}}
    <div class="col-md-6">
        <label class="form-label fw-semibold">
            Star Rating <span class="text-danger">*</span>
        </label>

        {{-- Hidden input carries the actual value --}}
        <input type="hidden" name="star_rating" id="starRatingInput"
               value="{{ old('star_rating', $t?->star_rating ?? 5) }}">

        <div class="d-flex align-items-center gap-1 mb-1" id="starWidget">
            @for ($i = 1; $i <= 5; $i++)
                <span class="star-btn"
                      data-value="{{ $i }}"
                      style="font-size: 32px; cursor: pointer; transition: transform .1s; user-select: none;"
                      title="{{ $i }} Star{{ $i > 1 ? 's' : '' }}">
                    ★
                </span>
            @endfor
        </div>
        <div class="text-muted small" id="starLabel">
            <span id="starText">{{ old('star_rating', $t?->star_rating ?? 5) }} Star{{ (old('star_rating', $t?->star_rating ?? 5)) > 1 ? 's' : '' }}</span> selected
        </div>

        @error('star_rating')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Photo Upload --}}
    <div class="col-md-6">
        <label class="form-label fw-semibold">
            Photo <span class="text-danger">{{ $t ? '' : '*' }}</span>
            @if ($t) <span class="text-muted fw-normal small">(leave empty to keep current)</span> @endif
        </label>

        {{-- Current photo preview (edit mode) --}}
        @if ($t?->photo)
            <div class="mb-2 d-flex align-items-center gap-3">
                <img src="{{ Storage::url($t->photo) }}"
                     alt="{{ $t->name }}"
                     id="photoPreview"
                     class="rounded-circle object-fit-cover border"
                     style="width: 64px; height: 64px;">
                <span class="text-muted small">Current photo — upload new to replace</span>
            </div>
        @else
            <div class="mb-2">
                <img src="" alt="" id="photoPreview"
                     class="rounded-circle object-fit-cover border d-none"
                     style="width: 64px; height: 64px;">
            </div>
        @endif

        <input type="file"
               name="photo"
               id="photoInput"
               class="form-control @error('photo') is-invalid @enderror"
               accept=".jpg,.jpeg,.png,.webp"
               onchange="previewPhoto(this)">
        <div class="text-muted small mt-1">JPG, PNG, WEBP · max 2 MB</div>
        @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Active Status --}}
    <div class="col-12">
        <div class="form-check form-switch">
            <input type="hidden" name="is_active" value="0">
            <input class="form-check-input" type="checkbox"
                   name="is_active" id="isActive" value="1"
                   {{ old('is_active', $t?->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="isActive">
                Show on website (Active)
            </label>
            <div class="text-muted small">Uncheck to hide this testimonial from the public website.</div>
        </div>
    </div>

</div>


@section('js')
<script>
// ── Star Rating Widget ──────────────────────────────────────
(function () {
    const stars      = document.querySelectorAll('.star-btn');
    const input      = document.getElementById('starRatingInput');
    const starText   = document.getElementById('starText');
    const colors     = { active: '#f59e0b', inactive: '#d1d5db' };

    function paintStars(value) {
        stars.forEach(s => {
            s.style.color = parseInt(s.dataset.value) <= value ? colors.active : colors.inactive;
        });
    }

    function setRating(value) {
        input.value = value;
        starText.textContent = value + ' Star' + (value > 1 ? 's' : '');
        paintStars(value);
    }

    // Hover
    stars.forEach(s => {
        s.addEventListener('mouseenter', () => paintStars(parseInt(s.dataset.value)));
        s.addEventListener('mouseleave', () => paintStars(parseInt(input.value)));
        s.addEventListener('click', () => setRating(parseInt(s.dataset.value)));
    });

    // Init on page load
    setRating(parseInt(input.value) || 5);
})();

// ── Photo Preview ───────────────────────────────────────────
function previewPhoto(input) {
    const preview = document.getElementById('photoPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.classList.remove('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// ── Character counter ───────────────────────────────────────
(function () {
    const ta    = document.getElementById('testimonialContent');
    const count = document.getElementById('charCount');
    if (!ta) return;
    ta.addEventListener('input', () => { count.textContent = ta.value.length; });
})();
</script>
@endsection
