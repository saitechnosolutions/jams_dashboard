{{-- resources/views/organization_staff/show.blade.php --}}
@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@include('pages.organization_staff.style')


@push('styles')
@include('pages.organization_staff.style')
@endpush

@section('content')
<div class="os-page">

    <div class="os-page-header">
        <div>
            <h1 class="os-page-title">Staff Details</h1>
            <p class="os-breadcrumb">
                <a href="{{ url('/') }}">Home</a> /
                <a href="{{ route('organization-staff.index') }}">Organization Staff</a> /
                {{ $organizationStaff->role_name }}
            </p>
        </div>
        <a href="{{ route('organization-staff.edit', $organizationStaff) }}" class="os-btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            Edit
        </a>
    </div>

    <div class="os-profile-card">
        <div class="os-profile-banner"></div>
        <div class="os-profile-body">

            <div class="os-avatar-row">
                @if ($organizationStaff->image)
                    <img src="{{ $organizationStaff->image_url }}"
                         alt="{{ $organizationStaff->role_name }}"
                         class="os-avatar-large">
                @else
                    <div class="os-avatar-large-placeholder">
                        {{ strtoupper(substr($organizationStaff->role_name, 0, 2)) }}
                    </div>
                @endif
                <div>
                    <p class="os-profile-name">{{ $organizationStaff->role_name }}</p>
                    <p class="os-profile-email">{{ $organizationStaff->email }}</p>
                </div>
            </div>

            @php
                $badgeClass = match($organizationStaff->category) {
                    'Governing Body'   => 'os-badge-governing',
                    'Admission'        => 'os-badge-admission',
                    'Faculty'          => 'os-badge-faculty',
                    'Instructions'     => 'os-badge-instructions',
                    'Visiting Faculty' => 'os-badge-visiting',
                    default            => 'os-badge-faculty',
                };
            @endphp

            <span class="os-badge {{ $badgeClass }}">{{ $organizationStaff->category }}</span>

            <div class="os-detail-grid">
                <div class="os-detail-item">
                    <p class="os-detail-label">Experience</p>
                    <p class="os-detail-value">{{ $organizationStaff->experience ?? '—' }}</p>
                </div>
                <div class="os-detail-item">
                    <p class="os-detail-label">Email</p>
                    <p class="os-detail-value">{{ $organizationStaff->email }}</p>
                </div>
                <div class="os-detail-item">
                    <p class="os-detail-label">Added On</p>
                    <p class="os-detail-value">{{ $organizationStaff->created_at->format('d M Y') }}</p>
                </div>
                <div class="os-detail-item">
                    <p class="os-detail-label">Last Updated</p>
                    <p class="os-detail-value">{{ $organizationStaff->updated_at->format('d M Y') }}</p>
                </div>
            </div>

            @if ($organizationStaff->description)
                <hr class="os-divider">
                <p class="os-description-label">About</p>
                <p class="os-description-text">{{ $organizationStaff->description }}</p>
            @endif

            <div class="os-actions-row">
                <a href="{{ route('organization-staff.edit', $organizationStaff) }}" class="os-btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit
                </a>
                <a href="{{ route('organization-staff.index') }}" class="os-btn-secondary">
                    ← Back to List
                </a>
                <form action="{{ route('organization-staff.destroy', $organizationStaff) }}"
                      method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this staff member?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="os-btn-danger">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Delete
                    </button>
                </form>
            </div>

        </div>
    </div>

</div>
</div>
</main>
@endsection
