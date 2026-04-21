@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Batch')
@include('pages.batches.style')
@section('content')

{{-- Page Header --}}
<div class="page-header">
    <div>
        <h1>Batches</h1>
        <p>Manage all training batches and their course assignments.</p>
    </div>
    <a href="{{ route('batches.create') }}" class="btn btn-primary">
        ＋ New Batch
    </a>
</div>

{{-- Flash Messages --}}
@if(session('success'))
    <div class="alert alert-success">✓ {{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">✗ {{ session('error') }}</div>
@endif

{{-- Filter Bar --}}
<form method="GET" action="{{ route('batches.index') }}" class="filter-bar">
    <input
        type="text"
        name="search"
        class="form-control"
        placeholder="Search batch name, ID or course…"
        value="{{ request('search') }}"
    />
    <select name="status" class="form-select">
        <option value="">All Statuses</option>
        <option value="Active"   @selected(request('status') === 'Active')>Active</option>
        <option value="Inactive" @selected(request('status') === 'Inactive')>Inactive</option>
    </select>
    <button type="submit" class="btn btn-primary">Filter</button>
    @if(request()->hasAny(['search','status']))
        <a href="{{ route('batches.index') }}" class="btn btn-outline">Clear</a>
    @endif
</form>

{{-- Table --}}
<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    {{--  <th>Batch ID</th>  --}}
                    <th>Batch Name</th>
                    <th>Course</th>
                    <th>Batch Count</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($batches as $index => $batch)
                    <tr>
                        <td style="color:var(--muted); font-size:.82rem;">
                            {{ $batches->firstItem() + $index }}
                        </td>
                        {{--  <td>
                            <code style="font-family:'DM Mono',monospace; font-size:.82rem; color:var(--accent);">
                                {{ $batch->batch_id }}
                            </code>
                        </td>  --}}
                        <td style="font-weight:500;">{{ $batch->batch_name }}</td>
                        <td>{{ $batch->course->name ?? '—' }}</td>
                        <td>{{ $batch->per_batch_count ?? '—' }}</td>
                        <td>{{ $batch->batch_start_date->format('d-m-Y') ?? null }}</td>
                        <td>{{ $batch->batch_end_date->format('d-m-Y') ?? null }}</td>
                        <td>
                            @if($batch->status === 'Active')
                                <span class="badge badge-active">Active</span>
                            @else
                                <span class="badge badge-inactive">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-group" style="justify-content:flex-end;">
                                <a href="{{ route('batches.show', $batch) }}"
                                   class="btn btn-outline btn-sm" title="View">👁</a>
                                <a href="{{ route('batches.edit', $batch) }}"
                                   class="btn btn-outline btn-sm" title="Edit">✏️</a>
                                <form action="{{ route('batches.destroy', $batch) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this batch?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete">🗑</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="icon">📭</div>
                                <h3>No batches found</h3>
                                <p>Try adjusting your filters or create a new batch.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
@if($batches->hasPages())
   <div class="mt-0">
         @if($batches->hasPages())
        <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap">

    <small class="text-muted">
        Showing {{ $batches->firstItem() }}–{{ $batches->lastItem() }} of {{ $batches->total() }}
    </small>

    <div class="d-flex justify-content-end  w-md-auto">
        {{ $batches->withQueryString()->links('pagination::bootstrap-5') }}
    </div>

</div>
        @endif

        {{--  {{ $courses->links() }}  --}}
    </div>
@endif
</div>
</main>

@endsection
