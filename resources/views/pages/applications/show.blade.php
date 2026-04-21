@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')
<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0 fw-bold">Application Details</h4>
            <code class="text-muted">{{ $application->application_number }}</code>
        </div>
        <div class="d-flex gap-2 align-items-center flex-wrap">


           @if($roleName == 'super admin' || $roleName == 'admin')
            <form method="POST"
                  action="{{ route('application.status', $application) }}"
                  class="d-flex gap-2 align-items-center">
                @csrf @method('PATCH')
                <select name="status" class="form-select form-select-sm" style="width:160px;" @if($application->status == 'approved') disabled @endif>
                    @foreach(['draft','submitted','under_review','approved','rejected'] as $st)
                        <option value="{{ $st }}" {{ $application->status == $st ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_',' ',$st)) }}
                        </option>
                    @endforeach
                </select>
                @if($application->status != 'approved')
                    <button type="submit" class="btn btn-sm btn-outline-primary">Update</button>
                @endif

            </form>
            @endif

            <a href="{{ route('application.edit', [$application, 'step' => 1]) }}"
               class="btn btn-primary btn-sm">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
             @if($roleName == 'super admin' || $roleName == 'admin')
            <button class="btn btn-success btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
  Add Payment
</button>
 <button onclick="confirmDelete('{{ route('application.destroy',$application) }}')"
                    class="btn btn-outline-danger btn-sm">
                <i class="bi bi-trash me-1"></i> Delete
            </button>
@endif

            <a href="{{ route('application.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- LEFT --}}
        <div class="col-lg-8">

            {{-- Program --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-2 d-flex align-items-center gap-2">
                    <i class="bi bi-mortarboard text-primary"></i>
                    <h6 class="mb-0 fw-semibold">Program Details</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach([
                            ['Course','course.name','ID: '.$application->course_id],

                        ] as [$lbl,$key,$fallback])
                        <div class="col-md-3">
                            <div class="small text-muted">{{ $lbl }}</div>
                            <div class="fw-semibold">
                                @php
                                    if(str_contains($key,'.')) {
                                        [$rel,$prop] = explode('.',$key,2);
                                        echo $application->$rel?->$prop ?? $fallback;
                                    } else {
                                        echo $application->$key ?? $fallback;
                                    }
                                @endphp
                            </div>
                        </div>
                        @endforeach

                        <div class="col-md-3">
                            <div class="small text-muted">Course Fees</div>
                            <div class="fw-semibold">

                                @if ($application?->batch?->batch_type == 'sponsored_course')
                                    {{ $application?->course?->sponsored_fees }} <span style="font-size:10px">@if ($application->course->course_category_id == 1) (Sponsored) @endif </span>
                                    @else
                                    {{ $application?->course?->non_sponsored_fees }} <span style="font-size:10px">@if ($application->course->course_category_id == 1) (Non Sponsored) @endif </span>
                                @endif

                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="small text-muted">Admission Fees</div>
                            <div class="fw-semibold">
                                1000.00
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Personal --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-2 d-flex align-items-center gap-2">
                    <i class="bi bi-person text-primary"></i>
                    <h6 class="mb-0 fw-semibold">Personal Details</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach([
                            ['Full Name','full_name'],['DOB','date_of_birth'],
                            ['Gender','gender'],['Region','region'],
                            ['Place of Birth','place_of_birth'],['Community','community'],['Caste','caste'],
                        ] as [$lbl,$key])
                        <div class="col-md-4">
                            <div class="small text-muted">{{ $lbl }}</div>
                            <div class="fw-semibold">
                                {{ $key === 'date_of_birth' && $application->$key
                                    ? $application->$key->format('d M Y')
                                    : (ucfirst($application->$key) ?: '—') }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Contact --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-2 d-flex align-items-center gap-2">
                    <i class="bi bi-telephone text-primary"></i>
                    <h6 class="mb-0 fw-semibold">Contact & Identity</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach([
                            ['WhatsApp','whatsapp_number'],['Phone','phone_number'],['Email','email'],
                            ['Citizen of India','is_indian_citizen'],['Aadhar No.','aadhar_number'],
                            ['Passport No.','passport_number'],['INDOS No.','indos_number'],
                        ] as [$lbl,$key])
                        <div class="col-md-4">
                            <div class="small text-muted">{{ $lbl }}</div>
                            <div class="fw-semibold">
                                @if($key === 'is_indian_citizen')
                                    {{ $application->$key ? 'Yes' : 'No' }}
                                @else
                                    {{ $application->$key ?: '—' }}
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Family --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-2 d-flex align-items-center gap-2">
                    <i class="bi bi-people text-primary"></i>
                    <h6 class="mb-0 fw-semibold">Family & Address</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach([
                            ["Father's Name",'father_first_name'],["Father's Mobile",'father_mobile'],
                            ["Mother's Name",'mother_name'],["Mother's Mobile",'mother_mobile'],
                            ['Annual Income','annual_income'],['Referred Through','referred_through'],
                        ] as [$lbl,$key])
                        <div class="col-md-4">
                            <div class="small text-muted">{{ $lbl }}</div>
                            <div class="fw-semibold">{{ $application->$key ?: '—' }}</div>
                        </div>
                        @endforeach
                        <div class="col-12">
                            <div class="small text-muted">Present Address</div>
                            <div class="fw-semibold">{{ $application->present_address ?: '—' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Education: 10th --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-2 d-flex align-items-center gap-2">
                    <i class="bi bi-book text-primary"></i>
                    <h6 class="mb-0 fw-semibold">Education Details</h6>
                </div>
                <div class="card-body">
                    <p class="fw-semibold text-muted small text-uppercase mb-2" style="letter-spacing:.5px;">10th Standard</p>
                    <div class="row g-2 mb-3">
                        @foreach([
                            ['School','tenth_school_name'],['Board','tenth_board'],['Year','tenth_year_of_passing'],
                            ['Total Marks','tenth_total_mark'],['Obtained','tenth_obtained_mark'],['%','tenth_percentage'],
                            ['Eng Total','tenth_english_total'],['Eng Obtained','tenth_english_obtained'],['Eng %','tenth_english_percentage'],
                        ] as [$lbl,$key])
                        <div class="col-md-4 col-6">
                            <div class="small text-muted">{{ $lbl }}</div>
                            <div class="fw-semibold">{{ $application->$key ?: '—' }}{{ str_contains($lbl,'%') && $application->$key ? '%' : '' }}</div>
                        </div>
                        @endforeach
                    </div>

                    @if($application->has_passed_12th)
                    <hr>
                    <p class="fw-semibold text-muted small text-uppercase mb-2" style="letter-spacing:.5px;">12th Standard</p>
                    <div class="row g-2">
                        @foreach([
                            ['School','twelfth_school_name'],['Board','twelfth_board'],['Year','twelfth_year_of_passing'],
                            ['Total (P+C+M)','twelfth_total_mark'],['Physics','twelfth_physics'],
                            ['Chemistry','twelfth_chemistry'],['Maths','twelfth_maths'],['%','twelfth_percentage'],
                            ['Eng Total','twelfth_english_total'],['Eng Obtained','twelfth_english_obtained'],['Eng %','twelfth_english_percentage'],
                        ] as [$lbl,$key])
                        <div class="col-md-4 col-6">
                            <div class="small text-muted">{{ $lbl }}</div>
                            <div class="fw-semibold">{{ $application->$key ?: '—' }}{{ str_contains($lbl,'%') && $application->$key ? '%' : '' }}</div>
                        </div>
                        @endforeach
                    </div>
                    @endif

                     @if($application->degree_college_qualification)
                    <hr>
                    <p class="fw-semibold text-muted small text-uppercase mb-2" style="letter-spacing:.5px;">Degree</p>
                    <div class="row g-2">
                        @foreach([
                            ['Degree','degree_college_qualification'],['College / Instituition','degree_college_institution'],
                            ['Department Name','degree_department_name'],['Board','degree_college_board'],
                            ['Year','degree_college_year_of_passing']
                        ] as [$lbl,$key])
                        <div class="col-md-4 col-6">
                            <div class="small text-muted">{{ $lbl }}</div>
                            <div class="fw-semibold">{{ $application->$key ?: '—' }}{{ str_contains($lbl,'%') && $application->$key ? '%' : '' }}</div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>

        </div>

        {{-- RIGHT --}}
        <div class="col-lg-4">

            {{-- Status Card --}}
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center py-4">
                    <span class="badge bg-{{ $application->status_badge }}-subtle
                                 text-{{ $application->status_badge }}
                                 border border-{{ $application->status_badge }}-subtle
                                 fs-6 px-3 py-2">
                        {{ ucfirst(str_replace('_',' ',$application->status)) }}
                    </span>
                    <div class="text-muted small mt-2">Application Status</div>
                    <hr>
                    <div class="small text-muted">
                        <div>Submitted: {{ $application->created_at->format('d M Y, h:i A') }}</div>
                        <div>Updated: {{ $application->updated_at->format('d M Y, h:i A') }}</div>
                    </div>
                </div>
            </div>

            {{-- Documents --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-2 d-flex align-items-center gap-2">
                    <i class="bi bi-paperclip text-primary"></i>
                    <h6 class="mb-0 fw-semibold">Documents</h6>
                </div>
                <ul class="list-group list-group-flush">
                    @php
                        $docs = [
                            'doc_passport_photo'       => 'Passport Photo',
                            'doc_tenth_marksheet'      => '10th Mark Sheet',
                            'doc_twelfth_marksheet'    => '12th Mark Sheet',
                            'doc_degree_certificate'   => 'Degree Certificate',
                            'doc_tc_migration'         => 'TC / Migration',
                            'doc_community_certificate'=> 'Community Certificate',
                            'doc_birth_certificate'    => 'Birth Certificate',
                            'doc_medical_fitness'      => 'Medical Fitness',
                            'doc_passport'      => 'Passport',
                            'doc_signature'      => 'Signature',
                            'doc_imect_rank_card'      => 'IMECT Rank Card',
                            'doc_degree_overall_marksheet_and_certificate'      => 'Degree Overall Marksheet and Certificate',
                            'doc_iti_overall_marksheet_and_certificate'      => 'ITI Overall Marksheet and Certificate',
                            'doc_iti_overall_marksheet_and_certificate'      => 'ITI Overall Marksheet and Certificate'
                        ];
                    @endphp
                    @foreach($docs as $field => $label)
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                        <span class="small">{{ $label }}</span>
                        @if($application->$field)
                            <a href="{{ asset('storage/'.$application->$field) }}"
                               target="_blank"
                               class="badge bg-success-subtle text-success border border-success-subtle text-decoration-none">
                                <i class="bi bi-eye me-1"></i>View
                            </a>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border">Not uploaded</span>
                        @endif
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- Declarations --}}
            <div class="card shadow-sm">
                <div class="card-header bg-white py-2 d-flex align-items-center gap-2">
                    <i class="bi bi-pen text-primary"></i>
                    <h6 class="mb-0 fw-semibold">Declarations</h6>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between py-2">
                        <span class="small">Student Declaration</span>
                        <i class="bi {{ $application->student_declaration ? 'bi-check-circle-fill text-success' : 'bi-x-circle text-danger' }}"></i>
                    </li>
                    <li class="list-group-item d-flex justify-content-between py-2">
                        <span class="small">Parent/Guardian Declaration</span>
                        <i class="bi {{ $application->parent_declaration ? 'bi-check-circle-fill text-success' : 'bi-x-circle text-danger' }}"></i>
                    </li>
                    <li class="list-group-item d-flex justify-content-between py-2">
                        <span class="small">Terms & Conditions</span>
                        <i class="bi {{ $application->terms_and_confitions ? 'bi-check-circle-fill text-success' : 'bi-x-circle text-danger' }}"></i>
                    </li>
                    <li class="list-group-item d-flex justify-content-between py-2">
                        <span class="small">Privacy Policy</span>
                        <i class="bi {{ $application->privacy_policy ? 'bi-check-circle-fill text-success' : 'bi-x-circle text-danger' }}"></i>
                    </li>
                    <li class="list-group-item d-flex justify-content-between py-2">
                        <span class="small">Return Policy</span>
                        <i class="bi {{ $application->return_policy ? 'bi-check-circle-fill text-success' : 'bi-x-circle text-danger' }}"></i>
                    </li>
                </ul>
            </div>

            {{--  Payment History  --}}

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-2 d-flex align-items-center gap-2">
                    <i class="bi bi-paperclip text-primary"></i>
                    <h6 class="mb-0 fw-semibold">Payment History</h6>
                </div>
                <ul class="list-group list-group-flush">

                    @if ($application->paymentHistory)
                        @foreach ($application->paymentHistory as $history)
                             <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                                    <span class="small">{{ $history->paid_amount }} - {{ $history->paid_date }}</span>
                                    <a href="{{ asset('storage/'.$history->document_path) }}"
                                        target="_blank"
                                        class="badge bg-success-subtle text-success border border-success-subtle text-decoration-none">
                                            <i class="bi bi-eye me-1"></i>View
                                        </a>
                                </li>
                        @endforeach
                    @endif

                </ul>
            </div>

        </div>
    </div>
</div>

{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Delete Application</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-muted pt-0">
                This will permanently delete the application and all uploaded documents.
            </div>
            <div class="modal-footer border-0">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
</main>

<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasExampleLabel">Payment Details</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <form method="post" action="{{ route('payment-store') }}" enctype="multipart/form-data">
    @csrf
  <div class="offcanvas-body">

    <div class="form-group">
        <label class="form-label">Payment Date</label>
        <input type="date" class="form-control" name="payment_date">
    </div>

    <div class="form-group mt-2">
        <label class="form-label">Payment Amount</label>
        <input type="number" class="form-control" name="paid_amount">
    </div>

    <div class="form-group mt-2">
        <label class="form-label">Document Attachment</label>
        <input type="file" class="form-control" name="document_attachment">
    </div>

    <div class="form-group mt-2">
        <input type="hidden" class="form-control" name="application_id" value="{{ $application->id }}">
    </div>

    <div class="form-group mt-2">
        <button type="submit" class="btn btn-primary btn-block">Submit</button>
    </div>

  </div>
  </form>
</div>

@push('scripts')
<script>
function confirmDelete(url) {
    document.getElementById('deleteForm').action = url;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
@endpush
@endsection
