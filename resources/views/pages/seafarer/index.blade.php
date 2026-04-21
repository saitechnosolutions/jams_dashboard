@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')

<div class="container py-4">

    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <h4 class="fw-bold mb-0">Seafarer Applications</h4>
        <form action="{{ route('seafarer.create') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i> New Application
            </button>
        </form>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2 px-3">
            <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Search --}}
    <form method="GET" action="{{ route('seafarer.index') }}" class="row g-2 mb-4">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control"
                       placeholder="Search by name, email, INDoS, passport, app no..."
                       value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">All Statuses</option>
                @foreach (['draft','submitted','under_review','approved','rejected'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                        {{ ucwords(str_replace('_',' ',$s)) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill">Filter</button>
            <a href="{{ route('seafarer.index') }}" class="btn btn-outline-secondary flex-fill">Reset</a>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>App No.</th>
                        <th>Name</th>
                        <th>INDoS No.</th>
                        <th>Passport No.</th>
                        <th>WhatsApp</th>
                        <th>Step</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($applications as $app)
                        <tr>
                            <td class="small text-muted">{{ $app->application_number }}</td>
                            <td>
                                <div class="fw-semibold">{{ $app->full_name ?: '—' }}</div>
                                <div class="text-muted small">{{ $app->email }}</div>
                            </td>
                            <td class="small">{{ $app->indos_number ?: '—' }}</td>
                            <td class="small">{{ $app->passport_number ?: '—' }}</td>
                            <td class="small">{{ $app->whatsapp_number ?: '—' }}</td>
                            <td>
                                @php $cs = $app->current_step ?? 1; @endphp
                                <div class="d-flex gap-1">
                                    @for ($s = 1; $s <= \App\Models\StudentApplication::TOTAL_STEPS; $s++)
                                        <span class="badge {{ $s < $cs ? 'bg-primary' : ($s === $cs ? 'bg-info' : 'bg-light text-muted') }}"
                                              style="font-size:10px;">{{ $s }}</span>
                                    @endfor
                                </div>
                            </td>
                            <td>
                                @php $statusColors = ['draft'=>'secondary','submitted'=>'primary','under_review'=>'info','approved'=>'success','rejected'=>'danger']; @endphp
                                <span class="badge bg-{{ $statusColors[$app->status] ?? 'secondary' }} text-capitalize">
                                    {{ str_replace('_',' ',$app->status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="{{ route('seafarer.show', $app) }}"
                                       class="btn btn-outline-info btn-sm" title="View"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('seafarer.create.step', ['application' => $app->id, 'step' => $app->current_step ?? 1]) }}"
                                       class="btn btn-outline-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('seafarer.destroy', $app) }}" method="POST"
                                          onsubmit="return confirm('Delete #{{ $app->application_number }}?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>No applications found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($applications->hasPages())
            <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="text-muted small">
                    Showing {{ $applications->firstItem() }}–{{ $applications->lastItem() }} of {{ $applications->total() }}
                </div>
                {{ $applications->links() }}
            </div>
        @endif
    </div>

</div>

</main>
@endsection
