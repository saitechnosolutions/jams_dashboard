{{-- resources/views/placement/_card.blade.php --}}
{{-- Used in index.blade.php for both sections --}}
<div class="col">
    <div class="pl-card shadow-sm">

        {{-- Photo --}}
        <div class="pl-photo-wrap">
            @if ($item->photo)
                <img src="{{ asset('storage/' . $item->photo) }}"
                     alt="{{ $item->name }}"
                     loading="lazy">
            @else
                <div class="pl-photo-placeholder">
                    {{ strtoupper(substr($item->name, 0, 1)) }}
                </div>
            @endif

            {{-- Category badge --}}
            <span class="pl-category-badge
                {{ $item->category === 'all_india_rank'
                    ? 'bg-warning text-dark'
                    : 'bg-primary text-white' }}">
                @if($item->category === 'all_india_rank')
                    <i class="bi bi-trophy-fill me-1"></i>AIR
                @else
                    <i class="bi bi-award-fill me-1"></i>RH
                @endif
            </span>
        </div>

        {{-- Info --}}
        <div class="pl-card-body">
            <div class="pl-name">{{ $item->name }}</div>
            <div class="pl-meta">
                <i class="bi bi-mortarboard me-1"></i>{{ $item->course_name }}
            </div>
            <div class="pl-meta">
                <i class="bi bi-calendar3 me-1"></i>Batch {{ $item->batch_year }}
            </div>
        </div>

        {{-- Footer --}}
        <div class="pl-card-footer">
            {{-- Status toggle --}}
            <form action="{{ route('placement.toggle', $item) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" class="btn btn-link p-0 text-decoration-none"
                        title="Toggle status">
                    @if ($item->is_active)
                        <span class="badge-active"><i class="bi bi-eye me-1"></i>Active</span>
                    @else
                        <span class="badge-inactive"><i class="bi bi-eye-slash me-1"></i>Inactive</span>
                    @endif
                </button>
            </form>

            {{-- Actions --}}
            <div class="d-flex gap-1">
                <a href="{{ route('placement.edit', $item) }}"
                   class="btn btn-outline-warning btn-sm" title="Edit">
                    <i class="bi bi-pencil"></i>
                </a>
                <form action="{{ route('placement.destroy', $item) }}" method="POST"
                      onsubmit="return confirm('Delete {{ addslashes($item->name) }}?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm" title="Delete">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>
