@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
{{--  @section('pagetitle', 'Online Registered Students')  --}}
@include('pages.alumni.style')
@section('content')
<div class="al-page al-page-max">

    <div class="al-page-header">
        <div>
            <h1 class="al-page-title">Add Alumni</h1>
            <p class="al-breadcrumb">
                <a href="{{ url('/') }}">Home</a> /
                <a href="{{ route('alumni.index') }}">Alumni</a> /
                Add
            </p>
        </div>
    </div>

    <form action="{{ route('alumni.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @include('pages.alumni.form')

        <div class="al-form-actions" style="margin-top:1.25rem;">
            <button type="submit" class="al-btn al-btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Save Alumni
            </button>
            <a href="{{ route('alumni.index') }}" class="al-btn al-btn-secondary">Cancel</a>
        </div>
    </form>

</div>
</div>
</main>
@endsection
