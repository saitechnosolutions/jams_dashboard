@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')

    <!-- begin::App -->
    <div id="layout-wrapper">
        <div class="container-fluid py-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="h4 mb-0 fw-bold">📘 {{ $course->name }}</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-warning">✏️ Edit</a>
            <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary">← Back</a>
        </div>
    </div>

    {{-- Core Info --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white fw-bold">Course Information</div>
        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3">Course Name</dt>
                <dd class="col-sm-9">{{ $course->name }}</dd>

                <dt class="col-sm-3">Short Description</dt>
                <dd class="col-sm-9">{{ $course->short_description }}</dd>

                <dt class="col-sm-3">Duration</dt>
                <dd class="col-sm-9">{{ $course->duration ?? '–' }}</dd>

                <dt class="col-sm-3">E-Brochure</dt>
                <dd class="col-sm-9">
                    @if($course->ebrochure_path)
                        <a href="{{ $course->ebrochure_url }}" target="_blank" class="btn btn-sm btn-outline-danger">📄 Download PDF</a>
                    @else
                        <span class="text-muted">Not uploaded</span>
                    @endif
                </dd>

                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9">
                    <span class="badge {{ $course->is_active ? 'bg-success' : 'bg-secondary' }}">
                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </dd>
            </dl>
        </div>
    </div>

    {{-- Next Batch --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-success text-white fw-bold">📅 Next Batch Details</div>
        <div class="card-body">
            @if($course->batches->isEmpty())
                <p class="text-muted mb-0">No batch details added.</p>
            @else
            <table class="table table-sm table-bordered mb-0">
                <thead class="table-light"><tr><th>Label</th><th>Value</th></tr></thead>
                <tbody>
                    @foreach($course->batches as $batch)
                    <tr><td>{{ $batch->label }}</td><td>{{ $batch->value }}</td></tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>

    {{-- Eligibility --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-warning text-dark fw-bold">🎓 Eligibility Criteria</div>
        <div class="card-body">
            @if($course->eligibilities->isEmpty())
                <p class="text-muted mb-0">No eligibility criteria added.</p>
            @else
            @foreach($course->eligibilities as $item)
                <div class="mb-3">
                    <h6 class="fw-bold text-primary">{{ $item->category }}</h6>
                    <p class="mb-0">{{ $item->description }}</p>
                </div>
                @unless($loop->last) <hr> @endunless
            @endforeach
            @endif
        </div>
    </div>

    {{-- Fees --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-info text-white fw-bold">💰 Fees Structure</div>
        <div class="card-body">
            @if($course->fees->isEmpty())
                <p class="text-muted mb-0">No fees structure added.</p>
            @else
            <table class="table table-sm table-bordered mb-0">
                <thead class="table-light">
                    <tr><th>Item</th><th>Year I</th><th>Year II</th><th>Year III</th><th>Note</th></tr>
                </thead>
                <tbody>
                    @foreach($course->fees as $fee)
                    <tr>
                        <td>{{ $fee->fee_label }}</td>
                        <td>₹{{ number_format($fee->year_1_amount) }}</td>
                        <td>₹{{ number_format($fee->year_2_amount) }}</td>
                        <td>₹{{ number_format($fee->year_3_amount) }}</td>
                        <td>{{ $fee->fee_note ?? '–' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>

    {{-- Area of Study --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-secondary text-white fw-bold">📖 Area of Study</div>
        <div class="card-body">
            @if($course->studyAreas->isEmpty())
                <p class="text-muted mb-0">No study areas added.</p>
            @else
            <ul class="list-group list-group-flush">
                @foreach($course->studyAreas as $area)
                <li class="list-group-item">
                    <strong>{{ $area->title }}</strong>
                    @if($area->description) <p class="mb-0 text-muted small">{{ $area->description }}</p> @endif
                </li>
                @endforeach
            </ul>
            @endif
        </div>
    </div>

    {{-- Laboratories --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-dark text-white fw-bold">🔬 Laboratories</div>
        <div class="card-body">
            @if($course->laboratories->isEmpty())
                <p class="text-muted mb-0">No laboratories added.</p>
            @else
            <ul class="list-group list-group-flush">
                @foreach($course->laboratories as $lab)
                <li class="list-group-item">
                    <strong>{{ $lab->name }}</strong>
                    @if($lab->description) <p class="mb-0 text-muted small">{{ $lab->description }}</p> @endif
                </li>
                @endforeach
            </ul>
            @endif
        </div>
    </div>

    {{-- Documents --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-danger text-white fw-bold">📋 Documents Needed</div>
        <div class="card-body">
            @if($course->documents->isEmpty())
                <p class="text-muted mb-0">No documents added.</p>
            @else
            <table class="table table-sm table-bordered mb-0">
                <thead class="table-light">
                    <tr><th>Document</th><th>Mandatory</th><th>Note</th></tr>
                </thead>
                <tbody>
                    @foreach($course->documents as $doc)
                    <tr>
                        <td>{{ $doc->document_name }}</td>
                        <td>
                            <span class="badge {{ $doc->is_mandatory ? 'bg-danger' : 'bg-secondary' }}">
                                {{ $doc->is_mandatory ? 'Yes' : 'No' }}
                            </span>
                        </td>
                        <td>{{ $doc->note ?? '–' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>

</div>
    </main>

@endsection

@section('js')
    <script src="assets/libs/apexcharts/apexcharts.min.js"></script>

    <script src="assets/js/dashboard/academy.init.js"></script>

    <!-- App js -->
    <script type="module" src="assets/js/app.js"></script>

@endsection
