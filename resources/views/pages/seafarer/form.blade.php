{{-- resources/views/seafarer/form.blade.php --}}
@extends('layouts.app')

@section('title', 'Seafarer Application — Step ' . $step)

@push('styles')
<style>
/* ── Stepper ── */
.sf-stepper { display: flex; align-items: center; gap: 0; margin-bottom: 36px; }
.sf-step {
    display: flex; flex-direction: column; align-items: center; flex: 1;
    position: relative; cursor: default;
}
.sf-step:not(:last-child)::after {
    content: ''; position: absolute; top: 20px; left: 50%; right: -50%;
    height: 2px; background: #dee2e6; z-index: 0;
    transition: background .4s;
}
.sf-step.completed:not(:last-child)::after { background: #0d6efd; }

.sf-step-icon {
    width: 40px; height: 40px; border-radius: 50%; border: 2px solid #dee2e6;
    display: flex; align-items: center; justify-content: center;
    background: #fff; font-size: 15px; font-weight: 600; color: #adb5bd;
    position: relative; z-index: 1; transition: all .3s;
}
.sf-step.active   .sf-step-icon { border-color: #0d6efd; color: #0d6efd; background: #e7f1ff; }
.sf-step.completed .sf-step-icon { border-color: #0d6efd; background: #0d6efd; color: #fff; }

.sf-step-label { font-size: 12px; margin-top: 6px; color: #6c757d; text-align: center; }
.sf-step.active .sf-step-label { color: #0d6efd; font-weight: 600; }
.sf-step.completed .sf-step-label { color: #0d6efd; }

/* ── Card sections ── */
.sf-card { border: 1px solid #e9ecef; border-radius: 12px; overflow: hidden; margin-bottom: 24px; box-shadow: 0 1px 4px rgba(0,0,0,.06); }
.sf-card-header {
    background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
    color: #fff; padding: 14px 20px;
    display: flex; align-items: center; gap: 10px;
    font-weight: 600; font-size: 15px;
}
.sf-card-body { padding: 24px 20px; background: #fff; }

/* ── File upload ── */
.sf-upload-box {
    border: 2px dashed #ced4da; border-radius: 10px; padding: 16px;
    text-align: center; transition: all .2s; cursor: pointer; background: #f8f9fa;
    position: relative;
}
.sf-upload-box:hover { border-color: #0d6efd; background: #f0f5ff; }
.sf-upload-box.has-file { border-color: #198754; background: #f0fff4; }
.sf-upload-box input[type=file] {
    position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;
}
.sf-upload-icon { font-size: 22px; margin-bottom: 4px; display: block; }
.sf-upload-label { font-size: 13px; font-weight: 600; color: #343a40; }
.sf-upload-hint  { font-size: 11px; color: #6c757d; margin-top: 2px; }
.sf-upload-existing { font-size: 12px; margin-top: 6px; }

/* ── Progress bar ── */
.sf-progress-wrap { background: #e9ecef; border-radius: 4px; height: 4px; margin-bottom: 28px; overflow: hidden; }
.sf-progress-bar  { height: 100%; background: #0d6efd; border-radius: 4px; transition: width .4s ease; }

/* ── Mandatory badge ── */
.badge-mandatory { font-size: 10px; padding: 2px 7px; background: #fff3cd; color: #856404; border-radius: 12px; border: 1px solid #ffc107; }

/* ── Section divider ── */
.sf-divider { border: none; border-top: 1px solid #f0f0f0; margin: 20px 0; }

/* ── Sticky nav ── */
.sf-nav-bar {
    position: sticky; bottom: 0; background: #fff;
    border-top: 1px solid #dee2e6; padding: 14px 20px;
    display: flex; justify-content: space-between; align-items: center;
    z-index: 10; box-shadow: 0 -2px 8px rgba(0,0,0,.06);
}

/* ── Image / File Preview ── */
.sf-preview-img {
    max-width: 100%; max-height: 120px;
    border-radius: 6px; border: 1px solid #dee2e6;
    object-fit: contain; margin-top: 8px;
    display: block; margin-left: auto; margin-right: auto;
}
.sf-preview-pdf {
    display: inline-flex; align-items: center; gap-6px; gap: 6px;
    font-size: 12px; color: #0d6efd; margin-top: 8px;
    background: #e7f1ff; padding: 4px 10px; border-radius: 20px;
    text-decoration: none;
}
.sf-preview-pdf i { font-size: 14px; }

/* existing-image strip shown when validation fails */
.sf-existing-preview {
    margin-top: 8px;
}
.sf-existing-preview img {
    max-width: 100%; max-height: 100px;
    border-radius: 6px; border: 2px solid #198754;
    object-fit: contain; display: block;
    margin-left: auto; margin-right: auto;
}
.sf-existing-label {
    font-size: 11px; color: #198754; margin-top: 4px; text-align: center;
}
</style>
@endpush

@section('content')
<div class="container py-4" style="max-width: 860px;">

    {{-- Header --}}
    <div class="d-flex align-items-start justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">Seafarer Application</h4>
            <div class="text-muted small">
                Application No: <strong>{{ $application->application_number }}</strong>
                &nbsp;|&nbsp;
                @php $statusColors = ['draft'=>'secondary','submitted'=>'primary','under_review'=>'info','approved'=>'success','rejected'=>'danger']; @endphp
                <span class="badge bg-{{ $statusColors[$application->status] ?? 'secondary' }} text-capitalize">
                    {{ str_replace('_',' ',$application->status) }}
                </span>
            </div>
        </div>
        <a href="{{ route('seafarer.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to List
        </a>
    </div>

    {{-- Flash --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2 px-3" role="alert">
            <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show py-2 px-3" role="alert">
            <strong><i class="bi bi-exclamation-triangle me-1"></i>Please fix the following errors:</strong>
            <ul class="mb-0 mt-1 ps-3">
                @foreach ($errors->all() as $error)
                    <li class="small">{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Progress bar --}}
    @php $progress = round(($step / \App\Models\StudentApplication::TOTAL_STEPS) * 100); @endphp
    <div class="sf-progress-wrap">
        <div class="sf-progress-bar" style="width: {{ $progress }}%"></div>
    </div>

    {{-- Stepper --}}
    <div class="sf-stepper mb-4">
        @php
            $stepDefs = [
                1 => ['icon' => 'bi-person-fill',           'label' => 'Personal Details'],
                2 => ['icon' => 'bi-file-earmark-text-fill','label' => 'Document Details'],
                3 => ['icon' => 'bi-upload',                'label' => 'Upload Documents'],
                4 => ['icon' => 'bi-pen',                'label' => 'Declaration'],
            ];
        @endphp

        @foreach ($stepDefs as $s => $def)
            @php
                $state = $s === $step ? 'active' : ($s < $step || $application->isStepComplete($s) ? 'completed' : '');
            @endphp
            <div class="sf-step {{ $state }}" onclick="{{ $state === 'completed' ? "window.location='" . route('seafarer.step', ['application' => $application->id, 'step' => $s]) . "'" : '' }}">
                <div class="sf-step-icon">
                    @if ($state === 'completed')
                        <i class="bi bi-check-lg"></i>
                    @else
                        {{ $s }}
                    @endif
                </div>
                <span class="sf-step-label">{{ $def['label'] }}</span>
            </div>
        @endforeach
    </div>

    {{-- ============================================================
         FORM
         ============================================================ --}}
    <form action="{{ route('seafarer.step.save', ['application' => $application->id, 'step' => $step]) }}"
          method="POST"
          enctype="multipart/form-data"
          id="sfForm"
          novalidate>
        @csrf

        {{-- ==================== STEP 1: PERSONAL DETAILS ==================== --}}
        @if ($step === 1)
        <div class="sf-card">
            <div class="sf-card-header">
                <i class="bi bi-person-fill"></i> Personal Details
            </div>
            <div class="sf-card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Surname <span class="text-danger">*</span></label>
                        <input type="text" name="surname"
                               class="form-control @error('surname') is-invalid @enderror"
                               value="{{ old('surname', $application->surname) }}"
                               placeholder="Enter surname" required>
                        @error('surname') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Given Name <span class="text-danger">*</span></label>
                        <input type="text" name="given_name"
                               class="form-control @error('given_name') is-invalid @enderror"
                               value="{{ old('given_name', $application->given_name) }}"
                               placeholder="Enter given name" required>
                        @error('given_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Date of Birth <span class="text-danger">*</span></label>
                        <input type="date" name="date_of_birth"
                               class="form-control @error('date_of_birth') is-invalid @enderror"
                               value="{{ old('date_of_birth', $application->date_of_birth?->format('Y-m-d')) }}"
                               required>
                        @error('date_of_birth') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">E-Mail ID <span class="text-danger">*</span></label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $application->email) }}"
                               placeholder="example@email.com" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">WhatsApp Number <span class="text-danger">*</span></label>
                        <input type="tel" name="whatsapp_number"
                               class="form-control @error('whatsapp_number') is-invalid @enderror"
                               value="{{ old('whatsapp_number', $application->whatsapp_number) }}"
                               placeholder="+91 XXXXX XXXXX" required>
                        @error('whatsapp_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Alternate Mobile Number</label>
                        <input type="tel" name="phone_number"
                               class="form-control @error('phone_number') is-invalid @enderror"
                               value="{{ old('phone_number', $application->phone_number) }}"
                               placeholder="+91 XXXXX XXXXX">
                        @error('phone_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <hr class="sf-divider col-12">

                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Next of Kin — Full Name</label>
                        <input type="text" name="next_of_kin_name"
                               class="form-control @error('next_of_kin_name') is-invalid @enderror"
                               value="{{ old('next_of_kin_name', $application->next_of_kin_name) }}"
                               placeholder="Name of next of kin">
                        @error('next_of_kin_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Next of Kin — Contact Number</label>
                        <input type="tel" name="next_of_kin_contact"
                               class="form-control @error('next_of_kin_contact') is-invalid @enderror"
                               value="{{ old('next_of_kin_contact', $application->next_of_kin_contact) }}"
                               placeholder="+91 XXXXX XXXXX">
                        @error('next_of_kin_contact') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Address <span class="text-danger">*</span></label>
                        <textarea name="present_address" rows="3"
                                  class="form-control @error('present_address') is-invalid @enderror"
                                  placeholder="Enter full address" required>{{ old('present_address', $application->present_address) }}</textarea>
                        @error('present_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                </div>
            </div>
        </div>
        @endif

        {{-- ==================== STEP 2: DOCUMENT DETAILS ==================== --}}
        @if ($step === 2)
        <div class="sf-card">
            <div class="sf-card-header">
                <i class="bi bi-file-earmark-text-fill"></i> Document Details
            </div>
            <div class="sf-card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">INDoS Number <span class="text-danger">*</span></label>
                        <input type="text" name="indos_number"
                               class="form-control @error('indos_number') is-invalid @enderror"
                               value="{{ old('indos_number', $application->indos_number) }}"
                               placeholder="Enter INDoS number" required>
                        @error('indos_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Passport Number <span class="text-danger">*</span></label>
                        <input type="text" name="passport_number"
                               class="form-control @error('passport_number') is-invalid @enderror"
                               value="{{ old('passport_number', $application->passport_number) }}"
                               placeholder="Enter passport number" required>
                        @error('passport_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Passport Date of Expiry <span class="text-danger">*</span></label>
                        <input type="date" name="passport_expiry"
                               class="form-control @error('passport_expiry') is-invalid @enderror"
                               value="{{ old('passport_expiry', $application->passport_expiry?->format('Y-m-d')) }}"
                               required>
                        @error('passport_expiry') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <hr class="sf-divider col-12">

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">CDC Number</label>
                        <input type="text" name="cdc_number"
                               class="form-control @error('cdc_number') is-invalid @enderror"
                               value="{{ old('cdc_number', $application->cdc_number) }}"
                               placeholder="Enter CDC number">
                        @error('cdc_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">CDC Date of Expiry</label>
                        <input type="date" name="cdc_expiry"
                               class="form-control @error('cdc_expiry') is-invalid @enderror"
                               value="{{ old('cdc_expiry', $application->cdc_expiry?->format('Y-m-d')) }}">
                        @error('cdc_expiry') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">BSID Number</label>
                        <input type="text" name="bsid_number"
                               class="form-control @error('bsid_number') is-invalid @enderror"
                               value="{{ old('bsid_number', $application->bsid_number) }}"
                               placeholder="Enter BSID number">
                        @error('bsid_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                </div>
            </div>
        </div>
        @endif

        {{-- ==================== STEP 3: UPLOAD DOCUMENTS ==================== --}}
        @if ($step === 3)
        <div class="sf-card">
            <div class="sf-card-header">
                <i class="bi bi-upload"></i> Upload Documents
            </div>
            <div class="sf-card-body">

                <div class="alert alert-info py-2 px-3 small mb-4">
                    <i class="bi bi-info-circle me-1"></i>
                    Accepted: <strong>PDF, JPG, JPEG, PNG</strong> &nbsp;|&nbsp; Max: <strong>2 MB</strong> (Photo &amp; Signature: 1 MB)
                </div>

                <div class="row g-3">
                    @foreach (\App\Models\StudentApplication::seafarerDocFields() as $field => $info)
                        @php
                            // 🔥 First priority: temp (old input)
                            $tempFile = old('temp_'.$field);

                            // DB value
                            $existingFile = $application->$field ?? null;

                            // Final file (priority: temp → existing)
                            $file = $tempFile ?: $existingFile;

                            // URL generate
                            if ($file) {
                                // temp fileனா already full path store பண்ணி இருப்பீங்க
                                if ($tempFile) {
                                    $fileUrl = asset('storage/' . $file);
                                } else {
                                    $fileUrl = Storage::url($file);
                                }
                            } else {
                                $fileUrl = null;
                            }

                            // check image type
                            $isImage = $file && preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $file);
                        @endphp
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <label class="form-label fw-semibold mb-0">
                                    {{ $info['label'] }}
                                    @if ($info['required']) <span class="text-danger">*</span> @endif
                                </label>
                                @if ($info['note'])
                                    <span class="badge-mandatory">{{ $info['note'] }}</span>
                                @endif
                            </div>

                            <div class="sf-upload-box {{ $existingFile ? 'has-file' : '' }}"
                                 id="box_{{ $field }}">
                                <input type="file"
                                       name="{{ $field }}"
                                       id="{{ $field }}"
                                       accept="{{ $info['accept'] }}"
                                       onchange="previewFile(this, 'box_{{ $field }}', 'lbl_{{ $field }}', 'preview_{{ $field }}', 'existing_{{ $field }}')"
                                       class="@error($field) is-invalid @enderror">
                            <input type="hidden" name="temp_{{ $field }}" id="temp_{{ $field }}" value="{{ old('temp_'.$field) }}">
                                <span class="sf-upload-icon" id="icon_{{ $field }}">
                                    @if ($existingFile) 📎 @else ⬆️ @endif
                                </span>
                                @if ($fileUrl)
                                    <div class="mt-2">
                                        @if ($isImage)
                                            <img src="{{ $fileUrl }}" style="width:150px;height:150px;object-fit:cover;">
                                        @else
                                            <a href="{{ $fileUrl }}" target="_blank">View File</a>
                                        @endif
                                    </div>
                                @endif
                                <div class="sf-upload-label" id="lbl_{{ $field }}">
                                    @if ($existingFile)
                                        File uploaded — click to replace
                                    @else
                                        Click to upload
                                    @endif
                                </div>

                                {{-- NEW FILE preview (shown after user picks a new file) --}}
                                <div id="preview_{{ $field }}" class="mt-2"></div>

                                {{-- EXISTING FILE preview (shown on validation error reload) --}}
                                @if ($existingFile)
                                    <div id="existing_{{ $field }}" class="sf-existing-preview">
                                        @if ($isImage)
                                            <img src="{{ $existingUrl }}" alt="{{ $info['label'] }}">
                                            <div class="sf-existing-label">
                                                <i class="bi bi-check-circle-fill text-success"></i>
                                                Previously uploaded — will be kept unless you replace it
                                            </div>
                                        @else
                                            {{-- PDF or other non-image --}}
                                            <a href="{{ $existingUrl }}" target="_blank"
                                               class="sf-preview-pdf" onclick="event.stopPropagation()">
                                                <i class="bi bi-file-earmark-pdf-fill"></i>
                                                View uploaded file
                                            </a>
                                            <div class="sf-existing-label">
                                                <i class="bi bi-check-circle-fill text-success"></i>
                                                Previously uploaded — will be kept unless you replace it
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <div id="existing_{{ $field }}"></div>
                                @endif

                                <div class="sf-upload-hint">{{ $info['accept'] }} · max {{ str_contains($info['accept'], 'pdf') ? '2MB' : '1MB' }}</div>
                            </div>

                            @error($field)
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
        @endif

        {{-- ==================== STEP 3: UPLOAD DOCUMENTS ==================== --}}

        @if ($step === 4)
            <div class="sf-card">
                <div class="sf-card-header">
                    <i class="bi bi-file-earmark-text-fill"></i> Document Details
                </div>
                <div class="sf-card-body">
                    <h1>sdcjbdjcb</h1>
                </div>
            </div>
        @endif

        {{-- ==================== Sticky Nav ==================== --}}
        <div class="sf-nav-bar">
            <div class="text-muted small">
                Step {{ $step }} of {{ \App\Models\StudentApplication::TOTAL_STEPS }}
                @if ($step < \App\Models\StudentApplication::TOTAL_STEPS)
                    &nbsp;—&nbsp; Progress is saved automatically at each step.
                @endif
            </div>

            <div class="d-flex gap-2">
                @if ($step > 1)
                    <a href="{{ route('seafarer.step', ['application' => $application->id, 'step' => $step - 1]) }}"
                       class="btn btn-outline-secondary px-4">
                        <i class="bi bi-arrow-left me-1"></i> Previous
                    </a>
                @else
                    <a href="{{ route('seafarer.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                @endif

                <button type="submit" class="btn btn-primary px-5">
                    @if ($step === \App\Models\StudentApplication::TOTAL_STEPS)
                        <i class="bi bi-send me-1"></i> Submit Application
                    @else
                        Save & Continue <i class="bi bi-arrow-right ms-1"></i>
                    @endif
                </button>
            </div>
        </div>

    </form>

</div>
@endsection

@section('js')
<script>
/**
 * previewFile — called when user picks a new file.
 *
 * @param {HTMLInputElement} input      - the file input element
 * @param {string}           boxId      - id of the upload-box wrapper
 * @param {string}           lblId      - id of the label span
 * @param {string}           previewId  - id of the NEW-file preview container
 * @param {string}           existingId - id of the EXISTING-file preview container
 */
function previewFile(input, boxId, lblId, previewId, existingId) {
    const box      = document.getElementById(boxId);
    const lbl      = document.getElementById(lblId);
    const preview  = document.getElementById(previewId);
    const existing = document.getElementById(existingId);

    // Clear the new-file preview area
    preview.innerHTML = '';

    if (!input.files || !input.files[0]) return;

    const file     = input.files[0];
    const isImage  = file.type.startsWith('image/');
    const isPdf    = file.type === 'application/pdf';

    // Update box state
    box.classList.add('has-file');
    lbl.textContent = file.name;

    // Hide the existing-file preview because user chose a replacement
    if (existing) existing.style.display = 'none';

    if (isImage) {
        // Show a live thumbnail from the selected file
        const reader = new FileReader();
        reader.onload = function (e) {
            const img = document.createElement('img');
            img.src       = e.target.result;
            img.className = 'sf-preview-img';
            img.alt       = file.name;
            preview.appendChild(img);
        };
        reader.readAsDataURL(file);

    } else if (isPdf) {
        // Show a PDF badge
        const a = document.createElement('a');
        a.href      = URL.createObjectURL(file);
        a.target    = '_blank';
        a.className = 'sf-preview-pdf';
        a.innerHTML = '<i class="bi bi-file-earmark-pdf-fill"></i> Preview PDF';
        a.onclick   = function (e) { e.stopPropagation(); };
        preview.appendChild(a);

    } else {
        // Generic file name badge
        const span = document.createElement('span');
        span.className   = 'sf-preview-pdf';
        span.textContent = '📄 ' + file.name;
        preview.appendChild(span);
    }
}
</script>
@endsection
