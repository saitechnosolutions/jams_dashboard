@extends('partials.layouts.master')

@section('title', 'Edit Recruiter | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Recruiters')
@section('pagetitle', 'Edit Recruiter')

@section('content')
<div class="container py-4" style="max-width: 900px;">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">Edit Recruiter</h4>
            <div class="text-muted small">{{ $recruiter->company_name }}</div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('recruiters.show', $recruiter) }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-eye me-1"></i> View
            </a>
            <a href="{{ route('recruiters.index') }}" class="btn btn-sm btn-outline-secondary">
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

    {{-- ✅ Update form --}}
    <form action="{{ route('recruiters.update', $recruiter) }}"
          method="POST"
          enctype="multipart/form-data"
          id="recruiterForm"
          novalidate>
        @csrf
        @method('PUT')

        @include('pages.recruiters.form')

        {{-- Actions: delete button links to separate deleteForm via form= attribute --}}
        <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-2">

            <button type="submit"
                    form="deleteForm"
                    class="btn btn-outline-danger btn-sm"
                    onclick="return confirm('Delete {{ addslashes($recruiter->company_name) }}? This cannot be undone.')">
                <i class="bi bi-trash me-1"></i> Delete
            </button>

            <div class="d-flex gap-2">
                <a href="{{ route('recruiters.index') }}" class="btn btn-outline-secondary px-4">
                    Cancel
                </a>
                <button type="submit" form="recruiterForm" class="btn btn-primary px-5">
                    <i class="bi bi-save me-1"></i> Update Recruiter
                </button>
            </div>
        </div>
    </form>

    {{-- ✅ Delete form — outside update form, no nesting --}}
    <form id="deleteForm"
          action="{{ route('recruiters.destroy', $recruiter) }}"
          method="POST"
          style="display:none;">
        @csrf
        @method('DELETE')
    </form>

</div>
</div>
</main>
@endsection

@stack('js')
