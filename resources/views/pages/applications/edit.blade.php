@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')
<div class="container-fluid px-4">

    @php
        $stepLabels = [
            1=>'Program Details', 2=>'Personal & Contact', 3=>'Family & Address',
            4=>'Education (10th & 12th)', 5=>'Higher Education',
            6=>'Upload Documents', 7=>'Declaration'
        ];
        $nextLabels = [
            1=>'Personal & Contact', 2=>'Family & Address', 3=>'Education Details',
            4=>'Higher Education', 5=>'Upload Documents', 6=>'Declaration', 7=>'Submit'
        ];
        $currentStep = $step;
    @endphp

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0 fw-bold">
                Application: <code class="fs-5">{{ $application->application_number }}</code>
            </h4>
            <p class="text-muted mb-0 small">
                Step {{ $step }} of 7 — {{ $stepLabels[$step] ?? '' }}
            </p>
        </div>
        <div class="d-flex gap-2">
            @if($step > 1)
                <a href="{{ route('application.edit', [$application, 'step' => $step - 1]) }}"
                   class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Previous
                </a>
            @endif
            <a href="{{ route('application.show', $application) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-eye me-1"></i> View
            </a>
        </div>
    </div>

    @include('pages.applications.wizard')

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form method="POST"
          action="{{ route('application.update', $application) }}"
          enctype="multipart/form-data">
        @csrf @method('PUT')
        <input type="hidden" name="current_step" value="{{ $step }}">

        @includeWhen($step == 1, 'pages.applications.step1', ['courses'=>$courses,'batches'=>$batches ?? null,'app'=>$application,  'courseId' => $application->course_id, 'batchid' => $batch?->id, 'batchDetails' => $batch, 'duration' => $duration])
        @includeWhen($step == 2, 'pages.applications.step2', ['app'=>$application])
        @includeWhen($step == 3, 'pages.applications.step3', ['app'=>$application])
        @includeWhen($step == 4, 'pages.applications.step4', ['app'=>$application])
        @includeWhen($step == 5, 'pages.applications.step5', ['app'=>$application])
        @includeWhen($step == 6, 'pages.applications.step6', ['app'=>$application])
        @includeWhen($step == 7, 'pages.applications.step7', ['app'=>$application])

        <div class="d-flex justify-content-between mt-4 pb-4">
            <div>
                @if($step > 1)
                    <a href="{{ route('application.edit', [$application, 'step' => $step-1]) }}"
                       class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Previous
                    </a>
                @endif
            </div>
            <button type="submit" class="btn btn-primary px-5">
                @if($step < 7)
                    Next: {{ $nextLabels[$step] }} <i class="bi bi-arrow-right ms-1"></i>
                @else
                    <i class="bi bi-send me-1"></i> Submit Application
                @endif
            </button>
        </div>
    </form>

</div>
</div>
</main>
@endsection

@section('js')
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


});


</script>
@endsection
