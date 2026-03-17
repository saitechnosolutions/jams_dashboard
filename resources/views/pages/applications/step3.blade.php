{{-- Step 3: Family & Guardian Details + Address --}}
@php $a = $app ?? null; @endphp

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-people text-primary me-2"></i>Family & Guardian Details</h6>
    </div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label fw-semibold">Father's First Name <span class="text-danger">*</span></label>
                <input type="text" name="father_first_name"
                       class="form-control @error('father_first_name') is-invalid @enderror"
                       placeholder="Father's name"
                       value="{{ old('father_first_name', $a?->father_first_name) }}">
                @error('father_first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Father's Mobile Number <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-phone"></i></span>
                    <input type="tel" name="father_mobile"
                           class="form-control @error('father_mobile') is-invalid @enderror"
                           placeholder="+91 XXXXX XXXXX"
                           value="{{ old('father_mobile', $a?->father_mobile) }}">
                    @error('father_mobile') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Mother's Name</label>
                <input type="text" name="mother_name"
                       class="form-control @error('mother_name') is-invalid @enderror"
                       placeholder="Mother's name"
                       value="{{ old('mother_name', $a?->mother_name) }}">
                @error('mother_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Mother's Mobile Number</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-phone"></i></span>
                    <input type="tel" name="mother_mobile"
                           class="form-control @error('mother_mobile') is-invalid @enderror"
                           placeholder="+91 XXXXX XXXXX"
                           value="{{ old('mother_mobile', $a?->mother_mobile) }}">
                    @error('mother_mobile') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Annual Income (₹)</label>
                <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input type="number" name="annual_income" min="0" step="1000"
                           class="form-control @error('annual_income') is-invalid @enderror"
                           placeholder="Annual household income"
                           value="{{ old('annual_income', $a?->annual_income) }}">
                    @error('annual_income') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-geo-alt text-primary me-2"></i>Address Information</h6>
    </div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-12">
                <label class="form-label fw-semibold">Present Address <span class="text-danger">*</span></label>
                <textarea name="present_address" rows="3"
                          class="form-control @error('present_address') is-invalid @enderror"
                          placeholder="Door No., Street, City, State, Pincode">{{ old('present_address', $a?->present_address) }}</textarea>
                @error('present_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Referred Through</label>
                <input type="text" name="referred_through"
                       class="form-control @error('referred_through') is-invalid @enderror"
                       placeholder="e.g. Friend, Website, Advertisement"
                       value="{{ old('referred_through', $a?->referred_through) }}">
                @error('referred_through') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

        </div>
    </div>
</div>
