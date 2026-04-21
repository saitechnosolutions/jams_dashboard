{{-- resources/views/announcements/_form.blade.php --}}
{{-- Shared form partial — used by create.blade.php and edit.blade.php --}}

@php $ann = $announcement ?? null; @endphp

<div class="an-form-card">

    {{-- Announcement Text --}}
    <div class="an-form-group">
        <label class="an-label" for="announcement_text">
            Announcement Text <span class="an-required">*</span>
        </label>
        <textarea name="announcement_text"
                  id="announcement_text"
                  rows="4"
                  placeholder="Enter the announcement message…"
                  class="an-textarea @error('announcement_text') is-invalid @enderror">{{ old('announcement_text', $ann?->announcement_text) }}</textarea>
        @error('announcement_text')
            <p class="an-error">{{ $message }}</p>
        @enderror
    </div>

    {{-- Date & Time --}}
    <div class="an-form-row">

        <div class="an-form-group">
            <label class="an-label" for="date">
                Date <span class="an-required">*</span>
            </label>
            <input type="date"
                   name="date"
                   id="date"
                   value="{{ old('date', $ann?->date?->format('Y-m-d')) }}"
                   class="an-input @error('date') is-invalid @enderror">
            @error('date')
                <p class="an-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="an-form-group">
            <label class="an-label" for="time">
                Time <span class="an-required">*</span>
            </label>
            <input type="time"
                   name="time"
                   id="time"
                   value="{{ old('time', $ann ? \Carbon\Carbon::createFromFormat('H:i:s', $ann->time)->format('H:i') : '') }}"
                   class="an-input @error('time') is-invalid @enderror">
            @error('time')
                <p class="an-error">{{ $message }}</p>
            @enderror
        </div>

    </div>

    {{-- Status --}}
    <div class="an-form-group">
        <label class="an-label" for="status">
            Status <span class="an-required">*</span>
        </label>
        <div class="an-select-wrap">
            <select name="status" id="status"
                    class="an-select @error('status') is-invalid @enderror">
                <option value="Active"   {{ old('status', $ann?->status) === 'Active'   ? 'selected' : '' }}>Active</option>
                <option value="Inactive" {{ old('status', $ann?->status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            <span class="an-select-arrow">▾</span>
        </div>
        @error('status')
            <p class="an-error">{{ $message }}</p>
        @enderror
    </div>

</div>
