@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')

<style>
    .card-header {
        background-color:antiquewhite;
    }


.profile-sidebar{
    background:#fff;
    border-radius:10px;
    box-shadow:0 3px 12px rgba(0,0,0,0.08);
    padding:25px;
}
.profile-img{
    width:110px;
    height:110px;
    border-radius:50%;
    object-fit:cover;
}
.profile-card{
    background:#fff;
    border-radius:10px;
    box-shadow:0 3px 12px rgba(0,0,0,0.08);
}
.label-title{
    font-weight:600;
    color:#b1050e;
}
</style>
    <!-- begin::App -->
    <div id="layout-wrapper">

        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-2">
                    <h6 class="card-header">Online Registration Students</h6>
                    <div class="card-body">
                        <div class="container mt-5">

<div class="row">

<!-- Left Profile -->
<div class="col-md-4">
<div class="profile-sidebar text-center position-fixed" style="width:370px">

<img src="{{ asset('storage/'.$application->passport_photo) }}" class="profile-img mb-3">

<h5>{{ $application->personal?->full_name }}</h5>
<p  style="color:red">Application ID : {{ $application->reference_no }}</p>
@php
$courses = [];

if($application->course_bsc_nautical == 1){
    $courses[] = 'BSC Nautical Science';
}

if($application->course_gp_rating == 1){
    $courses[] = 'GP Rating';
}

if($application->course_other == 1){
    $courses[] = 'Other';
}
@endphp

<p style="color:red">
Application Course : {{ implode(' | ', $courses) }}
</p>

<hr>

<p><strong>Status</strong><br>
<span class="badge bg-success">{{ $application->status }}</span>
</p>


<button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
  Add Payment Details
</button>

</div>
</div>

<!-- Right Details -->
<div class="col-md-8">

<div class="card profile-card mb-4">
<div class="card-header">
<h6 class="mb-0">Personal Information</h6>
</div>

<div class="card-body">

<div class="row mb-3">
<div class="col-md-6">
<span class="label-title">Full Name</span>
<p>{{ $application->personal?->full_name }}</p>
</div>

<div class="col-md-6">
<span class="label-title">Date of Birth</span>
<p>{{ $application->personal?->date_of_birth }}</p>
</div>
</div>

<div class="row mb-3">
<div class="col-md-6">
<span class="label-title">Email</span>
<p>{{ $application->personal?->candidate_email }}</p>
</div>

<div class="col-md-6">
<span class="label-title">Phone</span>
<p>{{ $application->personal?->candidate_mobile }}</p>
</div>

<div class="col-md-6">
<span class="label-title">Age</span>
<p>{{ $application->personal?->age_years }}</p>
</div>

<div class="col-md-6">
<span class="label-title">Gender</span>
<p>{{ $application->personal?->gender }}</p>
</div>

<div class="col-md-6">
<span class="label-title">Blood Group</span>
<p>{{ $application->personal?->blood_group }}</p>
</div>

<div class="col-md-6">
<span class="label-title">Mother Tongue</span>
<p>{{ $application->personal?->mother_tongue }}</p>
</div>

<div class="col-md-6">
<span class="label-title">Place Of birth</span>
<p>{{ $application->personal?->place_of_birth }}</p>
</div>

<div class="col-md-6">
<span class="label-title">Religion</span>
<p>{{ $application->personal?->religion }}</p>
</div>

<div class="col-md-6">
<span class="label-title">Community</span>
<p>{{ $application->personal?->community }}</p>
</div>

<div class="col-md-6">
<span class="label-title">Caste</span>
<p>{{ $application->personal?->caste }}</p>
</div>

</div>



<div class="row">
<div class="col-md-12">
<span class="label-title">Address</span>
<p>{{ $application->personal?->permanent_address }} {{ $application->personal?->pin_code }}</p>
</div>
</div>

</div>
</div>

<div class="card profile-card">
<div class="card-header">
<h6 class="mb-0">Family Details</h6>
</div>

<div class="card-body">

<div class="row mb-3">
<div class="col-md-6">
<span class="label-title">Father Guardian Name</span>
<p>{{ $application->personal?->father_guardian_name }}</p>
</div>

<div class="col-md-6">
<span class="label-title">Father Occupation</span>
<p>{{ $application->personal?->father_occupation }}</p>
</div>

<div class="col-md-6">
<span class="label-title">Father Mobile</span>
<p>{{ $application->personal?->father_mobile }}</p>
</div>

</div>

<div class="row">
<div class="col-md-6">
<span class="label-title">Mother Name</span>
<p>{{ $application->personal?->mother_name }}</p>
</div>

<div class="col-md-6">
<span class="label-title">Mother Occupation</span>
<p>{{ $application->personal?->mother_occupation }}</p>
</div>

<div class="col-md-6">
<span class="label-title">Is Indian Citizen?</span>
<p>{{ $application->personal?->is_indian_citizen == 1 ? 'Yes' : 'No' }}</p>
</div>

<div class="col-md-6">
<span class="label-title">Family Income Per Annum</span>
<p>{{ $application->personal?->family_income_per_annum}}</p>
</div>

<div class="col-md-6">
<span class="label-title">Family Income Per Annum</span>
<p>{{ $application->personal?->family_income_per_annum}}</p>
</div>

</div>

</div>
</div>


<div class="card profile-card">
<div class="card-header">
<h6 class="mb-0">Education Details</h6>
</div>

<div class="card-body">

<div class="row mb-3">
<div class="col-md-6">
<span class="label-title">Education Qualification</span>
<p>{{ $application->education?->education_qualification }}</p>
</div>

<div class="col-md-6">
<span class="label-title">School College Name</span>
<p>{{ $application->education?->school_college_name }}</p>
</div>
</div>

<div class="row">
<div class="col-md-6">
<span class="label-title">Board University Name</span>
<p>{{ $application->education?->board_university_name }}</p>
</div>

</div>

</div>
</div>

<div class="card profile-card">
<div class="card-header">
<h6 class="mb-0">Academic Marks</h6>
</div>

<div class="card-body">

<div class="row mb-3">
    <div class="col-md-12">
        <table class="table table-bordered table-primary">
            <thead class="table-danger">
                <tr>
                    <th>Qualification</th>
                    <th>% in English</th>
                    <th>Total %</th>
                    <th>EMS % (10th)</th>
                    <th>PCM % (12th)</th>
                </tr>
            </thead>
            <tbody>
                @if($application->marks)
                    @foreach ($application->marks as $marks)
                    <tr>
                        <th>{{ $marks->qualification_level ?? "-" }}</th>
                        <td>{{ $marks->english_percentage ?? "-" }}</td>
                        <td>{{ $marks->total_percentage ?? "-" }}</td>
                        <td>{{ $marks->ems_percentage ?? "-" }}</td>
                        <td>{{ $marks->pcm_percentage ?? "-" }}</td>
                </tr>
                    @endforeach
                @endif


            </tbody>

        </table>
    </div>

</div>



</div>
</div>

<div class="card profile-card">
<div class="card-header">
<h6 class="mb-0">Document Details</h6>
</div>

<div class="card-body">

<div class="row mb-3">


    <div class="col-md-12">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Document Name</th>
                    <th>Is Uploaded</th>
                    <th>Download / Upload</th>
                </tr>
            </thead>
            <tbody>
              @if($documents)
    @foreach ($documents as $document)

        @php
            $uploadedDoc = $application->documents
                ->where('document_type', $document->document_name)
                ->first();
        @endphp

        <tr>
            <td>{{ $document->document_name }}</td>

            <td>
                @if($uploadedDoc)
                    <span class="text-success">Uploaded</span>
                @else
                    <span class="text-danger">Not Uploaded</span>
                @endif
            </td>

            <td>
                @if($uploadedDoc)
                    <a href="{{ asset('storage/'.$uploadedDoc->file_path) }}" target="_blank">
                        View
                    </a>
                @else
                    <input type="file" class="form-control">
                @endif
            </td>
        </tr>

    @endforeach
@endif

            </tbody>
        </table>
    </div>


</div>



</div>
</div>


<div class="card profile-card">
<div class="card-header">
<h6 class="mb-0">Student Payment Details</h6>
</div>

<div class="card-body">

<div class="row mb-3">


    <div class="col-md-12">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Payment Date</th>
                    <th>Paid Amount</th>
                    <th>Download Documnent</th>
                </tr>
            </thead>
            <tbody>
              @if($application->payments)
    @foreach ($application->payments as $payments)

                <tr>
                    <td>{{ $payments->paid_date ?? null }}</td>
                    <td>{{ $payments->paid_amount ?? null }}</td>
                    <td><a href="{{ $payments->document_path ?? null }}" download>Download</a></td>
                </tr>

    @endforeach
@endif

            </tbody>
        </table>
    </div>


</div>



</div>
</div>

</div>

</div>

</div>
                    </div>
                </div>
            </div>

        </div>

        </div>



<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasExampleLabel">Payment Details</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <form method="post" action="{{ route('payment-store') }}" enctype="multipart/form-data">
    @csrf
  <div class="offcanvas-body">

    <div class="form-group">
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
    </main>

@endsection

@section('js')




    <script src="assets/libs/apexcharts/apexcharts.min.js"></script>

    <script src="assets/js/dashboard/academy.init.js"></script>



    <!-- App js -->
    <script type="module" src="assets/js/app.js"></script>


@endsection
