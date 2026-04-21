@extends('partials.layouts.master')

@section('title', 'Testimonial — ' . $testimonial->name . ' | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Testimonials')
@section('pagetitle', 'Testimonial Detail')

@section('css')
<style>
.t-hero {
    background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
    border-radius: 14px; padding: 32px; color: #fff; position: relative;
    overflow: hidden; margin-bottom: 24px;
}
.t-hero::before {
    content: '\201C';
    position: absolute; top: -10px; left: 20px;
    font-size: 120px; opacity: .12; font-family: Georgia, serif; line-height: 1;
}
.t-hero-avatar {
    width: 80px; height: 80px; border-radius: 50%;
    object-fit: cover; border: 4px solid rgba(255,255,255,.4);
}
.t-hero-avatar-placeholder {
    width: 80px; height: 80px; border-radius: 50%;
    background: rgba(255,255,255,.2); display: flex;
    align-items: center; justify-content: center;
    font-size: 30px; font-weight: 700; color: #fff;
    border: 4px solid rgba(255,255,255,.4); flex-shrink: 0;
}
.t-hero-name    { font-size: 22px; font-weight: 700; margin-bottom: 2px; }
.t-hero-meta    { font-size: 13px; opacity: .85; }
.t-hero-content { font-size: 15px; line-height: 1.8; opacity: .95; font-style: italic; }
.t-stars-lg     { font-size: 24px; color: #fcd34d; letter-spacing: 2px; }
.t-stars-lg .empty { color: rgba(255,255,255,.3); }
</style>
@endsection

@section('content')
<div class="container py-4" style="max-width: 720px;">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-0">Testimonial Detail</h4>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('testimonials.edit', $testimonial) }}" class="btn btn-sm btn-warning">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
            <form action="{{ route('testimonials.destroy', $testimonial) }}" method="POST"
                  onsubmit="return confirm('Delete this testimonial?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-trash me-1"></i> Delete
                </button>
            </form>
            <a href="{{ route('testimonials.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    {{-- Flash --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2 px-3 mb-4">
            <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ── Hero Card ── --}}
    <div class="t-hero shadow">

        {{-- Avatar + Name --}}
        <div class="d-flex align-items-center gap-3 mb-4">
            @if ($testimonial->photo)
                <img src="{{ Storage::url($testimonial->photo) }}"
                     alt="{{ $testimonial->name }}" class="t-hero-avatar">
            @else
                <div class="t-hero-avatar-placeholder">
                    {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                </div>
            @endif
            <div>
                <div class="t-hero-name">{{ $testimonial->name }}</div>
                <div class="t-hero-meta">
                    <i class="bi bi-mortarboard me-1"></i>{{ $testimonial->batch }}
                    &nbsp;·&nbsp;
                    <i class="bi bi-building me-1"></i>{{ $testimonial->department }}
                </div>
                {{-- Stars --}}
                <div class="t-stars-lg mt-1">
                    @for ($i = 1; $i <= 5; $i++)
                        <span class="{{ $i <= $testimonial->star_rating ? '' : 'empty' }}">★</span>
                    @endfor
                    <span style="font-size: 13px; opacity: .85; margin-left: 4px; font-style: normal;">
                        {{ $testimonial->star_rating }}/5
                    </span>
                </div>
            </div>
        </div>

        {{-- Content --}}
        <p class="t-hero-content mb-0">"{{ $testimonial->content }}"</p>

    </div>

    {{-- ── Details Card ── --}}
    <div class="card shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-body p-4">
            <div class="row g-3">

                <div class="col-md-4">
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size:11px; letter-spacing:.6px;">Name</div>
                    <div class="fw-semibold">{{ $testimonial->name }}</div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size:11px; letter-spacing:.6px;">Batch</div>
                    <div>{{ $testimonial->batch }}</div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size:11px; letter-spacing:.6px;">Department</div>
                    <div>{{ $testimonial->department }}</div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size:11px; letter-spacing:.6px;">Star Rating</div>
                    <div class="d-flex align-items-center gap-1">
                        <span style="color:#f59e0b; font-size:18px;">
                            @for ($i = 1; $i <= 5; $i++)
                                <span style="{{ $i > $testimonial->star_rating ? 'color:#d1d5db' : '' }}">★</span>
                            @endfor
                        </span>
                        <span class="text-muted small">({{ $testimonial->star_rating }}/5)</span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size:11px; letter-spacing:.6px;">Status</div>
                    <div>
                        @if ($testimonial->is_active)
                            <span class="badge" style="background:#d1fae5;color:#065f46;font-size:12px;padding:4px 12px;border-radius:20px;">
                                <i class="bi bi-eye me-1"></i>Active
                            </span>
                        @else
                            <span class="badge" style="background:#fee2e2;color:#991b1b;font-size:12px;padding:4px 12px;border-radius:20px;">
                                <i class="bi bi-eye-slash me-1"></i>Inactive
                            </span>
                        @endif
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size:11px; letter-spacing:.6px;">Added On</div>
                    <div>{{ $testimonial->created_at?->format('d M Y') }}</div>
                    <div class="text-muted small">{{ $testimonial->created_at?->diffForHumans() }}</div>
                </div>

                <div class="col-12">
                    <div class="text-muted small fw-semibold text-uppercase mb-1" style="font-size:11px; letter-spacing:.6px;">Testimonial Content</div>
                    <p class="mb-0" style="line-height:1.75; color: #343a40;">{{ $testimonial->content }}</p>
                </div>

            </div>
        </div>
        <div class="card-footer bg-transparent d-flex justify-content-between align-items-center flex-wrap gap-2">
            {{-- Toggle Status --}}
            <form action="{{ route('testimonials.toggle', $testimonial) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" class="btn btn-sm {{ $testimonial->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}">
                    <i class="bi {{ $testimonial->is_active ? 'bi-eye-slash' : 'bi-eye' }} me-1"></i>
                    {{ $testimonial->is_active ? 'Deactivate' : 'Activate' }}
                </button>
            </form>
            <a href="{{ route('testimonials.edit', $testimonial) }}" class="btn btn-sm btn-primary px-4">
                <i class="bi bi-pencil me-1"></i> Edit Testimonial
            </a>
        </div>
    </div>

</div>
</div>
</main>
@endsection

@section('js')
<script>
setTimeout(function () {
    const a = document.querySelector('.alert-success');
    if (a) bootstrap.Alert.getOrCreateInstance(a).close();
}, 4000);
</script>
@endsection
