@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')

 @include('pages.announcements.style')

@section('content')

<div class="an-page an-page-max">

    <div class="an-page-header">
        <div>
            <h1 class="an-page-title">New Announcement</h1>
            <p class="an-breadcrumb">
                <a href="{{ url('/') }}">Home</a> /
                <a href="{{ route('announcements.index') }}">Announcements</a> /
                Create
            </p>
        </div>
    </div>

    <form action="{{ route('announcements.store') }}" method="POST">
        @csrf

        @include('pages.announcements.form')

        <div class="an-form-actions" style="margin-top:1.25rem;">
            <button type="submit" class="an-btn an-btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Save Announcement
            </button>
            <a href="{{ route('announcements.index') }}" class="an-btn an-btn-secondary">
                Cancel
            </a>
        </div>
    </form>

</div>
</div>
</main>
@endsection
