{{-- resources/views/recruiters/_form.blade.php --}}
{{-- Shared by create.blade.php and edit.blade.php --}}
@php
    $isEdit  = isset($recruiter) && $recruiter->exists;
    $current = $recruiter ?? null;
@endphp

<div class="row g-4">

    {{-- ── LEFT: Logo Upload ── --}}
    <div class="col-lg-4">
        <div class="card shadow-sm" style="border-radius:12px; overflow:hidden;">
            <div class="card-header py-3"
                 style="background:linear-gradient(135deg,#0d6efd,#0b5ed7); color:#fff;">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-building me-2"></i>
                    Company Logo @if(!$isEdit)<span style="color:#ffc107;">*</span>@endif
                </h6>
            </div>
            <div class="card-body d-flex flex-column align-items-center gap-3 py-4">

                {{-- Hidden file input --}}
                <input type="file"
                       name="company_logo"
                       id="logoInput"
                       accept="image/jpeg,image/jpg,image/png,image/webp,image/svg+xml"
                       class="d-none @error('company_logo') is-invalid @enderror">

                {{-- Logo preview box --}}
                <div id="logoWrap"
                     style="width:160px; height:120px; border-radius:10px;
                            border:2px dashed #ced4da; background:#f8f9fa;
                            cursor:pointer; overflow:hidden;
                            display:flex; align-items:center; justify-content:center;
                            transition:border-color .2s, background .2s;"
                     title="Click to upload logo">

                    @if($isEdit && $current->company_logo)
                        <img id="logoPreview"
                             src="{{ asset('storage/' . $current->company_logo) }}"
                             alt="{{ $current->company_name }}"
                             style="max-width:100%; max-height:100%; object-fit:contain; padding:8px;">
                    @else
                        <img id="logoPreview"
                             src="" alt="Logo Preview"
                             style="max-width:100%; max-height:100%; object-fit:contain; padding:8px; display:none;">
                        <div id="logoPlaceholder"
                             style="display:flex; flex-direction:column;
                                    align-items:center; justify-content:center;
                                    color:#adb5bd; text-align:center;">
                            <i class="bi bi-building" style="font-size:40px;"></i>
                            <small style="font-size:11px; margin-top:6px;">Click to upload</small>
                        </div>
                    @endif
                </div>

                {{-- Meta info --}}
                <div id="logoMeta" class="text-center" style="font-size:12px; color:#6c757d;">
                    @if($isEdit && $current->company_logo)
                        <i class="bi bi-check-circle text-success me-1"></i>Logo uploaded<br>
                        <span style="font-size:11px;">Click box to replace</span>
                    @else
                        JPG, PNG, WEBP, SVG &middot; max 2 MB
                    @endif
                </div>

                {{-- Browse button --}}
                <button type="button" id="logoBrowseBtn"
                        class="btn btn-outline-primary btn-sm px-4">
                    <i class="bi bi-upload me-1"></i>
                    {{ $isEdit ? 'Change Logo' : 'Browse Logo' }}
                </button>

                @error('company_logo')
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
                    <i class="bi bi-info-circle me-2"></i>Company Details
                </h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">

                    {{-- Company Name --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            Company Name <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="company_name"
                               class="form-control @error('company_name') is-invalid @enderror"
                               value="{{ old('company_name', $current?->company_name) }}"
                               placeholder="e.g. Maersk, Shipping Corporation of India"
                               required>
                        @error('company_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                      <div class="col-12">
                        <label class="form-label fw-semibold">
                            Category <span class="text-danger">*</span>
                        </label>

                        <select class="form-control" name="category">
                            <option selected>-- Select --</option>
                            <option value="campus_interview" @if($current?->category == 'campus_interview') selected @else '' @endif>Campus Interview</option>
                            <option value="prestige_supporters" @if($current?->category == 'prestige_supporters') selected @else '' @endif>Prestige Supporters</option>
                        </select>
                    </div>

                    {{-- Description --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description"
                                  id="descTextarea"
                                  rows="4"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Brief description about the company…"
                                  maxlength="1000">{{ old('description', $current?->description) }}</textarea>
                        <div class="d-flex justify-content-between mt-1">
                            @error('description')
                                <div class="text-danger small">{{ $message }}</div>
                            @else
                                <div></div>
                            @enderror
                            <small class="text-muted">
                                <span id="descCount">{{ strlen(old('description', $current?->description ?? '')) }}</span>/1000
                            </small>
                        </div>
                    </div>

                    {{-- Testimonial Content --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            Testimonial Content
                            <span class="text-muted fw-normal small ms-1">(optional quote from the company)</span>
                        </label>
                        <textarea name="testimonial_content"
                                  id="testimonialTextarea"
                                  rows="4"
                                  class="form-control @error('testimonial_content') is-invalid @enderror"
                                  placeholder="e.g. Jeyanthinathar produces exceptionally trained seafarers…"
                                  maxlength="2000">{{ old('testimonial_content', $current?->testimonial_content) }}</textarea>
                        <div class="d-flex justify-content-between mt-1">
                            @error('testimonial_content')
                                <div class="text-danger small">{{ $message }}</div>
                            @else
                                <div class="text-muted small">
                                    <i class="bi bi-quote me-1"></i>This quote will appear on the website.
                                </div>
                            @enderror
                            <small class="text-muted">
                                <span id="testimonialCount">{{ strlen(old('testimonial_content', $current?->testimonial_content ?? '')) }}</span>/2000
                            </small>
                        </div>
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
                        <div class="form-text">Lower = appears first.</div>
                        @error('sort_order')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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

{{-- ── JS: logo preview via @push (NOT @section) ── --}}
@section('js')
<script>
(function () {
    const input          = document.getElementById('logoInput');
    const logoWrap       = document.getElementById('logoWrap');
    const logoPreview    = document.getElementById('logoPreview');
    const logoPlaceholder= document.getElementById('logoPlaceholder');
    const logoMeta       = document.getElementById('logoMeta');
    const browseBtn      = document.getElementById('logoBrowseBtn');
    const descArea       = document.getElementById('descTextarea');
    const descCount      = document.getElementById('descCount');
    const testimonialArea = document.getElementById('testimonialTextarea');
    const testimonialCount= document.getElementById('testimonialCount');

    // ── Open file picker ──
    logoWrap.addEventListener('click',  () => input.click());
    browseBtn.addEventListener('click', () => input.click());

    // ── File selected → show preview ──
    input.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        showLogoPreview(file);
    });

    // ── Drag & drop onto logo box ──
    logoWrap.addEventListener('dragover', function (e) {
        e.preventDefault();
        logoWrap.style.borderColor = '#0d6efd';
        logoWrap.style.background  = '#eef3ff';
    });
    logoWrap.addEventListener('dragleave', function () {
        logoWrap.style.borderColor = '#ced4da';
        logoWrap.style.background  = '#f8f9fa';
    });
    logoWrap.addEventListener('drop', function (e) {
        e.preventDefault();
        logoWrap.style.borderColor = '#ced4da';
        logoWrap.style.background  = '#f8f9fa';
        const file = e.dataTransfer.files[0];
        if (!file || !file.type.startsWith('image/')) return;
        const dt = new DataTransfer();
        dt.items.add(file);
        input.files = dt.files;
        showLogoPreview(file);
    });

    // ── Preview function ──
    function showLogoPreview(file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            logoPreview.src           = e.target.result;
            logoPreview.style.display = 'block';
            if (logoPlaceholder) logoPlaceholder.style.display = 'none';

            logoWrap.style.borderColor = '#198754';
            logoWrap.style.borderStyle = 'solid';

            logoMeta.innerHTML =
                '<i class="bi bi-check-circle text-success me-1"></i>' +
                '<strong>' + file.name + '</strong><br>' +
                '<span style="font-size:11px;">' + (file.size / 1024).toFixed(0) + ' KB</span>';
        };
        reader.readAsDataURL(file);
    }

    // ── Character counters ──
    if (descArea && descCount) {
        descArea.addEventListener('input', () => {
            descCount.textContent = descArea.value.length;
        });
    }
    if (testimonialArea && testimonialCount) {
        testimonialArea.addEventListener('input', () => {
            testimonialCount.textContent = testimonialArea.value.length;
        });
    }
})();
</script>
@endsection
