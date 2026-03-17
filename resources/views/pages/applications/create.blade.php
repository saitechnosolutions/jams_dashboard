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

        @include('pages.applications.step1', ['courses' => $courses, 'batches' => $batches ?? null, 'courseId' => $courseId])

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
