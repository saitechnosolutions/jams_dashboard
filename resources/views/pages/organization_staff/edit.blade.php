{{-- resources/views/organization_staff/edit.blade.php --}}
@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@include('pages.organization_staff.style')

@push('styles')
<style>
    :root {
        --os-bg:          #f4f6fb;
        --os-surface:     #ffffff;
        --os-border:      #e8eaf0;
        --os-accent:      #4f46e5;
        --os-accent-soft: #eef2ff;
        --os-accent-dark: #3730a3;
        --os-text:        #1e1f26;
        --os-muted:       #6b7280;
        --os-danger:      #ef4444;
        --os-danger-soft: #fef2f2;
        --os-radius:      12px;
        --os-radius-sm:   8px;
        --os-shadow:      0 1px 3px rgba(0,0,0,.08), 0 4px 16px rgba(0,0,0,.06);
        --os-font:        'Segoe UI', system-ui, sans-serif;
    }

    .os-page { padding: 2rem; font-family: var(--os-font); color: var(--os-text); max-width: 760px; }
    .os-page-header { margin-bottom: 1.75rem; }
    .os-page-title  { font-size: 1.5rem; font-weight: 700; letter-spacing: -.02em; margin: 0 0 .3rem; }
    .os-breadcrumb  { font-size: .8rem; color: var(--os-muted); }
    .os-breadcrumb a { color: var(--os-accent); text-decoration: none; }

    .os-card {
        background: var(--os-surface); border-radius: var(--os-radius);
        box-shadow: var(--os-shadow); border: 1px solid var(--os-border);
        padding: 2rem; display: flex; flex-direction: column; gap: 1.4rem;
    }
    .os-form-group { display: flex; flex-direction: column; gap: .45rem; }
    .os-label { font-size: .875rem; font-weight: 600; color: var(--os-text); }
    .os-required { color: var(--os-danger); }
    .os-input, .os-textarea {
        padding: .6rem .9rem; border: 1px solid var(--os-border);
        border-radius: var(--os-radius-sm); font-size: .875rem;
        color: var(--os-text); background: var(--os-bg); outline: none;
        transition: border-color .2s, box-shadow .2s; font-family: var(--os-font);
        width: 100%; box-sizing: border-box;
    }
    .os-input:focus, .os-textarea:focus {
        border-color: var(--os-accent); background: #fff;
        box-shadow: 0 0 0 3px rgba(79,70,229,.12);
    }
    .os-textarea { resize: vertical; }
    .os-select-wrap { position: relative; }
    .os-select {
        appearance: none; width: 100%; padding: .6rem 2.2rem .6rem .9rem;
        border: 1px solid var(--os-border); border-radius: var(--os-radius-sm);
        font-size: .875rem; color: var(--os-text); background: var(--os-bg);
        outline: none; cursor: pointer; transition: border-color .2s, box-shadow .2s;
    }
    .os-select:focus { border-color: var(--os-accent); background: #fff; box-shadow: 0 0 0 3px rgba(79,70,229,.12); }
    .os-select-arrow { position: absolute; right: .9rem; top: 50%; transform: translateY(-50%); pointer-events: none; color: var(--os-muted); font-size: .75rem; }
    .os-error { font-size: .8rem; color: var(--os-danger); margin: 0; }
    .os-hint  { font-size: .78rem; color: var(--os-muted); margin: 0; }
    .is-invalid { border-color: var(--os-danger) !important; }

    .os-file-input { display: none; }
    .os-file-label {
        display: inline-flex; align-items: center; gap: .5rem;
        padding: .55rem 1.1rem; border: 1.5px dashed var(--os-border);
        border-radius: var(--os-radius-sm); font-size: .85rem; font-weight: 500;
        color: var(--os-accent); cursor: pointer; transition: all .2s;
        background: var(--os-accent-soft); width: fit-content;
    }
    .os-file-label:hover { border-color: var(--os-accent); background: #e0e7ff; }
    .os-current-image { display: flex; flex-direction: column; gap: .4rem; margin-bottom: .6rem; }
    .os-preview-img {
        width: 100px; height: 100px; object-fit: cover;
        border-radius: 50%; border: 3px solid var(--os-border);
    }
    .os-preview-placeholder {
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        gap: .5rem; border: 1.5px dashed var(--os-border); border-radius: var(--os-radius-sm);
        padding: 1.5rem; color: var(--os-muted); font-size: .8rem; background: var(--os-bg);
        margin-bottom: .6rem;
    }

    .os-form-actions { display: flex; gap: .75rem; padding-top: .5rem; flex-wrap: wrap; }
    .os-btn-primary {
        display: inline-flex; align-items: center; gap: .45rem;
        background: var(--os-accent); color: #fff; font-size: .875rem; font-weight: 600;
        padding: .65rem 1.5rem; border-radius: var(--os-radius-sm); border: none;
        cursor: pointer; text-decoration: none; transition: background .2s, transform .15s;
    }
    .os-btn-primary:hover { background: var(--os-accent-dark); transform: translateY(-1px); }
    .os-btn-secondary {
        display: inline-flex; align-items: center; gap: .45rem;
        background: var(--os-surface); color: var(--os-text); font-size: .875rem; font-weight: 600;
        padding: .65rem 1.5rem; border-radius: var(--os-radius-sm);
        border: 1px solid var(--os-border); cursor: pointer; text-decoration: none;
        transition: background .2s;
    }
    .os-btn-secondary:hover { background: var(--os-bg); color: var(--os-text); }
</style>
@endpush

@section('content')
<div class="os-page">

    <div class="os-page-header">
        <h1 class="os-page-title">Edit Staff Member</h1>
        <p class="os-breadcrumb">
            <a href="{{ url('/') }}">Home</a> /
            <a href="{{ route('organization-staff.index') }}">Organization Staff</a> /
            Edit
        </p>
    </div>

    <form action="{{ route('organization-staff.update', $organizationStaff) }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('pages.organization_staff.form', [
            'staff'      => $organizationStaff,
            'categories' => $categories,
        ])

        <div class="os-form-actions">
            <button type="submit" class="os-btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Update Staff Member
            </button>
            <a href="{{ route('organization-staff.index') }}" class="os-btn-secondary">Cancel</a>
        </div>
    </form>

</div>
</div>
</main>
@endsection
