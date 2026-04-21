@extends('partials.layouts.master')

@section('title', 'Add Testimonial | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Testimonials')
@section('pagetitle', 'Add New Testimonial')

@section('content')
<div class="container py-4" style="max-width: 820px;">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">Add New Testimonial</h4>
            <div class="text-muted small">Fill in the details below to add a new testimonial.</div>
        </div>
        <a href="{{ route('testimonials.index') }}" class="btn btn-sm btn-outline-secondary">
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

    <div class="card shadow-sm" style="border-radius: 14px; overflow: hidden;">
        <div class="card-header d-flex align-items-center gap-2 fw-semibold"
             style="background: linear-gradient(135deg, #0d6efd, #0b5ed7); color: #fff; padding: 14px 20px;">
            <i class="bi bi-chat-quote-fill"></i> Testimonial Details
        </div>
        <div class="card-body p-4">
            <form action="{{ route('testimonials.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  novalidate>
                @csrf

                @include('pages.testimonials.form')

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('testimonials.index') }}" class="btn btn-outline-secondary px-4">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary px-5">
                        <i class="bi bi-save me-1"></i> Save Testimonial
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
</div>
</main>
@endsection

@stack('scripts')
