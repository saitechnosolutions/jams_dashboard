@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')
    <div class="container-fluid px-4">
    <div style="display:flex; gap:10px;">
        <a href="{{ route('events.show', $event) }}" class="btn btn-secondary btn-sm">View</a>
        <a href="{{ route('events.index') }}" class="btn btn-secondary btn-sm">← Back</a>
    </div>
     @include('pages.events._form', ['event' => $event])
</div>
</div>
</main>
@endsection

