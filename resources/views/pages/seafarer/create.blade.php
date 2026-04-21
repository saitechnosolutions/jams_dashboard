@extends('partials.layouts.master')

@section('title', 'New Seafarer Application | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Seafarer Application')
@section('pagetitle', 'New Seafarer Application')

@section('css')
<style>
/* ── Stepper ── */
.sf-stepper { display: flex; align-items: center; margin-bottom: 36px; }
.sf-step { display: flex; flex-direction: column; align-items: center; flex: 1; position: relative; cursor: default; }
.sf-step:not(:last-child)::after {
    content: ''; position: absolute; top: 20px; left: 50%; right: -50%;
    height: 2px; background: #dee2e6; z-index: 0; transition: background .4s;
}
.sf-step.completed:not(:last-child)::after { background: #0d6efd; }
.sf-step-icon {
    width: 40px; height: 40px; border-radius: 50%; border: 2px solid #dee2e6;
    display: flex; align-items: center; justify-content: center;
    background: #fff; font-size: 15px; font-weight: 600; color: #adb5bd;
    position: relative; z-index: 1; transition: all .3s;
}
.sf-step.active    .sf-step-icon { border-color: #0d6efd; color: #0d6efd; background: #e7f1ff; }
.sf-step.completed .sf-step-icon { border-color: #0d6efd; background: #0d6efd; color: #fff; }
.sf-step.completed { cursor: pointer; }
.sf-step-label { font-size: 12px; margin-top: 6px; color: #6c757d; text-align: center; }
.sf-step.active    .sf-step-label { color: #0d6efd; font-weight: 600; }
.sf-step.completed .sf-step-label { color: #0d6efd; }

/* ── Card ── */
.sf-card { border: 1px solid #e9ecef; border-radius: 12px; overflow: hidden; margin-bottom: 24px; box-shadow: 0 1px 4px rgba(0,0,0,.06); }
.sf-card-header {
    background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
    color: #fff; padding: 14px 20px;
    display: flex; align-items: center; gap: 10px;
    font-weight: 600; font-size: 15px;
}
.sf-card-body { padding: 24px 20px; background: #fff; }

/* ── Progress bar ── */
.sf-progress-wrap { background: #e9ecef; border-radius: 4px; height: 4px; margin-bottom: 28px; overflow: hidden; }
.sf-progress-bar  { height: 100%; background: #0d6efd; border-radius: 4px; transition: width .4s ease; }

/* ── File upload ── */
.sf-upload-box {
    border: 2px dashed #ced4da; border-radius: 10px; padding: 16px;
    text-align: center; transition: all .2s; cursor: pointer;
    background: #f8f9fa; position: relative;
}
.sf-upload-box:hover  { border-color: #0d6efd; background: #f0f5ff; }
.sf-upload-box.has-file { border-color: #198754; background: #f0fff4; }
.sf-upload-box input[type=file] {
    position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;
}
.sf-upload-icon  { font-size: 22px; margin-bottom: 4px; display: block; }
.sf-upload-label { font-size: 13px; font-weight: 600; color: #343a40; }
.sf-upload-hint  { font-size: 11px; color: #6c757d; margin-top: 2px; }

.badge-mandatory { font-size: 10px; padding: 2px 7px; background: #fff3cd; color: #856404; border-radius: 12px; border: 1px solid #ffc107; }
.sf-divider { border: none; border-top: 1px solid #f0f0f0; margin: 20px 0; }

/* ── Sticky nav ── */
.sf-nav-bar {
    position: sticky; bottom: 0; background: #fff;
    border-top: 1px solid #dee2e6; padding: 14px 20px;
    display: flex; justify-content: space-between; align-items: center;
    z-index: 10; box-shadow: 0 -2px 8px rgba(0,0,0,.06);
}
</style>
@endsection

@section('content')
<div class="container py-4" style="max-width: 100%;">

    {{-- Page Header --}}
    <div class="d-flex align-items-start justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">New Seafarer Application</h4>
            <div class="text-muted small">
                Application No: <strong>{{ $application->application_number }}</strong>
                &nbsp;|&nbsp;
                <span class="badge bg-secondary">Draft</span>
            </div>
        </div>
        <a href="{{ route('seafarer.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to List
        </a>
    </div>

    {{-- Flash success --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2 px-3" role="alert">
            <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show py-2 px-3" role="alert">
            <strong><i class="bi bi-exclamation-triangle me-1"></i>Please fix the errors below:</strong>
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
    @php
        $stepDefs = [
            1 => 'Personal Details',
            2 => 'Document Details',
            3 => 'Upload Documents',
            4 => 'Declaration',
        ];
    @endphp
    <div class="sf-stepper mb-4">
        @foreach ($stepDefs as $s => $label)
            @php
                $isActive    = ($s === $step);
                $isCompleted = ($s < $step);
                $state       = $isActive ? 'active' : ($isCompleted ? 'completed' : '');
            @endphp
            <div class="sf-step {{ $state }}"
                @if ($isCompleted)
                    onclick="window.location='{{ route('seafarer.create.step', ['application' => $application->id, 'step' => $s]) }}'"
                @endif>
                <div class="sf-step-icon">
                    @if ($isCompleted)
                        <i class="bi bi-check-lg"></i>
                    @else
                        {{ $s }}
                    @endif
                </div>
                <span class="sf-step-label">{{ $label }}</span>
            </div>
        @endforeach
    </div>

    {{-- ================================================================
         FORM — enctype always set (needed for Step 3 file uploads)
         ================================================================ --}}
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
    <label class="form-label fw-semibold">Course <span class="text-danger">*</span></label>
    <select id="course_id" name="course_id" class="form-select @error('course_id') is-invalid @enderror">
        <option value="">— Select Course —</option>
        @php
    $courses = App\Models\Course::whereIn('course_category_id', [2,3])->get();
@endphp

@foreach($courses as $c)
    <option value="{{ $c->id }}"
        {{ old('course_id') == $c->id ? 'selected' : '' }} @if($c->id == $application->course_id) selected @endif>
        {{ $c->name }}
    </option>
@endforeach

    </select>
</div>

<div class="col-md-6">
    <label class="form-label fw-semibold">Batch <span class="text-danger">*</span></label>

    <select id="batch_id" name="batch_id" class="form-select @error('batch_id') is-invalid @enderror">

        <option value="">— Select Batch —</option>

    </select>
    <span id="perBatchCount" style="color:red"></span>
</div>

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

                    <div class="col-12"><hr class="sf-divider my-1"></div>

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
                                  placeholder="Enter full residential address" required>{{ old('present_address', $application->present_address) }}</textarea>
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

                    <div class="col-12"><hr class="sf-divider my-1"></div>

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
                    Accepted: <strong>PDF, JPG, JPEG, PNG</strong> &nbsp;|&nbsp;
                    Max: <strong>2 MB</strong> (Photo &amp; Signature: 1 MB)
                </div>

                <div class="row g-3">
                    @foreach (\App\Models\StudentApplication::seafarerDocFields() as $field => $info)
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <label class="form-label fw-semibold mb-0">
                                    {{ $info['label'] }}
                                    @if ($info['required']) <span class="text-danger">*</span> @endif
                                </label>
                                @if ($info['note'])
                                    <span class="badge-mandatory">{{ $info['note'] }}</span>
                                @endif
                            </div>

                            <div class="sf-upload-box {{ $application->$field ? 'has-file' : '' }}"
                                 id="box_{{ $field }}">
                                <input type="file"
                                       name="{{ $field }}"
                                       id="{{ $field }}"
                                       accept="{{ $info['accept'] }}"
                                       onchange="previewFile(this,'box_{{ $field }}','lbl_{{ $field }}')"
                                       class="@error($field) is-invalid @enderror">
                                <span class="sf-upload-icon">{{ $application->$field ? '📎' : '⬆️' }}</span>
                                <div class="sf-upload-label" id="lbl_{{ $field }}">
                                    {{ $application->$field ? 'File uploaded — click to replace' : 'Click to upload' }}
                                </div>
                                <div class="sf-upload-hint">
                                    {{ $info['accept'] }} · max {{ str_contains($info['accept'], 'pdf') ? '2MB' : '1MB' }}
                                </div>
                                @if ($application->$field)
                                    <div class="mt-1">
                                        <a href="{{ Storage::url($application->$field) }}" target="_blank"
                                           class="text-success text-decoration-none small"
                                           onclick="event.stopPropagation()">
                                            <i class="bi bi-eye me-1"></i>View current file
                                        </a>
                                    </div>
                                @endif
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


        {{-- ==================== STEP 4: DECLARATION ==================== --}}

        @if ($step === 4)

            <div class="sf-card">
                <div class="sf-card-header">
                    <i class="bi bi-upload"></i> Declaration
                </div>
                <div class="sf-card-body">


         <div class="form-check @error('terms_and_confitions') is-invalid @enderror">
            <input type="hidden" name="terms_and_confitions" value="0">
            <input class="form-check-input @error('terms_and_confitions') is-invalid @enderror"
                   type="checkbox" name="terms_and_confitions" value="1"
                   id="terms_and_confitions"
                   {{ old('terms_and_confitions', $application?->terms_and_confitions) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="terms_and_confitions">
                I/We have read Terms and Conditions <a href="{{ env('WEB_URL') . '/terms-and-conditions' }}">Click</a>
                <span class="text-danger">*</span>
            </label>
        </div>
        @error('terms_and_confitions')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror

         <div class="form-check @error('privacy_policy') is-invalid @enderror">
            <input type="hidden" name="privacy_policy" value="0">
            <input class="form-check-input @error('privacy_policy') is-invalid @enderror"
                   type="checkbox" name="privacy_policy" value="1"
                   id="privacy_policy"
                   {{ old('privacy_policy', $application?->privacy_policy) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="privacy_policy">
                I/We have read Privacy Policy <a href="{{ env('WEB_URL') . '/privacy-policy' }}">Click</a>
                <span class="text-danger">*</span>
            </label>
        </div>
        @error('privacy_policy')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror

         <div class="form-check @error('return_policy') is-invalid @enderror">
            <input type="hidden" name="return_policy" value="0">
            <input class="form-check-input @error('return_policy') is-invalid @enderror"
                   type="checkbox" name="return_policy" value="1"
                   id="return_policy"
                   {{ old('return_policy', $application?->return_policy) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="return_policy">
                I/We have read Return Policy <a href="{{ env('WEB_URL') . '/return-policy' }}">Click</a>
                <span class="text-danger">*</span>
            </label>
        </div>
        @error('return_policy')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror

        <div class="form-check @error('rules_and_regulations') is-invalid @enderror">
            <input type="hidden" name="rules_and_regulations" value="0">
            <input class="form-check-input @error('rules_and_regulations') is-invalid @enderror"
                   type="checkbox" name="rules_and_regulations" value="1"
                   id="rules_and_regulations"
                   {{ old('rules_and_regulations', $application?->rules_and_regulations) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="rules_and_regulations">
                I/We have read Rules and Regulations <a href="{{ env('WEB_URL') . '/rules-and-regulations' }}">Click</a>
                <span class="text-danger">*</span>
            </label>
        </div>
        @error('rules_and_regulations')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
                </div>
            </div>
        @endif

        {{-- ==================== Sticky Nav ==================== --}}
        <div class="sf-nav-bar">
            <div class="text-muted small">
                Step {{ $step }} of {{ \App\Models\StudentApplication::TOTAL_STEPS }}
                &nbsp;—&nbsp; Progress is saved at each step.
            </div>
            <div class="d-flex gap-2">
                @if ($step > 1)
                    <a href="{{ route('seafarer.create.step', ['application' => $application->id, 'step' => $step - 1]) }}"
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
</div>
</main>
@endsection

@section('js')
<script>
function previewFile(input, boxId, lblId) {
    const box = document.getElementById(boxId);
    const lbl = document.getElementById(lblId);
    if (input.files && input.files[0]) {
        const file = input.files[0];
        lbl.textContent = file.name + ' (' + (file.size / 1024).toFixed(0) + ' KB)';
        box.classList.add('has-file');
    }
}

</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js" ></script>
    <script>
$(document).ready(function () {

    $('#course_id').on('change', function () {
        let courseId = $(this).val();

        $('#batch_id').html('<option value="">Loading...</option>');

        if (courseId) {
            $.ajax({
                url: '/get-batches/' + courseId,
                type: 'GET',
                success: function (res) {
                    console.log(res);
                    let options = '<option value="">— Select Batch —</option>';

                    if (res.status && res.data.length > 0) {

                        window.batchData = res.data;

                        res.data.forEach(function(batch) {
                            options += `<option value="${batch.id}">
                                ${batch.batch_name} (${batch.batch_type})
                            </option>`;
                        });

                    } else {
                        options += `<option value="">No Batch Available</option>`;
                    }

                    $('#batch_id').html(options);
                    $("#duration").val(res.duration);
                }
            });
        } else {
            $('#batch_id').html('<option value="">— Select Batch —</option>');
        }
    });

    // 🔥 Trigger on page load
    $('#course_id').trigger('change');



    $('#batch_id').on('change', function () {
        let batchId = $(this).val();



        if (batchId) {
            $.ajax({
                url: '/get-count/' + batchId,
                type: 'GET',
                success: function (res) {
                    console.log(res);
                    $("#perBatchCount").text("Per Batch Count "+res.perBatchCount+". Available Sheets only "+res.availableSheet);
                }
            });
        } else {

        }
    });

});


</script>


@endsection
