@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@include('pages.alumni.style')
@section('content')
<div class="al-page al-page-max">

    <div class="al-page-header">
        <div>
            <h1 class="al-page-title">Edit Alumni</h1>
            <p class="al-breadcrumb">
                <a href="{{ url('/') }}">Home</a> /
                <a href="{{ route('alumni.index') }}">Alumni</a> /
                {{ $alumni->name }}
            </p>
        </div>
        
        <a href="{{ route('alumni.show', $alumni) }}" class="al-btn al-btn-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            View
        </a>
    </div>

    <form action="{{ route('alumni.update', $alumni) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('pages.alumni.form', ['alumni' => $alumni])

        <div class="al-form-actions" style="margin-top:1.25rem;">
            <button type="submit" class="al-btn al-btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Update Alumni
            </button>
            <a href="{{ route('alumni.index') }}" class="al-btn al-btn-secondary">Cancel</a>
        </div>
    </form>

</div>
</div>
</main>
@endsection