@extends('partials.layouts.master')

@section('title', $recruiter->company_name . ' | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Recruiters')
@section('pagetitle', 'Recruiter Detail')

@section('content')
<div class="container py-4" style="max-width: 800px;">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">{{ $recruiter->company_name }}</h4>
            <div class="text-muted small">Recruiter Detail</div>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('recruiters.edit', $recruiter) }}" class="btn btn-sm btn-warning">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
            <form action="{{ route('recruiters.destroy', $recruiter) }}" method="POST"
                  onsubmit="return confirm('Delete {{ addslashes($recruiter->company_name) }}?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-trash me-1"></i> Delete
                </button>
            </form>
            <a href="{{ route('recruiters.index') }}" class="btn btn-sm btn-outline-secondary">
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

    {{-- ── Main card ── --}}
    <div class="card shadow-sm mb-4" style="border-radius:14px; overflow:hidden;">

        {{-- Logo banner --}}
        <div style="background:#f8f9fa; border-bottom:1px solid #e9ecef;
                    padding:32px; display:flex; align-items:center;
                    justify-content:center; min-height:140px;">
            @if ($recruiter->company_logo)
                <img src="{{ asset('storage/' . $recruiter->company_logo) }}"
                     alt="{{ $recruiter->company_name }}"
                     style="max-height:100px; max-width:280px; object-fit:contain;">
            @else
                <div style="width:80px; height:80px; border-radius:14px;
                            background:#e7f1ff; display:flex; align-items:center;
                            justify-content:center; font-size:28px; font-weight:700;
                            color:#0d6efd; letter-spacing:-1px;">
                    {{ $recruiter->initials }}
                </div>
            @endif
        </div>

        <div class="card-body p-4">

            {{-- Company name + status --}}
            <div class="d-flex align-items-start justify-content-between mb-4 flex-wrap gap-2">
                <h5 class="fw-bold mb-0">{{ $recruiter->company_name }}</h5>
                <div class="d-flex gap-2 align-items-center">
                    @if ($recruiter->is_active)
                        <span style="background:#d1fae5;color:#065f46;font-size:12px;
                                     padding:4px 12px;border-radius:20px;font-weight:600;">
                            <i class="bi bi-eye me-1"></i>Active
                        </span>
                    @else
                        <span style="background:#fee2e2;color:#991b1b;font-size:12px;
                                     padding:4px 12px;border-radius:20px;font-weight:600;">
                            <i class="bi bi-eye-slash me-1"></i>Inactive
                        </span>
                    @endif
                </div>
            </div>

            {{-- Description --}}
            @if ($recruiter->description)
                <div class="mb-4">
                    <div style="font-size:11px;font-weight:600;text-transform:uppercase;
                                letter-spacing:.6px;color:#6c757d;margin-bottom:8px;">
                        Description
                    </div>
                    <p style="font-size:14px; color:#343a40; line-height:1.75; margin:0;">
                        {{ $recruiter->description }}
                    </p>
                </div>
            @endif

            {{-- Testimonial --}}
            @if ($recruiter->testimonial_content)
                <div class="mb-4">
                    <div style="font-size:11px;font-weight:600;text-transform:uppercase;
                                letter-spacing:.6px;color:#6c757d;margin-bottom:8px;">
                        Testimonial
                    </div>
                    <blockquote style="border-left:4px solid #0d6efd;
                                       padding:12px 16px; margin:0;
                                       background:#f0f5ff; border-radius:0 8px 8px 0;
                                       font-size:14px; color:#1e3a5f;
                                       font-style:italic; line-height:1.75;">
                        "{{ $recruiter->testimonial_content }}"
                    </blockquote>
                </div>
            @endif

            {{-- Meta row --}}
            <div class="row g-3 pt-3 border-top">
                <div class="col-md-4">
                    <div style="font-size:11px;font-weight:600;text-transform:uppercase;
                                letter-spacing:.6px;color:#6c757d;margin-bottom:3px;">Sort Order</div>
                    <div>{{ $recruiter->sort_order }}</div>
                </div>
                <div class="col-md-4">
                    <div style="font-size:11px;font-weight:600;text-transform:uppercase;
                                letter-spacing:.6px;color:#6c757d;margin-bottom:3px;">Added On</div>
                    <div>{{ $recruiter->created_at?->format('d M Y') }}</div>
                </div>
                <div class="col-md-4">
                    <div style="font-size:11px;font-weight:600;text-transform:uppercase;
                                letter-spacing:.6px;color:#6c757d;margin-bottom:3px;">Last Updated</div>
                    <div>{{ $recruiter->updated_at?->format('d M Y') }}</div>
                </div>
            </div>

        </div>

        {{-- Footer actions --}}
        <div class="card-footer bg-transparent d-flex justify-content-between align-items-center flex-wrap gap-2">
            <form action="{{ route('recruiters.toggle', $recruiter) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit"
                        class="btn btn-sm {{ $recruiter->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}">
                    <i class="bi {{ $recruiter->is_active ? 'bi-eye-slash' : 'bi-eye' }} me-1"></i>
                    {{ $recruiter->is_active ? 'Deactivate' : 'Activate' }}
                </button>
            </form>
            <a href="{{ route('recruiters.edit', $recruiter) }}" class="btn btn-sm btn-primary px-4">
                <i class="bi bi-pencil me-1"></i> Edit Recruiter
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
