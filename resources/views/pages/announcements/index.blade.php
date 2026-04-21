@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')

 @include('pages.announcements.style')

@section('content')
<div class="an-page">

    {{-- Page header --}}
    <div class="an-page-header">
        <div>
            <h1 class="an-page-title">Announcements</h1>
            <p class="an-breadcrumb">
                <a href="{{ url('/') }}">Home</a> / Announcements
            </p>
        </div>
        <a href="{{ route('announcements.create') }}" class="an-btn an-btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Announcement
        </a>
    </div>

    {{-- Flash --}}
    @if (session('success'))
        <div class="an-alert an-alert-success">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="an-alert an-alert-danger">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Table card --}}
    <div class="an-card">
        @if ($announcements->isEmpty())
            <div class="an-empty">
                <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                </svg>
                <h3>No announcements yet</h3>
                <p>Click <strong>New Announcement</strong> to get started.</p>
            </div>
        @else
            <table class="an-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Announcement</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($announcements as $index => $ann)
                        <tr>
                            <td>{{ $announcements->firstItem() + $index }}</td>

                            <td class="an-text-cell">
                                <span class="an-text-main" title="{{ $ann->announcement_text }}">
                                    {{ $ann->announcement_text }}
                                </span>
                            </td>

                            <td>
                                <span style="display:inline-flex;align-items:center;gap:.4rem;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="color:var(--an-muted)">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $ann->date->format('d M Y') }}
                                </span>
                            </td>

                            <td>
                                <span style="display:inline-flex;align-items:center;gap:.4rem;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="color:var(--an-muted)">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $ann->formatted_time }}
                                </span>
                            </td>

                            <td>
                                @if ($ann->status === 'Active')
                                    <span class="an-badge an-badge-active">
                                        <span class="an-badge-dot"></span> Active
                                    </span>
                                @else
                                    <span class="an-badge an-badge-inactive">
                                        <span class="an-badge-dot"></span> Inactive
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="an-actions">
                                    {{-- View --}}
                                    <a href="{{ route('announcements.show', $ann) }}"
                                       class="an-btn-icon" title="View">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    {{-- Edit --}}
                                    <a href="{{ route('announcements.edit', $ann) }}"
                                       class="an-btn-icon" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    {{-- Delete --}}
                                    <form action="{{ route('announcements.destroy', $ann) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this announcement?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="an-btn-icon danger" title="Delete">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if ($announcements->hasPages())
                <div class="an-pagination">
                    {{ $announcements->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
</div>
</main>
@endsection
