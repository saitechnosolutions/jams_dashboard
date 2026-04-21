@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
<style>
    .pagination {
    margin: 0;
}

.page-link {
    padding: 6px 12px;
}

.card-footer {
    gap: 10px;
}

@media (max-width: 768px) {
    .card-footer {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>
@section('content')

    <!-- begin::App -->
    <div id="layout-wrapper">

       <div class="container-fluid py-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="h4 mb-0 fw-bold">📚 Courses</h2>
        <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">
            + Add New Course
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover table-bordered align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Course Name</th>
                        <th>Duration</th>
                        <th>E-Brochure</th>
                        <th class="text-center">Batches</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($courses as $course)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <strong>{{ $course->name }}</strong>
                            <div class="text-muted small">{{ Str::limit($course->short_description, 80) }}</div>
                        </td>
                        <td>{{ $course->duration ?? '–' }}</td>
                        <td>
                            @if($course->ebrochure_path)
                                <a href="{{ $course->ebrochure_url }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                    📄 PDF
                                </a>
                            @else
                                <span class="text-muted">–</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge bg-secondary">{{ $course->batches_count }}</span>
                        </td>
                        <td class="text-center">
                            @if($course->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.courses.show', $course) }}" class="btn btn-sm btn-outline-info" title="View">👁</a>
                            <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-sm btn-outline-warning" title="Edit">✏️</a>
                            <form action="{{ route('admin.courses.destroy', $course) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Delete this course?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Delete">🗑</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No courses found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-0">
         @if($courses->hasPages())
        <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap">

    <small class="text-muted">
        Showing {{ $courses->firstItem() }}–{{ $courses->lastItem() }} of {{ $courses->total() }}
    </small>

    <div class="d-flex justify-content-end  w-md-auto">
        {{ $courses->withQueryString()->links('pagination::bootstrap-5') }}
    </div>

</div>
        @endif

        {{--  {{ $courses->links() }}  --}}
    </div>

</div>

        </div>
    </main>

@endsection

