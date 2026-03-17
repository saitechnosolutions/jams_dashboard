{{-- Step 1: Program Details --}}
@php $a = $app ?? null; @endphp

<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-mortarboard text-primary me-2"></i>Program Details</h6>
    </div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label fw-semibold">Course <span class="text-danger">*</span></label>
                <select name="course_id" class="form-select @error('course_id') is-invalid @enderror">
                    <option value="">— Select Course —</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}"
                            {{ old('course_id') }} @if($courseId == $course->id) selected @endif>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>
                @error('course_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Batch <span class="text-danger">*</span></label>
                 <input type="text" name="batch_id" step="0.01" min="0"
                           class="form-control"
                           placeholder="Batch"
                           value="{{ old('batch_id') }}">
                @error('batch_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Admission Fees (₹) <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input type="number" name="admission_fees" step="0.01" min="0"
                           class="form-control @error('admission_fees') is-invalid @enderror"
                           placeholder="0.00"
                           value="{{ old('admission_fees') }}">
                    @error('admission_fees') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Duration <span class="text-danger">*</span></label>
                <input type="text" name="duration"
                       class="form-control @error('duration') is-invalid @enderror"
                       placeholder="e.g. 6 Months / 1 Year"
                       value="{{ old('duration') ?? $course->duration }}" readonly>
                @error('duration') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

        </div>
    </div>
</div>
