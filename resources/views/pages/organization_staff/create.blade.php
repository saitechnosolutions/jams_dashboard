{{-- resources/views/organization_staff/create.blade.php --}}
@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@include('pages.organization_staff.style')
@section('content')
<div class="os-page">

    <div class="os-page-header">
        <h1 class="os-page-title">Add Staff Member</h1>
        <p class="os-breadcrumb">
            <a href="{{ url('/') }}">Home</a> /
            <a href="{{ route('organization-staff.index') }}">Organization Staff</a> /
            Add
        </p>
    </div>

    <form action="{{ route('organization-staff.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @include('pages.organization_staff.form', ['staff' => null, 'categories' => $categories])

        <div class="os-form-actions">
            <button type="submit" class="os-btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Save Staff Member
            </button>
            <a href="{{ route('organization-staff.index') }}" class="os-btn-secondary">Cancel</a>
        </div>
    </form>

</div>
</div>
</main>
@endsection
