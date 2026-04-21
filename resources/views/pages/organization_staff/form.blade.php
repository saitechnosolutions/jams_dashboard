{{-- resources/views/organization_staff/_form.blade.php --}}
{{-- Shared form partial used by create.blade.php and edit.blade.php --}}

@php
    $staff  = $staff  ?? null;
    $isEdit = isset($staff) && $staff->exists;
@endphp

<div class="os-card">

    {{-- Category --}}
    <div class="os-form-group">
        <label class="os-label" for="category">
            Category <span class="os-required">*</span>
        </label>
        <div class="os-select-wrap">
            <select name="category" id="category"
                    class="os-select @error('category') is-invalid @enderror">
                <option value="" disabled {{ old('category', $staff?->category) ? '' : 'selected' }}>
                    — Select Category —
                </option>
                @foreach ($categories as $value => $label)
                    <option value="{{ $value }}"
                        {{ old('category', $staff?->category) === $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            <span class="os-select-arrow">▾</span>
        </div>
        @error('category')
            <p class="os-error">{{ $message }}</p>
        @enderror
    </div>

    {{-- Role Name --}}
    <div class="os-form-group">
        <label class="os-label" for="role_name">
            Role Name <span class="os-required">*</span>
        </label>
        <input type="text" name="role_name" id="role_name"
               value="{{ old('role_name', $staff?->role_name) }}"
               placeholder="e.g. Dean of Admissions"
               class="os-input @error('role_name') is-invalid @enderror">
        @error('role_name')
            <p class="os-error">{{ $message }}</p>
        @enderror
    </div>

    {{-- Email --}}
    <div class="os-form-group">
        <label class="os-label" for="email">
            Email Address <span class="os-required">*</span>
        </label>
        <input type="email" name="email" id="email"
               value="{{ old('email', $staff?->email) }}"
               placeholder="staff@example.com"
               class="os-input @error('email') is-invalid @enderror">
        @error('email')
            <p class="os-error">{{ $message }}</p>
        @enderror
    </div>

    {{-- Experience --}}
    <div class="os-form-group">
        <label class="os-label" for="experience">Experience</label>
        <input type="text" name="experience" id="experience"
               value="{{ old('experience', $staff?->experience) }}"
               placeholder="e.g. 10 years"
               class="os-input @error('experience') is-invalid @enderror">
        @error('experience')
            <p class="os-error">{{ $message }}</p>
        @enderror
    </div>

    {{-- Description --}}
    <div class="os-form-group">
        <label class="os-label" for="description">Description</label>
        <textarea name="description" id="description" rows="4"
                  placeholder="Brief bio or description..."
                  class="os-textarea @error('description') is-invalid @enderror">{{ old('description', $staff?->description) }}</textarea>
        @error('description')
            <p class="os-error">{{ $message }}</p>
        @enderror
    </div>

    {{-- Image Upload --}}
    <div class="os-form-group">
        <label class="os-label" for="image">Profile Image</label>

        @if ($isEdit && $staff->image)
            <div class="os-current-image">
                <p class="os-hint">Current image:</p>
                <img id="imagePreview"
                     src="{{ $staff->image_url }}"
                     alt="{{ $staff->role_name }}"
                     class="os-preview-img">
            </div>
        @else
            <div class="os-preview-placeholder" id="previewPlaceholder">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="none" viewBox="0 0 24 24" stroke="currentColor" opacity=".35">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                </svg>
                <span>No image selected</span>
            </div>
            <img id="imagePreview" src="" alt="Preview" class="os-preview-img" style="display:none;">
        @endif

        <label class="os-file-label" for="image">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
            </svg>
            {{ $isEdit ? 'Replace Image' : 'Choose Image' }}
        </label>
        <input type="file" name="image" id="image" accept="image/*"
               class="os-file-input @error('image') is-invalid @enderror"
               onchange="previewImage(event)">
        <p class="os-hint">JPG, PNG or WebP · Max 2 MB</p>
        @error('image')
            <p class="os-error">{{ $message }}</p>
        @enderror
    </div>

</div>

{{-- Image preview script --}}
<script>
function previewImage(event) {
    const file = event.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function (e) {
        const img = document.getElementById('imagePreview');
        const placeholder = document.getElementById('previewPlaceholder');

        img.src = e.target.result;
        img.style.display = 'block';
        if (placeholder) placeholder.style.display = 'none';
    };
    reader.readAsDataURL(file);
}
</script>
