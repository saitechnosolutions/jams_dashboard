@extends('partials.layouts.master')

@section('title', 'Edit Testimonial | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Testimonials')
@section('pagetitle', 'Edit Testimonial')

@section('content')
<div class="container py-4" style="max-width: 820px;">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">Edit Testimonial</h4>
            <div class="text-muted small">{{ $testimonial->name }} — {{ $testimonial->batch }}, {{ $testimonial->department }}</div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('testimonials.show', $testimonial) }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-eye me-1"></i> View
            </a>
            <a href="{{ route('testimonials.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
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

    <div class="card shadow-sm" style="border-radius: 14px; overflow: hidden;">
        <div class="card-header d-flex align-items-center gap-2 fw-semibold"
             style="background: linear-gradient(135deg, #0d6efd, #0b5ed7); color: #fff; padding: 14px 20px;">
            <i class="bi bi-pencil-fill"></i> Edit Testimonial Details
        </div>
        <div class="card-body p-4">
            <form action="{{ route('testimonials.update', $testimonial) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  id="updateForm"
                  novalidate>
                @csrf
                @method('PUT')

                @include('pages.testimonials.form')

                <hr class="my-4">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                    {{-- ✅ Delete button links to the SEPARATE form BELOW via form="deleteForm" --}}
                    <button type="submit"
                            form="deleteForm"
                            class="btn btn-outline-danger btn-sm"
                            onclick="return confirm('Delete this testimonial by {{ addslashes($testimonial->name) }}?')">
                        <i class="bi bi-trash me-1"></i> Delete
                    </button>

                    <div class="d-flex gap-2">
                        <a href="{{ route('testimonials.index') }}" class="btn btn-outline-secondary px-4">
                            Cancel
                        </a>
                        <button type="submit" form="updateForm" class="btn btn-primary px-5">
                            <i class="bi bi-save me-1"></i> Update Testimonial
                        </button>
                    </div>
                </div>
            </form>

            {{-- ✅ Delete form is OUTSIDE the update form — no nesting --}}
            <form id="deleteForm"
                  action="{{ route('testimonials.destroy', $testimonial) }}"
                  method="POST"
                  style="display: none;">
                @csrf
                @method('DELETE')
            </form>

        </div>
    </div>

</div>
</div>
</main>
@endsection

@stack('scripts')
