@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')

<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0 fw-bold">New Student Application</h4>
            <p class="text-muted mb-0 small">Step {{ $currentStep ?? 1 }} of 7</p>
        </div>
        <a href="" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    @php $currentStep = 1; @endphp

    @include('pages.applications.wizard')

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

    <form method="POST" action="{{ route('application.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="current_step" value="1">

        @include('pages.applications.step1', ['courses' => $courses, 'batches' => $batches ?? null, 'courseId' => $courseId, 'batchid' => $batch?->id, 'courseDuration' => $course->duration])

        <div class="d-flex justify-content-end mt-4">
            <button type="submit" class="btn btn-primary px-5">
                Next: Personal Details <i class="bi bi-arrow-right ms-1"></i>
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
