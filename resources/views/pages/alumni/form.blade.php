{{-- resources/views/alumni/_form.blade.php --}}
{{-- Shared form partial — used by create.blade.php and edit.blade.php --}}

@php $al = $alumni ?? null; @endphp

<div class="al-form-card">

    {{-- Name & Course --}}
    <div class="al-form-row">

        <div class="al-form-group">
            <label class="al-label" for="name">
                Full Name <span class="al-required">*</span>
            </label>
            <input type="text"
                   name="name"
                   id="name"
                   value="{{ old('name', $al?->name) }}"
                   placeholder="e.g. Priya Sharma"
                   class="al-input @error('name') is-invalid @enderror">
            @error('name') <p class="al-error">{{ $message }}</p> @enderror
        </div>

        <div class="al-form-group">
            <label class="al-label" for="course">
                Course <span class="al-required">*</span>
            </label>
            <input type="text"
                   name="course"
                   id="course"
                   value="{{ old('course', $al?->course) }}"
                   placeholder="e.g. B.Tech Computer Science"
                   class="al-input @error('course') is-invalid @enderror">
            @error('course') <p class="al-error">{{ $message }}</p> @enderror
        </div>

    </div>

    {{-- Testimonial / Text --}}
    <div class="al-form-group">
        <label class="al-label" for="text">Testimonial / Description</label>
        <textarea name="text"
                  id="text"
                  rows="4"
                  placeholder="Write the alumni testimonial or a short description…"
                  class="al-textarea @error('text') is-invalid @enderror">{{ old('text', $al?->text) }}</textarea>
        @error('text') <p class="al-error">{{ $message }}</p> @enderror
    </div>

    {{-- Image Upload --}}
    <div class="al-form-group">
        <label class="al-label">Photo</label>

        {{-- Preview --}}
        <div class="al-preview-wrap" id="previewWrap"
             style="{{ ($al && $al->image) ? '' : 'display:none;' }}">
            @if ($al && $al->image)
                <img id="imagePreview"
                     src="{{ $al->image_url }}"
                     alt="{{ $al->name }}"
                     class="al-preview-img">
            @else
                <img id="imagePreview" src="" alt="Preview" class="al-preview-img">
            @endif
            <div>
                <p style="font-size:.85rem;font-weight:600;margin:0 0 .2rem;color:var(--al-text);">
                    Image selected
                </p>
                <p class="al-hint">Click the upload area below to replace.</p>
            </div>
        </div>

        {{-- Drop zone --}}
        <label class="al-upload-area" for="image" id="uploadArea">
            <svg class="al-upload-icon" xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
            </svg>
            <p class="al-upload-text">
                <strong>Click to upload</strong> a photo
            </p>
            <p class="al-hint">JPG, PNG or WebP · Max 2 MB</p>
        </label>
        <input type="file"
               name="image"
               id="image"
               accept="image/*"
               class="al-file-input @error('image') is-invalid @enderror"
               onchange="alumniPreview(event)">
        @error('image') <p class="al-error">{{ $message }}</p> @enderror
    </div>

    {{-- Sort Order & Status --}}
    <div class="al-form-row">

        <div class="al-form-group">
            <label class="al-label" for="sort_order">Sort Order</label>
            <input type="number"
                   name="sort_order"
                   id="sort_order"
                   value="{{ old('sort_order', $al?->sort_order ?? 0) }}"
                   min="0"
                   placeholder="0"
                   class="al-input @error('sort_order') is-invalid @enderror">
            <p class="al-hint">Lower number appears first. Default is 0.</p>
            @error('sort_order') <p class="al-error">{{ $message }}</p> @enderror
        </div>

        <div class="al-form-group">
            <label class="al-label">Status</label>
            <div class="al-toggle-row">
                <div class="al-toggle-info">
                    <span class="al-toggle-title">Active</span>
                    <span class="al-toggle-desc">Show this alumni publicly</span>
                </div>
                <label class="al-switch">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox"
                           name="is_active"
                           value="1"
                           {{ old('is_active', $al?->is_active ?? true) ? 'checked' : '' }}>
                    <span class="al-switch-slider"></span>
                </label>
            </div>
        </div>

    </div>

</div>

<script>
function alumniPreview(event) {
    const file = event.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function (e) {
        const img   = document.getElementById('imagePreview');
        const wrap  = document.getElementById('previewWrap');

        img.src = e.target.result;
        wrap.style.display = 'flex';
    };
    reader.readAsDataURL(file);
}
</script>
