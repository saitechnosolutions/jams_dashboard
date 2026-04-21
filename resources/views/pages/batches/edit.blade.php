@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'News')
@include('pages.batches.style')
@section('content')
{{-- Breadcrumb --}}
<div class="breadcrumb">
    <a href="{{ route('batches.index') }}">Batches</a>
    <span class="sep">/</span>
    <a href="{{ route('batches.show', $batch) }}">{{ $batch->batch_name }}</a>
    <span class="sep">/</span>
    <span>Edit</span>
</div>

{{-- Page Header --}}
<div class="page-header">
    <div>
        <h1>Edit Batch</h1>
        <p>Update the details for <strong>{{ $batch->batch_name }}</strong>.</p>
    </div>
    <a href="{{ route('batches.index') }}" class="btn btn-outline">← Back</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('batches.update', $batch) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Batch ID (readonly) --}}
            {{--  <div class="form-group">
                <label class="form-label">Batch ID</label>
                <input
                    type="text"
                    class="form-control"
                    value="{{ $batch->batch_id }}"
                    readonly
                    style="background:var(--bg); color:var(--muted); font-family:'DM Mono',monospace; font-size:.88rem;"
                />
                <p class="form-hint">Batch ID is auto-generated and cannot be changed.</p>
            </div>  --}}

            {{-- Batch Name --}}
            <div class="form-row">
                <div class="form-group">
                <label class="form-label" for="batch_name">Batch Name <span style="color:var(--danger)">*</span></label>
                <input
                    type="text"
                    id="batch_name"
                    name="batch_name"
                    class="form-control @error('batch_name') is-invalid @enderror"
                    value="{{ old('batch_name', $batch->batch_name) }}"
                    autofocus
                />
                @error('batch_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="batch_type">Batch Type </label>
                <select
                    id="batch_type"
                    name="batch_type"
                    class="form-select @error('batch_type') is-invalid @enderror"
                >
                    <option value="">— Select Batch Type —</option>

                        <option value="sponsored_course" @if($batch->batch_type == 'sponsored_course') selected @endif>Sponsored Course</option>
                        <option value="non_sponsord_course" @if($batch->batch_type == 'non_sponsord_course') selected @endif>Non-sponsored Course</option>

                </select>
                @error('course_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            </div>


            {{-- Course --}}
            <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="course_id">Course <span style="color:var(--danger)">*</span></label>
                <select
                    id="course_id"
                    name="course_id"
                    class="form-select @error('course_id') is-invalid @enderror"
                >
                    <option value="">— Select a course —</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" @selected(old('course_id', $batch->course_id) == $course->id)>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>
                @error('course_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="course_id">Per Batch Count <span style="color:var(--danger)">*</span></label>
                <input
                    type="text"
                    id="per_batch_count"
                    name="per_batch_count"
                    class="form-control @error('per_batch_count') is-invalid @enderror"
                    value="{{ $batch->per_batch_count }}"
                    placeholder="e.g. 40"
                    autofocus
                />
                @error('per_batch_count')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @error('course_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            </div>

            {{-- Start & End Dates --}}
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="start_date">Start Date <span style="color:var(--danger)">*</span></label>
                    <input
                        type="date"
                        id="batch_start_date"
                        name="batch_start_date"
                        class="form-control @error('batch_start_date') is-invalid @enderror"
                        value="{{ old('batch_start_date', $batch->batch_start_date->format('Y-m-d')) }}"
                    />
                    @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="end_date">End Date <span style="color:var(--danger)">*</span></label>
                    <input
                        type="date"
                        id="batch_end_date"
                        name="batch_end_date"
                        class="form-control @error('batch_end_date') is-invalid @enderror"
                        value="{{ old('batch_end_date', $batch->batch_end_date->format('Y-m-d')) }}"
                    />
                    @error('end_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

             <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="application_start_date">Application Start Date <span style="color:var(--danger)">*</span></label>
                    <input
                        type="date"
                        id="application_start_date"
                        name="application_start_date"
                        class="form-control @error('application_start_date') is-invalid @enderror"
                        value="{{ old('application_start_date', $batch->application_start_date?->format('Y-m-d')) }}"
                    />
                    @error('application_start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="application_end_date">Application End Date <span style="color:var(--danger)">*</span></label>
                    <input
                        type="date"
                        id="application_end_date"
                        name="application_end_date"
                        class="form-control @error('application_end_date') is-invalid @enderror"
                        value="{{ old('application_end_date', $batch->application_end_date?->format('Y-m-d')) }}"
                    />
                    @error('application_end_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Status --}}
            <div class="form-group">
                <label class="form-label" for="status">Status <span style="color:var(--danger)">*</span></label>
                <select
                    id="status"
                    name="status"
                    class="form-select @error('status') is-invalid @enderror"
                >
                    <option value="completed"   @selected(old('status', $batch->status) === 'Active')>Completed</option>
                    <option value="pending" @selected(old('status', $batch->status) === 'Inactive')>Pending</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Actions --}}
            <div style="display:flex; gap:.75rem; padding-top:.5rem; border-top:1px solid var(--border); margin-top:1rem;">
                <button type="submit" class="btn btn-primary">✓ Save Changes</button>
                <a href="{{ route('batches.show', $batch) }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
</div>
</main>

@endsection
