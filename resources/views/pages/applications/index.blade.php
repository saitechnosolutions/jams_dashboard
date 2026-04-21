@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')

<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 fw-bold">Student Applications</h4>
        <div>
             <a href="{{ url('/applications/export?' . http_build_query(request()->all())) }}"
   class="btn btn-success btn-sm">
   Export Excel
</a>

      <a href="{{ url('/applications/pdf?' . http_build_query(request()->all())) }}"
   class="btn btn-danger btn-sm">
   Export PDF
</a>
         <a href="/student-courses" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> New Application
        </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['label'=>'Total','key'=>'total','icon'=>'bi-people','color'=>'primary'],
            ['label'=>'Submitted','key'=>'submitted','icon'=>'bi-send','color'=>'info'],
            ['label'=>'Draft','key'=>'draft','icon'=>'bi-hourglass-split','color'=>'warning'],
            ['label'=>'Approved','key'=>'approved','icon'=>'bi-check-circle','color'=>'success'],
            ['label'=>'Rejected','key'=>'rejected','icon'=>'bi-x-circle','color'=>'danger'],
        ] as $s)
        <div class="col-6 col-md-4 col-lg">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center bg-{{ $s['color'] }}-subtle"
                         style="width:48px;height:48px;flex-shrink:0;">
                        <i class="bi {{ $s['icon'] }} text-{{ $s['color'] }} fs-5"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold lh-1">{{ $stats[$s['key']] }}</div>
                        <div class="text-muted small">{{ $s['label'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Filters --}}
    <form method="GET" class="mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control"
                           placeholder="Name, email, application no…"
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    @foreach(['draft','submitted','under_review','approved','rejected'] as $st)
                        <option value="{{ $st }}" {{ request('status')==$st?'selected':'' }}>
                            {{ ucfirst(str_replace('_',' ',$st)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <select name="course_id" class="form-select">
                    <option value="">All Courses</option>

                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" {{ request('course_id')==$course->id?'selected':'' }}>
                           {{ $course->name }}
                        </option>
                    @endforeach
                </select>
            </div>

             <div class="col-md-2">
                <select name="batch_id" class="form-select">
                    <option value="">Batches</option>
                    @foreach($batches as $batch)
                        <option value="{{ $batch->id }}" {{ request('batch_id')==$batch->id?'selected':'' }}>
                           {{ $batch->batch_name }}
                        </option>
                    @endforeach
                </select>
            </div>

              <div class="col-md-2">
                    <label class="block text-xs font-medium text-gray-600 mb-1">Applied From</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                           class="w-full rounded-lg border border-gray-300 bg-gray-50 py-2 px-3 text-sm focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500 transition">
                </div>

                {{-- Joined To --}}
                <div class="col-md-2">
                    <label class="block text-xs font-medium text-gray-600 mb-1">Applied To</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                           class="w-full rounded-lg border border-gray-300 bg-gray-50 py-2 px-3 text-sm focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500 transition">
                </div>

            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-secondary">Filter</button>
                @if(request()->hasAny(['search','status','course_id']))
                    <a href="{{ route('application.index') }}" class="btn btn-outline-secondary">Clear</a>
                @endif
            </div>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Applications
                <span class="text-muted fw-normal fs-6 ms-1">({{ $applications->total() }})</span>
            </span>
        </div>

        @if($applications->isEmpty())
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                <p class="text-muted">No applications found.</p>
                <a href="/application/create" class="btn btn-primary">New Application</a>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>App No.</th>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Course</th>
                        <th>Status</th>
                        <th>Applied</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($applications as $app)
                    <tr>
                        <td><code class="small">{{ $app->application_number ?? '-'}} <br> <span style="font-size:10px;color:green">Temp App No : {{ $app->temp_application_no }}</span></code></td>
                        <td class="fw-semibold">{{ $app->full_name }}</td>
                        <td class="text-muted small">{{ $app->email }}</td>
                        <td class="text-muted small">{{ $app->whatsapp_number }}</td>
                        <td class="small">{{ $app->course?->name ?? 'ID:'.$app->course_id }} <br> {{ $app->batch?->batch_name }}</td>
                        <td>
                            <span class="badge bg-{{ $app->status_badge }}-subtle
                                         text-{{ $app->status_badge }}
                                         border border-{{ $app->status_badge }}-subtle">
                                {{ ucfirst(str_replace('_',' ',$app->status)) }}
                            </span>
                        </td>
                        <td class="text-muted small">{{ $app->created_at->format('d M Y') }}</td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">

                                  @if($app->course?->course_category_id == 1)

                                     <a href="{{ route('application.show', $app) }}"
                                   class="btn btn-outline-secondary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                     @else
                                      <a href="/seafarer-applications/{{ $app->id }}"
                                   class="btn btn-outline-secondary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @endif

                                 @if($app->course?->course_category_id == 1)
                                    <a href="{{ route('application.edit', $app) }}"
                                   class="btn btn-outline-secondary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                     @else

                                      <a href="seafarer-applications/{{ $app->id }}/edit/1"
                                   class="btn btn-outline-secondary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                @endif


                                <button class="btn btn-outline-danger" title="Delete"
                                        onclick="confirmDelete('{{ route('application.destroy',$app) }}')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($applications->hasPages())
        <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">
                Showing {{ $applications->firstItem() }}–{{ $applications->lastItem() }} of {{ $applications->total() }}
            </small>
            {{ $applications->withQueryString()->links() }}
        </div>
        @endif
        @endif
    </div>
</div>

        </div>
    </main>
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

@push('scripts')
<script>
function confirmDelete(url) {
    document.getElementById('deleteForm').action = url;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
@endpush
@endsection
