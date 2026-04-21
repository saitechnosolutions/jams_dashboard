{{-- resources/views/organization_staff/index.blade.php --}}
@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@include('pages.organization_staff.style')
@section('content')
<div class="os-page">

    {{-- Page header --}}
    <div class="os-page-header">
        <div>
            <h1 class="os-page-title">Organization Staff</h1>
            <p class="os-breadcrumb">
                <a href="{{ url('/') }}">Home</a> / Organization Staff
            </p>
        </div>
        <a href="{{ route('organization-staff.create') }}" class="os-btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Staff
        </a>
    </div>

    {{-- Flash messages --}}
    @if (session('success'))
        <div class="os-alert os-alert-success">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="os-alert os-alert-danger">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Table card --}}
    <div class="os-table-card">
        @if ($staffList->isEmpty())
            <div class="os-empty">
                <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <h3>No staff members yet</h3>
                <p>Click <strong>Add Staff</strong> to get started.</p>
            </div>
        @else
            <table class="os-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Staff Member</th>
                        <th>Category</th>
                        <th>Experience</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($staffList as $index => $staff)
                        @php
                            $badgeClass = match($staff->category) {
                                'Governing Body'   => 'os-badge-governing',
                                'Admission'        => 'os-badge-admission',
                                'Faculty'          => 'os-badge-faculty',
                                'Instructions'     => 'os-badge-instructions',
                                'Visiting Faculty' => 'os-badge-visiting',
                                default            => 'os-badge-faculty',
                            };
                            $initials = strtoupper(substr($staff->role_name, 0, 2));
                        @endphp
                        <tr>
                            <td>{{ $staffList->firstItem() + $index }}</td>
                            <td>

                                <div class="os-avatar-wrap">
                                    @if ($staff->image)
                                        <img src="{{ $staff->image_url }}" alt="{{ $staff->role_name }}" class="os-avatar">
                                    @else
                                        <div class="os-avatar-placeholder">{{ $initials }}</div>
                                    @endif
                                    <div>
                                        <div class="os-staff-name">{{ $staff->role_name }}</div>
                                        <div class="os-staff-email">{{ $staff->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="os-badge {{ $badgeClass }}">{{ $staff->category }}</span>
                            </td>
                            <td>{{ $staff->experience ?? '—' }}</td>
                            <td>
                                <div class="os-actions">
                                    {{-- View --}}
                                    <a href="{{ route('organization-staff.show', $staff) }}"
                                       class="os-btn-icon" title="View">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    {{-- Edit --}}
                                    <a href="{{ route('organization-staff.edit', $staff) }}"
                                       class="os-btn-icon" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    {{-- Delete --}}
                                    <form action="{{ route('organization-staff.destroy', $staff) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this staff member?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="os-btn-icon danger" title="Delete">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

             @if($staffList->hasPages())
        <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap">

    <small class="text-muted">
        Showing {{ $staffList->firstItem() }}–{{ $staffList->lastItem() }} of {{ $staffList->total() }}
    </small>

    <div class="d-flex justify-content-end  w-md-auto">
        {{ $staffList->withQueryString()->links('pagination::bootstrap-5') }}
    </div>

</div>
        @endif
        @endif
    </div>

</div>
</div>
</main>
@endsection
