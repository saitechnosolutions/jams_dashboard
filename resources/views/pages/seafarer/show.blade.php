@extends('partials.layouts.master')

@section('title', 'Application ' . $application->application_number . ' | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Seafarer Application')
@section('pagetitle', 'Application Details')

@section('css')
<style>
/* ── Section Cards ── */
.detail-card {
    border: 1px solid #e9ecef;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 24px;
    box-shadow: 0 1px 4px rgba(0,0,0,.05);
}
.detail-card-header {
    background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
    color: #fff;
    padding: 13px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-weight: 600;
    font-size: 14px;
}
.detail-card-header .edit-link {
    font-size: 12px;
    font-weight: 400;
    color: rgba(255,255,255,.85);
    text-decoration: none;
    background: rgba(255,255,255,.15);
    padding: 3px 10px;
    border-radius: 20px;
    transition: background .2s;
}
.detail-card-header .edit-link:hover { background: rgba(255,255,255,.25); color: #fff; }
.detail-card-body { padding: 22px 20px; background: #fff; }

/* ── Field label / value ── */
.field-label {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .6px;
    color: #6c757d;
    margin-bottom: 3px;
}
.field-value {
    font-size: 14px;
    color: #212529;
    font-weight: 400;
}
.field-value.empty { color: #adb5bd; font-style: italic; }

/* ── Status badge ── */
.status-pill {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 6px 16px; border-radius: 30px;
    font-size: 13px; font-weight: 600;
}

/* ── Doc upload boxes ── */
.doc-box {
    border: 1px solid #e9ecef;
    border-radius: 10px;
    padding: 14px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    background: #f8f9fa;
    height: 100%;
    transition: all .2s;
}
.doc-box.uploaded { background: #f0fff4; border-color: #b7ebc8; }
.doc-box.missing  { background: #fff8f8; border-color: #f5c6cb; }
.doc-icon { font-size: 28px; margin-bottom: 6px; }
.doc-name { font-size: 12px; font-weight: 600; color: #343a40; margin-bottom: 4px; }
.doc-note { font-size: 10px; color: #6c757d; margin-bottom: 8px; line-height: 1.4; }

/* ── Step tracker ── */
.step-tracker { display: flex; gap: 0; margin-bottom: 0; }
.step-dot {
    flex: 1; text-align: center; padding: 8px 4px;
    font-size: 11px; color: #6c757d; position: relative;
}
.step-dot:not(:last-child)::after {
    content: ''; position: absolute; top: 16px; left: 50%; right: -50%;
    height: 2px; background: #dee2e6;
}
.step-dot.done:not(:last-child)::after { background: #0d6efd; }
.step-dot-icon {
    width: 32px; height: 32px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; margin: 0 auto 4px;
    border: 2px solid #dee2e6; background: #fff; color: #adb5bd;
    position: relative; z-index: 1;
}
.step-dot.done  .step-dot-icon { border-color: #0d6efd; background: #0d6efd; color: #fff; }
.step-dot.current .step-dot-icon { border-color: #0d6efd; color: #0d6efd; background: #e7f1ff; }

/* ── Timeline ── */
.timeline { border-left: 2px solid #e9ecef; padding-left: 20px; margin-left: 8px; }
.timeline-item { position: relative; margin-bottom: 16px; }
.timeline-item:last-child { margin-bottom: 0; }
.timeline-item::before {
    content: ''; position: absolute; left: -26px; top: 4px;
    width: 10px; height: 10px; border-radius: 50%;
    background: #0d6efd; border: 2px solid #fff;
    box-shadow: 0 0 0 2px #0d6efd;
}
.timeline-date { font-size: 11px; color: #6c757d; }
.timeline-text { font-size: 13px; color: #343a40; }

/* ── Print ── */
@media print {
    .no-print { display: none !important; }
    .detail-card { box-shadow: none; border: 1px solid #ccc; break-inside: avoid; }
    .detail-card-header { background: #0d6efd !important; -webkit-print-color-adjust: exact; }
}
</style>
@endsection

@section('content')
<div class="container py-4" style="max-width: 100%;">

    {{-- ── Top Bar ── --}}
    <div class="d-flex align-items-start justify-content-between mb-4 flex-wrap gap-3">
        <div>
            <h4 class="fw-bold mb-1">
                {{ $application->full_name ?: 'Unnamed Application' }}
            </h4>
            <div class="text-muted small d-flex align-items-center gap-2 flex-wrap">
                <span><i class="bi bi-hash me-1"></i>{{ $application->application_number ?? $application->temp_application_no }}</span>
                <span class="text-muted">|</span>
                <span><i class="bi bi-calendar3 me-1"></i>{{ $application->created_at?->format('d M Y') }}</span>
            </div>
        </div>
        <div class="d-flex gap-2 flex-wrap no-print">
            @if($roleName != 'student')
            <a href="{{ route('seafarer.edit.step', ['application' => $application->id, 'step' => 1]) }}"
               class="btn btn-sm btn-warning">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
            <button onclick="window.print()" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-printer me-1"></i> Print
            </button>
            <form action="{{ route('seafarer.destroy', $application) }}" method="POST"
                  onsubmit="return confirm('Delete application {{ $application->application_number }}? This cannot be undone.')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-trash me-1"></i> Delete
                </button>
            </form>
            @endif


            <a href="{{ route('seafarer.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    {{-- Flash --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2 px-3 no-print">
            <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ── Status + Step Progress Row ── --}}
    <div class="row g-3 mb-4">

        {{-- Status Card --}}


        @if($roleName != 'student')
        <div class="col-md-5">
            <div class="detail-card h-100 mb-0">
                <div class="detail-card-header">
                    <span><i class="bi bi-info-circle me-2"></i>Application Status</span>
                </div>
                <div class="detail-card-body">
                    @php
                        $statusMap = [
                            'draft'        => ['color' => 'secondary', 'icon' => 'bi-pencil',          'text' => 'Draft'],
                            'submitted'    => ['color' => 'primary',   'icon' => 'bi-send',            'text' => 'Submitted'],
                            'under_review' => ['color' => 'info',      'icon' => 'bi-eye',             'text' => 'Under Review'],
                            'approved'     => ['color' => 'success',   'icon' => 'bi-check-circle',    'text' => 'Approved'],
                            'rejected'     => ['color' => 'danger',    'icon' => 'bi-x-circle',        'text' => 'Rejected'],
                        ];
                        $st = $statusMap[$application->status] ?? $statusMap['draft'];
                    @endphp

                    <div class="mb-3">
                        <span class="status-pill bg-{{ $st['color'] }} bg-opacity-10 text-{{ $st['color'] }} border border-{{ $st['color'] }} border-opacity-25">
                            <i class="bi {{ $st['icon'] }}"></i>
                            {{ $st['text'] }}
                        </span>
                    </div>

                    {{-- Admin status update --}}
                    <form action="{{ route('seafarer.status', $application) }}" method="POST"
                          class="d-flex gap-2 align-items-center no-print">
                        @csrf @method('PATCH')
                        <select name="status" class="form-select form-select-sm" @if($application->status == 'approved') disabled @endif>
                            @foreach ($statusMap as $val => $info)
                                <option value="{{ $val }}" {{ $application->status === $val ? 'selected' : '' }}>
                                    {{ $info['text'] }}
                                </option>
                            @endforeach
                        </select>
                        @if($application->status != 'approved')
                            <button class="btn btn-sm btn-primary px-3">Update</button>
                        @endif

                    </form>

                    <div class="mt-3 pt-3 border-top">
                        <div class="row g-2 text-center">
                            <div class="col-6">
                                <div class="field-label">Created</div>
                                <div class="field-value" style="font-size:13px;">
                                    {{ $application->created_at?->format('d M Y') }}<br>
                                    <span class="text-muted" style="font-size:11px;">{{ $application->created_at?->format('h:i A') }}</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="field-label">Last Updated</div>
                                <div class="field-value" style="font-size:13px;">
                                    {{ $application->updated_at?->format('d M Y') }}<br>
                                    <span class="text-muted" style="font-size:11px;">{{ $application->updated_at?->format('h:i A') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @php
        if($roleName != 'student')
        {
            $rowNumber = "7";
        }else
        {
            $rowNumber = "12";
        }
        @endphp

        {{-- Step Progress Card --}}
        <div class="col-md-{{ $rowNumber }}">
            <div class="detail-card h-100 mb-0">
                <div class="detail-card-header">
                    <span><i class="bi bi-list-check me-2"></i>Completion Progress</span>
                </div>
                <div class="detail-card-body">
                    @php
                        $currentStep = $application->current_step ?? 1;
                        $stepLabels  = ['Personal Details', 'Document Details', 'Upload Documents', 'Declaration'];
                        $completedCount = $currentStep - 1;
                        $progressPct = round(min($completedCount, 3) / 3 * 100);
                    @endphp

                    <div class="step-tracker mb-3">
                        @foreach ($stepLabels as $i => $label)
                            @php
                                $sNum = $i + 1;
                                $isDone    = $sNum < $currentStep;
                                $isCurrent = $sNum === $currentStep;
                                $dotClass  = $isDone ? 'done' : ($isCurrent ? 'current' : '');
                            @endphp
                            <div class="step-dot {{ $dotClass }}">
                                <div class="step-dot-icon">
                                    @if ($isDone)
                                        <i class="bi bi-check-lg"></i>
                                    @else
                                        {{ $sNum }}
                                    @endif
                                </div>
                                <div style="font-size:11px;">{{ $label }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted small">{{ $completedCount }}/4 steps completed</span>
                        <span class="text-muted small fw-semibold">{{ $progressPct }}%</span>
                    </div>
                    <div class="progress" style="height: 6px; border-radius: 4px;">
                        <div class="progress-bar bg-primary" style="width: {{ $progressPct }}%"></div>
                    </div>


                </div>
            </div>
        </div>

    </div>

    {{-- ── PERSONAL DETAILS ── --}}
    <div class="detail-card">
        <div class="detail-card-header">
            <span><i class="bi bi-person-fill me-2"></i>Personal Details</span>
            <a href="{{ route('seafarer.edit.step', ['application' => $application->id, 'step' => 1]) }}"
               class="edit-link no-print">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
        </div>
        <div class="detail-card-body">
            <div class="row g-4">

                <div class="col-md-3 col-6">
                    <div class="field-label">Surname</div>
                    <div class="field-value {{ $application->surname ? '' : 'empty' }}">
                        {{ $application->surname ?: 'Not provided' }}
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="field-label">Given Name</div>
                    <div class="field-value {{ $application->given_name ? '' : 'empty' }}">
                        {{ $application->given_name ?: 'Not provided' }}
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="field-label">Date of Birth</div>
                    <div class="field-value {{ $application->date_of_birth ? '' : 'empty' }}">
                        {{ $application->date_of_birth?->format('d / m / Y') ?: 'Not provided' }}
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="field-label">E-Mail ID</div>
                    <div class="field-value {{ $application->email ? '' : 'empty' }}">
                        {{ $application->email ?: 'Not provided' }}
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="field-label">WhatsApp Number</div>
                    <div class="field-value {{ $application->whatsapp_number ? '' : 'empty' }}">
                        {{ $application->whatsapp_number ?: 'Not provided' }}
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="field-label">Alternate Mobile</div>
                    <div class="field-value {{ $application->phone_number ? '' : 'empty' }}">
                        {{ $application->phone_number ?: '—' }}
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="field-label">Next of Kin Name</div>
                    <div class="field-value {{ $application->next_of_kin_name ? '' : 'empty' }}">
                        {{ $application->next_of_kin_name ?: '—' }}
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="field-label">Next of Kin Contact</div>
                    <div class="field-value {{ $application->next_of_kin_contact ? '' : 'empty' }}">
                        {{ $application->next_of_kin_contact ?: '—' }}
                    </div>
                </div>

                <div class="col-12">
                    <div class="field-label">Address</div>
                    <div class="field-value {{ $application->present_address ? '' : 'empty' }}"
                         style="white-space: pre-line;">
                        {{ $application->present_address ?: 'Not provided' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Course Details --}}

    <div class="detail-card">
        <div class="detail-card-header">
            <span><i class="bi bi-person-fill me-2"></i>Course Details</span>

        </div>
        <div class="detail-card-body">
            <div class="row g-4">

                <div class="col-md-3 col-6">
                    <div class="field-label">Course Name</div>
                    <div class="field-value {{ $application->course?->name ? '' : 'empty' }}">
                        {{ $application->course?->name ?: 'Not provided' }}
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="field-label">Duration</div>
                    <div class="field-value {{ $application->course?->duration ? '' : 'empty' }}">
                        {{ $application->course?->duration ?: 'Not provided' }}
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="field-label">Admission Fees</div>
                    <div class="field-value ">
                        1000.00
                    </div>
                </div>




            </div>
        </div>
    </div>

    {{-- ── DOCUMENT DETAILS ── --}}
    <div class="detail-card">
        <div class="detail-card-header">
            <span><i class="bi bi-file-earmark-text-fill me-2"></i>Document Details</span>
            <a href="{{ route('seafarer.edit.step', ['application' => $application->id, 'step' => 2]) }}"
               class="edit-link no-print">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
        </div>
        <div class="detail-card-body">
            <div class="row g-4">

                <div class="col-md-4 col-6">
                    <div class="field-label">INDoS Number</div>
                    <div class="field-value {{ $application->indos_number ? '' : 'empty' }}">
                        {{ $application->indos_number ?: 'Not provided' }}
                    </div>
                </div>

                <div class="col-md-4 col-6">
                    <div class="field-label">Passport Number</div>
                    <div class="field-value {{ $application->passport_number ? '' : 'empty' }}">
                        {{ $application->passport_number ?: 'Not provided' }}
                    </div>
                </div>

                <div class="col-md-4 col-6">
                    <div class="field-label">Passport Date of Expiry</div>
                    @php
                        $passportExpiry = $application->passport_expiry;
                        $passportExpiringSoon = $passportExpiry && $passportExpiry->isFuture() && $passportExpiry->diffInDays(now()) < 180;
                        $passportExpired = $passportExpiry && $passportExpiry->isPast();
                    @endphp
                    <div class="field-value {{ $passportExpiry ? '' : 'empty' }}">
                        @if ($passportExpiry)
                            <span class="{{ $passportExpired ? 'text-danger' : ($passportExpiringSoon ? 'text-warning' : '') }}">
                                {{ $passportExpiry->format('d / m / Y') }}
                                @if ($passportExpired)
                                    <span class="badge bg-danger ms-1" style="font-size:10px;">Expired</span>
                                @elseif ($passportExpiringSoon)
                                    <span class="badge bg-warning text-dark ms-1" style="font-size:10px;">Expiring Soon</span>
                                @endif
                            </span>
                        @else
                            Not provided
                        @endif
                    </div>
                </div>

                <div class="col-md-4 col-6">
                    <div class="field-label">CDC Number</div>
                    <div class="field-value {{ $application->cdc_number ? '' : 'empty' }}">
                        {{ $application->cdc_number ?: '—' }}
                    </div>
                </div>

                <div class="col-md-4 col-6">
                    <div class="field-label">CDC Date of Expiry</div>
                    @php
                        $cdcExpiry = $application->cdc_expiry;
                        $cdcExpired = $cdcExpiry && $cdcExpiry->isPast();
                    @endphp
                    <div class="field-value {{ $cdcExpiry ? '' : 'empty' }}">
                        @if ($cdcExpiry)
                            <span class="{{ $cdcExpired ? 'text-danger' : '' }}">
                                {{ $cdcExpiry->format('d / m / Y') }}
                                @if ($cdcExpired)
                                    <span class="badge bg-danger ms-1" style="font-size:10px;">Expired</span>
                                @endif
                            </span>
                        @else
                            —
                        @endif
                    </div>
                </div>

                <div class="col-md-4 col-6">
                    <div class="field-label">BSID Number</div>
                    <div class="field-value {{ $application->bsid_number ? '' : 'empty' }}">
                        {{ $application->bsid_number ?: '—' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ── UPLOADED DOCUMENTS ── --}}
    <div class="detail-card">
        <div class="detail-card-header">
            <span><i class="bi bi-paperclip me-2"></i>Uploaded Documents</span>
            <a href="{{ route('seafarer.edit.step', ['application' => $application->id, 'step' => 3]) }}"
               class="edit-link no-print">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
        </div>
        <div class="detail-card-body">

            @php
                $docFields = \App\Models\StudentApplication::seafarerDocFields();
                $uploadedCount = collect($docFields)->filter(fn($info, $field) => $application->$field)->count();
                $totalDocs = count($docFields);
            @endphp

            <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                <div>
                    <span class="text-muted small">Documents uploaded:</span>
                    <strong class="ms-1">{{ $uploadedCount }} / {{ $totalDocs }}</strong>
                </div>
                <div class="progress flex-fill" style="height: 6px; border-radius: 4px;">
                    <div class="progress-bar bg-success"
                         style="width: {{ round($uploadedCount / $totalDocs * 100) }}%">
                    </div>
                </div>
                <span class="text-muted small">{{ round($uploadedCount / $totalDocs * 100) }}%</span>
            </div>

            <div class="row g-3">
                @foreach ($docFields as $field => $info)
                    @php $hasFile = (bool) $application->$field; @endphp
                    <div class="col-md-4 col-6">
                        <div class="doc-box {{ $hasFile ? 'uploaded' : 'missing' }}">
                            <div class="doc-icon">
                                @if ($hasFile)
                                    @php
                                        $ext = pathinfo($application->$field, PATHINFO_EXTENSION);
                                        $isPdf = strtolower($ext) === 'pdf';
                                    @endphp
                                    @if ($isPdf)
                                        <i class="bi bi-file-earmark-pdf text-danger"></i>
                                    @else
                                        <i class="bi bi-file-earmark-image text-success"></i>
                                    @endif
                                @else
                                    <i class="bi bi-file-earmark-x text-danger" style="opacity:.4;"></i>
                                @endif
                            </div>
                            <div class="doc-name">
                                {{ $info['label'] }}
                                @if ($info['required']) <span class="text-danger">*</span> @endif
                            </div>
                            @if ($info['note'])
                                <div class="doc-note">{{ $info['note'] }}</div>
                            @endif
                            @if ($hasFile)
                                <a href="{{ Storage::url($application->$field) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-outline-success py-1 px-3 no-print"
                                   style="font-size: 12px;">
                                    <i class="bi bi-eye me-1"></i> View
                                </a>
                                <span class="text-success small d-none d-print-block">Uploaded</span>
                            @else
                                <span class="text-danger small">Not uploaded</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>

    {{-- Declaration --}}

    <div class="detail-card">
        <div class="detail-card-header">
            <span><i class="bi bi-paperclip me-2"></i>Declaration</span>
            <a href="{{ route('seafarer.edit.step', ['application' => $application->id, 'step' => 4]) }}"
               class="edit-link no-print">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
        </div>
        <div class="detail-card-body">
                <div class="col-md-4 col-6">
                    <div class="field-label">I/We have read Terms and Conditions</div>
                    <div class="field-value {{ $application->terms_and_confitions ? '' : 'empty' }}">

                        @if($application->terms_and_confitions == 1)
                            <span class="badge badge-success" style="background: green">Yes</span>
                            @else
                            <span class="badge badge-danger" style="background: red">No</span>
                        @endif
                    </div>
                </div>
                <div class="col-md-4 col-6 mt-3">
                    <div class="field-label">I/We have read Privacy Policy</div>
                    <div class="field-value {{ $application->privacy_policy ? '' : 'empty' }}">

                        @if($application->privacy_policy == 1)
                            <span class="badge badge-success" style="background: green">Yes</span>
                            @else
                            <span class="badge badge-danger" style="background: red">No</span>
                        @endif
                    </div>
                </div>
                <div class="col-md-4 col-6 mt-3">
                    <div class="field-label">I/We have read Return Policy</div>
                    <div class="field-value {{ $application->return_policy ? '' : 'empty' }}">

                        @if($application->return_policy == 1)
                            <span class="badge badge-success" style="background: green">Yes</span>
                            @else
                            <span class="badge badge-danger" style="background: red">No</span>
                        @endif
                    </div>
                </div>

                 <div class="col-md-4 col-6 mt-3">
                    <div class="field-label">I/We have read Rules and Regulations</div>
                    <div class="field-value {{ $application->rules_and_regulations ? '' : 'empty' }}">

                        @if($application->rules_and_regulations == 1)
                            <span class="badge badge-success" style="background: green">Yes</span>
                            @else
                            <span class="badge badge-danger" style="background: red">No</span>
                        @endif
                    </div>
                </div>
        </div>
    </div>

</div>
</div>
</main>
@endsection

@section('js')
<script>
// Auto-dismiss success alert after 4s
setTimeout(function() {
    const alert = document.querySelector('.alert-success');
    if (alert) {
        const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
        bsAlert.close();
    }
}, 4000);
</script>
@endsection
