@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@include('pages.alumni.style')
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

<div class="al-page">

    {{-- Page header --}}
    <div class="al-page-header">
        <div>
            <h1 class="al-page-title">Alumni</h1>
            <p class="al-breadcrumb">
                <a href="{{ url('/') }}">Home</a> / Alumni
            </p>
        </div>
        <a href="{{ route('alumni.create') }}" class="al-btn al-btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Alumni
        </a>
    </div>

    {{-- Flash messages --}}
    @if (session('success'))
        <div class="al-alert al-alert-success">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="al-alert al-alert-danger">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Table card --}}
    <div class="al-card">
        @if ($alumniList->isEmpty())
            <div class="al-empty">
                <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                </svg>
                <h3>No alumni records yet</h3>
                <p>Click <strong>Add Alumni</strong> to get started.</p>
            </div>
        @else
            <table class="al-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Alumni</th>
                        <th>Testimonial</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($alumniList as $index => $alumni)
                        <tr>
                            <td>{{ $alumniList->firstItem() + $index }}</td>

                            <td>
                                <div class="al-person-cell">
                                    @if ($alumni->image)
                                        <img src="{{ $alumni->image_url }}"
                                             alt="{{ $alumni->name }}"
                                             class="al-avatar">
                                    @else
                                        <div class="al-avatar-placeholder">{{ $alumni->initials }}</div>
                                    @endif
                                    <div>
                                        <div class="al-person-name">{{ $alumni->name }}</div>
                                        <div class="al-person-course">{{ $alumni->course }}</div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="al-excerpt" title="{{ $alumni->text }}">
                                    {{ $alumni->text ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="al-order-pill">{{ $alumni->sort_order }}</span>
                            </td>

                            <td>
                                @if ($alumni->is_active)
                                    <span class="al-badge al-badge-active">
                                        <span class="al-badge-dot"></span> Active
                                    </span>
                                @else
                                    <span class="al-badge al-badge-inactive">
                                        <span class="al-badge-dot"></span> Inactive
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="al-actions">
                                    {{-- View --}}
                                    <a href="{{ route('alumni.show', $alumni) }}"
                                       class="al-btn-icon" title="View">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    {{-- Edit --}}
                                    <a href="{{ route('alumni.edit', $alumni) }}"
                                       class="al-btn-icon" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    {{-- Delete --}}
                                    <form action="{{ route('alumni.destroy', $alumni) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this alumni record?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="al-btn-icon danger" title="Delete">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

         <div class="mt-0">
         @if($alumniList->hasPages())
        <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap">

    <small class="text-muted">
        Showing {{ $alumniList->firstItem() }}–{{ $alumniList->lastItem() }} of {{ $alumniList->total() }}
    </small>

    <div class="d-flex justify-content-end  w-md-auto">
        {{ $alumniList->withQueryString()->links('pagination::bootstrap-5') }}
    </div>

</div>
        @endif

        {{--  {{ $courses->links() }}  --}}
    </div>

        @endif
    </div>

</div>
</div>
</main>
@endsection
