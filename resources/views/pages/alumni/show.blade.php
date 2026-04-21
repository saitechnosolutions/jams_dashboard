@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@include('pages.alumni.style')
@section('content')
<div class="al-page al-page-max">

    {{-- Page header --}}
    <div class="al-page-header">
        <div>
            <h1 class="al-page-title">Alumni Detail</h1>
            <p class="al-breadcrumb">
                <a href="{{ url('/') }}">Home</a> /
                <a href="{{ route('alumni.index') }}">Alumni</a> /
                {{ $alumni->name }}
            </p>
        </div>
        <a href="{{ route('alumni.edit', $alumni->id) }}" class="al-btn al-btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Edit
        </a>
    </div>

    {{-- Detail card --}}
    <div class="al-card">

        {{-- Banner + avatar --}}
        <div class="al-detail-banner">
            <div class="al-detail-avatar-wrap">
                @if ($alumni->image)
                    <img src="{{ $alumni->image_url }}"
                         alt="{{ $alumni->name }}"
                         class="al-detail-avatar">
                @else
                    <div class="al-detail-avatar-placeholder">
                        {{ $alumni->initials }}
                    </div>
                @endif
            </div>
        </div>

        <div class="al-detail-body">

            {{-- Name + course --}}
            <h2 class="al-detail-name">{{ $alumni->name }}</h2>
            <p class="al-detail-course">{{ $alumni->course }}</p>

            {{-- Status badge --}}
            @if ($alumni->is_active)
                <span class="al-badge al-badge-active">
                    <span class="al-badge-dot"></span> Active
                </span>
            @else
                <span class="al-badge al-badge-inactive">
                    <span class="al-badge-dot"></span> Inactive
                </span>
            @endif

            <hr class="al-divider">

            {{-- Detail grid --}}
            <div class="al-detail-grid">
                <div>
                    <p class="al-detail-label">Sort Order</p>
                    <p class="al-detail-value">
                        <span class="al-order-pill">{{ $alumni->sort_order }}</span>
                    </p>
                </div>
                <div>
                    <p class="al-detail-label">Status</p>
                    <p class="al-detail-value">{{ $alumni->is_active ? 'Active' : 'Inactive' }}</p>
                </div>
                <div>
                    <p class="al-detail-label">Created</p>
                    <p class="al-detail-value">{{ $alumni->created_at->format('d M Y, h:i A') }}</p>
                </div>
                <div>
                    <p class="al-detail-label">Last Updated</p>
                    <p class="al-detail-value">{{ $alumni->updated_at->format('d M Y, h:i A') }}</p>
                </div>
            </div>

            {{-- Testimonial text --}}
            @if ($alumni->text)
                <hr class="al-divider">
                <p class="al-detail-label">Testimonial</p>
                <p class="al-detail-text">{{ $alumni->text }}</p>
            @endif

            <hr class="al-divider">

            {{-- Action row --}}
            <div class="al-form-actions">
                <a href="{{ route('alumni.edit', $alumni) }}" class="al-btn al-btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                </a>
                <a href="{{ route('alumni.index') }}" class="al-btn al-btn-secondary">
                    ← Back to List
                </a>
                <form action="{{ route('alumni.destroy', $alumni) }}"
                      method="POST"
                      onsubmit="return confirm('Delete this alumni record? This cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="al-btn al-btn-danger">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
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