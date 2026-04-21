@extends('partials.layouts.master')

@section('title', 'Edit Placement | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Placements')
@section('pagetitle', 'Edit Placement Record')

@section('content')
<div class="container py-4" style="max-width: 860px;">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">Edit Placement Record</h4>
            <div class="text-muted small">
                {{ $placement->name }}
                &nbsp;·&nbsp;
                <span class="{{ $placement->category === 'all_india_rank' ? 'text-warning fw-semibold' : 'text-primary fw-semibold' }}">
                    {{ $placement->category_label }}
                </span>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('placement.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back to List
            </a>
        </div>
    </div>

    {{-- Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show py-2 px-3 mb-4">
            <strong><i class="bi bi-exclamation-triangle me-1"></i>Please fix the errors below:</strong>
            <ul class="mb-0 mt-1 ps-3">
                @foreach ($errors->all() as $error)
                    <li class="small">{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Update form --}}
    <form action="{{ route('placement.update', $placement) }}"
          method="POST"
          enctype="multipart/form-data"
          id="placementForm"
          novalidate>
        @csrf
        @method('PUT')

        @include('pages.placement.form', [
            'placement'  => $placement,
            'categories' => $categories,
        ])

        {{-- Action buttons + delete (separate forms — NO nesting) --}}
        <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-2">

            {{-- Delete button — submits the SEPARATE deleteForm below --}}
            <button type="submit"
                    form="deleteForm"
                    class="btn btn-outline-danger btn-sm"
                    onclick="return confirm('Delete {{ addslashes($placement->name) }}? This cannot be undone.')">
                <i class="bi bi-trash me-1"></i> Delete
            </button>

            <div class="d-flex gap-2">
                <a href="{{ route('placement.index') }}" class="btn btn-outline-secondary px-4">
                    Cancel
                </a>
                <button type="submit" form="placementForm" class="btn btn-primary px-5">
                    <i class="bi bi-save me-1"></i> Update Record
                </button>
            </div>
        </div>
    </form>

    {{-- Delete form — outside update form, referenced by form="deleteForm" --}}
    <form id="deleteForm"
          action="{{ route('placement.destroy', $placement) }}"
          method="POST"
          style="display:none;">
        @csrf
        @method('DELETE')
    </form>

</div>
@endsection

@stack('scripts')
