{{-- Shared alerts partial --}}
@foreach(['success','error','info','warning'] as $type)
    @if(session($type))
        <div class="alert alert-{{ $type === 'error' ? 'danger' : $type }} alert-dismissible fade show mb-3">
            <i class="bi
                @if($type === 'success') bi-check-circle-fill
                @elseif($type === 'error') bi-x-circle-fill
                @elseif($type === 'warning') bi-exclamation-triangle-fill
                @else bi-info-circle-fill @endif me-2"></i>
            {{ session($type) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
@endforeach

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-3">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Please fix the errors below:</strong>
        <ul class="mb-0 mt-1 ps-3">
            @foreach($errors->all() as $e)
                <li class="small">{{ $e }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
