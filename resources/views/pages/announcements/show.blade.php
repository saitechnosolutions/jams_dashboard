@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')

 @include('pages.announcements.style')

@section('content')

<div class="an-page an-page-max">

    {{-- Page header --}}
    <div class="an-page-header">
        <div>
            <h1 class="an-page-title">Announcement Details</h1>
            <p class="an-breadcrumb">
                <a href="{{ url('/') }}">Home</a> /
                <a href="{{ route('announcements.index') }}">Announcements</a> /
                Details
            </p>
        </div>
        <a href="{{ route('announcements.edit', $announcement) }}" class="an-btn an-btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Edit
        </a>
    </div>

    {{-- Detail card --}}
    <div class="an-card">

        {{-- Banner + icon --}}
        <div class="an-detail-banner">
            <div class="an-detail-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                </svg>
            </div>
        </div>

        <div class="an-detail-body">

            {{-- Status badge --}}
            @if ($announcement->status === 'Active')
                <span class="an-badge an-badge-active" style="margin-bottom:1.1rem;">
                    <span class="an-badge-dot"></span> Active
                </span>
            @else
                <span class="an-badge an-badge-inactive" style="margin-bottom:1.1rem;">
                    <span class="an-badge-dot"></span> Inactive
                </span>
            @endif

            {{-- Announcement text --}}
            <p class="an-detail-title">{{ $announcement->announcement_text }}</p>

            <hr class="an-divider">

            {{-- Detail grid --}}
            <div class="an-detail-grid">
                <div class="an-detail-item">
                    <p class="an-detail-label">Date</p>
                    <p class="an-detail-value">
                        <span style="display:inline-flex;align-items:center;gap:.4rem;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="color:var(--an-accent)">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            {{ $announcement->date->format('d M Y') }}
                        </span>
                    </p>
                </div>

                <div class="an-detail-item">
                    <p class="an-detail-label">Time</p>
                    <p class="an-detail-value">
                        <span style="display:inline-flex;align-items:center;gap:.4rem;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="color:var(--an-accent)">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $announcement->formatted_time }}
                        </span>
                    </p>
                </div>

                {{--  <div class="an-detail-item">
                    <p class="an-detail-label">Created</p>
                    <p class="an-detail-value">{{ $announcement->created_at->format('d M Y, h:i A') }}</p>
                </div>

                <div class="an-detail-item">
                    <p class="an-detail-label">Last Updated</p>
                    <p class="an-detail-value">{{ $announcement->updated_at->format('d M Y, h:i A') }}</p>
                </div>  --}}
            </div>

            <hr class="an-divider">

            {{-- Action row --}}
            <div class="an-form-actions">
                <a href="{{ route('announcements.edit', $announcement) }}" class="an-btn an-btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                </a>
                <a href="{{ route('announcements.index') }}" class="an-btn an-btn-secondary">
                    ← Back to List
                </a>
                <form action="{{ route('announcements.destroy', $announcement) }}"
                      method="POST"
                      onsubmit="return confirm('Delete this announcement?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="an-btn an-btn-danger">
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
