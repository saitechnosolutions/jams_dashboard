@extends('partials.layouts.master')

@section('title', $batch->batch_name)
@include('pages.batches.style')
@section('content')

{{-- Page Header --}}
<div class="page-header">
    <div>
        <h1>{{ $batch->batch_name }}</h1>
        <p style="font-family:'DM Mono',monospace; font-size:.82rem; color:var(--accent);">{{ $batch->batch_id }}</p>
    </div>
    <div style="display:flex; gap:.6rem;">
        <a href="{{ route('batches.edit', $batch) }}" class="btn btn-primary">✏️ Edit</a>
        <form action="{{ route('batches.destroy', $batch) }}"
              method="POST"
              onsubmit="return confirm('Are you sure you want to delete this batch?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger">🗑 Delete</button>
        </form>
        <a href="{{ route('batches.index') }}" class="btn btn-outline">← Back</a>
    </div>
</div>

{{-- Flash --}}
@if(session('success'))
    <div class="alert alert-success">✓ {{ session('success') }}</div>
@endif

{{-- Detail Card --}}
<div class="card">
    <div class="card-body">

        {{-- Status banner --}}
        <div style="margin-bottom:1.5rem;">
            @if($batch->status === 'Active')
                <span class="badge badge-active" style="font-size:.85rem; padding:.4rem 1rem;">Active</span>
            @else
                <span class="badge badge-inactive" style="font-size:.85rem; padding:.4rem 1rem;">Inactive</span>
            @endif
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <label>Batch Name</label>
                <p>{{ $batch->batch_name }}</p>
            </div>
{{--
            <div class="detail-item">
                <label>Batch ID</label>
                <p>
                    <code style="font-family:'DM Mono',monospace; font-size:.88rem; color:var(--accent);">
                        {{ $batch->batch_id }}
                    </code>
                </p>
            </div>  --}}

             <div class="detail-item">
                <label>Batch Count</label>
                <p>
                    <code style="font-family:'DM Mono',monospace; font-size:.88rem; color:var(--accent);">
                        {{ $batch->per_batch_count }}
                    </code>
                </p>
            </div>

            <div class="detail-item">
                <label>Course</label>
                <p>{{ $batch->course->name ?? '—' }}</p>
            </div>

            <div class="detail-item">
                <label>Status</label>
                <p>{{ $batch->status }}</p>
            </div>

            <div class="detail-item">
                <label>Batch Start Date</label>
                <p>{{ $batch->batch_start_date->format('d F Y') }}</p>
            </div>

            <div class="detail-item">
                <label>Batch End Date</label>
                <p>{{ $batch->batch_end_date->format('d F Y') }}</p>
            </div>

            <div class="detail-item">
                <label>Application Start Date</label>
                <p>{{ $batch?->application_start_date }}</p>
            </div>

            <div class="detail-item">
                <label>Application End Date</label>
                <p>{{ $batch?->application_end_date }}</p>
            </div>

            {{--  <div class="detail-item">
                <label>Created At</label>
                <p>{{ $batch->created_at->format('d M Y, h:i A') }}</p>
            </div>

            <div class="detail-item">
                <label>Last Updated</label>
                <p>{{ $batch->updated_at->format('d M Y, h:i A') }}</p>
            </div>  --}}
        </div>

    </div>
</div>
</div>
</main>

@endsection
