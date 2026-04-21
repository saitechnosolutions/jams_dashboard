{{-- Step 2: Personal Details + Contact Information + Identity Documents --}}
@php $a = $app ?? null; @endphp

{{-- Personal Details --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-person text-primary me-2"></i>Personal Details</h6>
    </div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
                <input type="text" name="first_name"
                       class="form-control @error('first_name') is-invalid @enderror"
                       placeholder="First name"
                       value="{{ old('first_name', $a?->first_name) }}">
                @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
                <input type="text" name="last_name"
                       class="form-control @error('last_name') is-invalid @enderror"
                       placeholder="Last name"
                       value="{{ old('last_name', $a?->last_name) }}">
                @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Date of Birth <span class="text-danger">*</span></label>
                <input type="date" name="date_of_birth"
                       class="form-control @error('date_of_birth') is-invalid @enderror"
                       value="{{ old('date_of_birth', $a?->date_of_birth?->format('Y-m-d')) }}">
                @error('date_of_birth') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Gender <span class="text-danger">*</span></label>
                <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                    <option value="">— Select —</option>
                    @foreach(['male'=>'Male','female'=>'Female','other'=>'Other'] as $val=>$lbl)
                        <option value="{{ $val }}" {{ old('gender', $a?->gender)==$val?'selected':'' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
                @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Region</label>
                <input type="text" name="region"
                       class="form-control @error('region') is-invalid @enderror"
                       placeholder="Region / District"
                       value="{{ old('region', $a?->region) }}">
                @error('region') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Place of Birth</label>
                <input type="text" name="place_of_birth"
                       class="form-control @error('place_of_birth') is-invalid @enderror"
                       placeholder="City / Town"
                       value="{{ old('place_of_birth', $a?->place_of_birth) }}">
                @error('place_of_birth') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Community</label>
                <input type="text" name="community"
                       class="form-control @error('community') is-invalid @enderror"
                       placeholder="e.g. OBC, SC, ST, General"
                       value="{{ old('community', $a?->community) }}">
                @error('community') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Caste</label>
                <input type="text" name="caste"
                       class="form-control @error('caste') is-invalid @enderror"
                       placeholder="Caste"
                       value="{{ old('caste', $a?->caste) }}">
                @error('caste') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

        </div>
    </div>
</div>

{{-- Contact Information --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-telephone text-primary me-2"></i>Contact Information</h6>
    </div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-4">
                <label class="form-label fw-semibold">WhatsApp Number <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-whatsapp"></i></span>
                    <input type="tel" name="whatsapp_number"
                           class="form-control @error('whatsapp_number') is-invalid @enderror"
                           placeholder="+91 XXXXX XXXXX"
                           value="{{ old('whatsapp_number', $a?->whatsapp_number) }}">
                    @error('whatsapp_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Phone Number</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-phone"></i></span>
                    <input type="tel" name="phone_number"
                           class="form-control @error('phone_number') is-invalid @enderror"
                           placeholder="+91 XXXXX XXXXX"
                           value="{{ old('phone_number', $a?->phone_number) }}">
                    @error('phone_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">E-mail ID <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="student@email.com"
                           value="{{ old('email', $a?->email) }}">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

        </div>
    </div>
</div>

{{-- Identity Documents --}}
<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-shield-check text-primary me-2"></i>Identity Documents</h6>
    </div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label fw-semibold">Are you a Citizen of India? <span class="text-danger">*</span></label>
                <div class="d-flex gap-4 mt-1">
                    <div class="form-check">
                        <input type="radio" name="is_indian_citizen" value="1" id="citizen_yes"
                               class="form-check-input @error('is_indian_citizen') is-invalid @enderror"
                               {{ old('is_indian_citizen', $a?->is_indian_citizen ?? 1) == 1 ? 'checked' : '' }}>
                        <label class="form-check-label" for="citizen_yes">Yes</label>
                    </div>
                    <div class="form-check">
                        <input type="radio" name="is_indian_citizen" value="0" id="citizen_no"
                               class="form-check-input"
                               {{ old('is_indian_citizen', $a?->is_indian_citizen ?? 1) == 0 ? 'checked' : '' }}>
                        <label class="form-check-label" for="citizen_no">No</label>
                    </div>
                </div>
                @error('is_indian_citizen') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Aadhar Number</label>
                <input type="text" name="aadhar_number" maxlength="12"
                       class="form-control @error('aadhar_number') is-invalid @enderror"
                       placeholder="12-digit Aadhar number"
                       value="{{ old('aadhar_number', $a?->aadhar_number) }}">
                @error('aadhar_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Passport Number</label>
                <input type="text" name="passport_number"
                       class="form-control @error('passport_number') is-invalid @enderror"
                       placeholder="Passport number (if any)"
                       value="{{ old('passport_number', $a?->passport_number) }}">
                @error('passport_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Do you have INDOS Number? <span class="text-danger">*</span></label>
                <div class="d-flex gap-4 mt-1">
                    <div class="form-check">
                        <input type="radio" name="has_indos_number" value="1" id="indos_yes"
                               class="form-check-input"
                               {{ old('has_indos_number', $a?->has_indos_number) == 1 ? 'checked' : '' }}
                               onchange="document.getElementById('indos_field').classList.remove('d-none')">
                        <label class="form-check-label" for="indos_yes">Yes</label>
                    </div>
                    <div class="form-check">
                        <input type="radio" name="has_indos_number" value="0" id="indos_no"
                               class="form-check-input"
                               {{ old('has_indos_number', $a?->has_indos_number ?? 0) == 0 ? 'checked' : '' }}
                               onchange="document.getElementById('indos_field').classList.add('d-none')">
                        <label class="form-check-label" for="indos_no">No</label>
                    </div>
                </div>
            </div>

             <div class="col-md-3">
                <label class="form-label fw-semibold">Medical Standards MET <span class="text-danger">*</span></label>
                <div class="d-flex gap-4 mt-1">
                    <div class="form-check">
                        <input type="radio" name="medical_standard_med" value="1" id="medical_standard_med_yes"
                               class="form-check-input"
                               {{ old('medical_standard_med', $a?->medical_standard_med) == 1 ? 'checked' : '' }}
                               onchange="document.getElementById('medical_standard_med').classList.remove('d-none')">
                        <label class="form-check-label" for="medical_standard_med">Yes</label>
                    </div>
                    <div class="form-check">
                        <input type="radio" name="medical_standard_med" value="0" id="medical_standard_med"
                               class="form-check-input"
                               {{ old('medical_standard_med', $a?->medical_standard_med ?? 0) == 0 ? 'checked' : '' }}
                               onchange="document.getElementById('indos_field').classList.add('d-none')">
                        <label class="form-check-label" for="medical_standard_med">No</label>
                    </div>
                </div>
            </div>

            <div class="col-md-6 {{ old('has_indos_number', $a?->has_indos_number) ? '' : 'd-none' }}"
                 id="indos_field">
                <label class="form-label fw-semibold">INDOS Number</label>
                <input type="text" name="indos_number"
                       class="form-control"
                       placeholder="INDOS number"
                       value="{{ old('indos_number', $a?->indos_number) }}">
            </div>

        </div>
    </div>
</div>
