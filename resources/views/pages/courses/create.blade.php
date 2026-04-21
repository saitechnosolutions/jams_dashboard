@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')

    <!-- begin::App -->
    <div id="layout-wrapper">

        <div class="container-fluid py-4">

            <div class="d-flex align-items-center justify-content-between mb-4">
                <h2 class="h4 mb-0 fw-bold">➕ Add New Course</h2>
                <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary">← Back</a>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @include('pages.courses._form', [
                'action'          => route('admin.courses.store'),
                'method'          => 'POST',
                'course'          => new \App\Models\Course(),
                'course_category' => new \App\Models\CourseCategory(),
            ])

        </div>

    </div>
    </div>
</main>

@endsection

@section('js')
    <script src="assets/libs/apexcharts/apexcharts.min.js"></script>
    <script src="assets/js/dashboard/academy.init.js"></script>
    <script type="module" src="assets/js/app.js"></script>
@endsection
