@extends('partials.layouts.master')

@section('title', 'Add Placement | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Placements')
@section('pagetitle', 'Add Placement Record')

@section('content')
<div class="container py-4" style="max-width: 860px;">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">Add Placement Record</h4>
            <div class="text-muted small">Fill in the details to add a new placement entry.</div>
        </div>
        <a href="{{ route('placement.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to List
        </a>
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

    <form action="{{ route('placement.store') }}"
          method="POST"
          enctype="multipart/form-data"
          id="placementForm"
          novalidate>
        @csrf

        @include('pages.placement.form', [
            'defaultCategory' => $defaultCategory,
            'categories'      => $categories,
        ])

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('placement.index') }}" class="btn btn-outline-secondary px-4">
                Cancel
            </a>
            <button type="submit" class="btn btn-primary px-5">
                <i class="bi bi-save me-1"></i> Save Record
            </button>
        </div>
    </form>

</div>
@endsection

@stack('js')
