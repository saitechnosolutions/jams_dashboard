@extends('partials.layouts.master')

@section('title', 'Placements | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Placements')
@section('pagetitle', 'Placement Records')

@section('css')
<style>
    .pagination {
    margin: 0;
}

.page-link {
    padding: 6px 12px;
}

.card-footer {
    gap: 10px;
}

@media (max-width: 768px) {
    .card-footer {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>
<style>
/* ── Section header ── */
.section-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 14px 20px; border-radius: 12px; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;
}
.section-header.all-india {
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    border: 1px solid #fbbf24;
}
.section-header.rank {
    background: linear-gradient(135deg, #dbeafe, #bfdbfe);
    border: 1px solid #60a5fa;
}
.section-title { font-size: 17px; font-weight: 700; display: flex; align-items: center; gap: 10px; }
.section-title.all-india { color: #92400e; }
.section-title.rank { color: #1e40af; }
.section-count { font-size: 12px; font-weight: 500; padding: 3px 10px; border-radius: 20px; }
.section-count.all-india { background: rgba(146,64,14,.12); color: #92400e; }
.section-count.rank      { background: rgba(30,64,175,.12); color: #1e40af; }

/* ── Placement card ── */
.pl-card {
    border: 1px solid #e9ecef; border-radius: 14px; overflow: hidden;
    background: #fff; transition: box-shadow .2s, transform .2s; height: 100%;
}
.pl-card:hover { box-shadow: 0 6px 20px rgba(0,0,0,.1); transform: translateY(-2px); }
.pl-photo-wrap {
    height: 180px; overflow: hidden; background: #f8f9fa;
    display: flex; align-items: center; justify-content: center; position: relative;
}
.pl-photo-wrap img { width: 100%; height: 100%; object-fit: cover; }
.pl-photo-placeholder {
    width: 80px; height: 80px; border-radius: 50%;
    background: #e7f1ff; display: flex; align-items: center;
    justify-content: center; font-size: 36px; font-weight: 700; color: #0d6efd;
}
.pl-category-badge {
    position: absolute; top: 10px; left: 10px;
    font-size: 10px; font-weight: 600; padding: 3px 9px;
    border-radius: 20px; backdrop-filter: blur(4px);
}
.pl-card-body { padding: 14px 16px; }
.pl-name { font-size: 15px; font-weight: 700; color: #212529; margin-bottom: 6px; }
.pl-meta { font-size: 12px; color: #6c757d; margin-bottom: 4px; }
.pl-card-footer {
    padding: 10px 16px; background: #f8f9fa;
    border-top: 1px solid #e9ecef;
    display: flex; justify-content: space-between; align-items: center;
}
.badge-active   { background:#d1fae5; color:#065f46; font-size:10px; padding:3px 9px; border-radius:20px; }
.badge-inactive { background:#fee2e2; color:#991b1b; font-size:10px; padding:3px 9px; border-radius:20px; }

/* ── Empty state ── */
.empty-section {
    text-align: center; padding: 40px 20px;
    background: #f8f9fa; border-radius: 12px;
    border: 2px dashed #dee2e6; color: #adb5bd;
}
</style>
@endsection

@section('content')
<div class="container-fluid py-4">

    {{-- ── Top Bar ── --}}
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-0">Placement Records</h4>
            <div class="text-muted small">
                {{ $allIndiaRanks->total() }} All India Rank Holders &nbsp;·&nbsp;
                {{ $rankHolders->total() }} Rank Holders
            </div>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('placement.create', ['category' => 'all_india_rank']) }}"
               class="btn btn-warning btn-sm fw-semibold">
                <i class="bi bi-trophy me-1"></i> Add All India Rank
            </a>
            <a href="{{ route('placement.create', ['category' => 'rank_holder']) }}"
               class="btn btn-primary btn-sm">
                <i class="bi bi-award me-1"></i> Add Rank Holder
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

    {{-- ── Search & Filter ── --}}
    <form method="GET" action="{{ route('placement.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control"
                       placeholder="Search by name, course or batch year…"
                       value="{{ $search }}">
            </div>
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">All Categories</option>
                @foreach(\App\Models\Placement::categories() as $val => $label)
                    <option value="{{ $val }}" {{ $category === $val ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill">Filter</button>
            <a href="{{ route('placement.index') }}" class="btn btn-outline-secondary flex-fill">Reset</a>
        </div>
    </form>

    {{-- ════════════════════════════════════════════════════
         SECTION 1: ALL INDIA RANK HOLDERS
         ════════════════════════════════════════════════════ --}}
    <div class="section-header all-india">
        <div class="section-title all-india">
            <i class="bi bi-trophy-fill" style="font-size:22px; color:#f59e0b;"></i>
            All India Rank Holders
            <span class="section-count all-india">{{ $allIndiaRanks->total() }} records</span>
        </div>
        <a href="{{ route('placement.create', ['category' => 'all_india_rank']) }}"
           class="btn btn-warning btn-sm fw-semibold">
            <i class="bi bi-plus-circle me-1"></i> Add
        </a>
    </div>

    @if ($allIndiaRanks->isEmpty())
        <div class="empty-section mb-4">
            <i class="bi bi-trophy fs-1 d-block mb-2"></i>
            <div class="fw-semibold">No All India Rank Holders added yet.</div>
            <a href="{{ route('placement.create', ['category' => 'all_india_rank']) }}"
               class="btn btn-warning btn-sm mt-3">
                <i class="bi bi-plus-circle me-1"></i> Add First Record
            </a>
        </div>
    @else
        <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 row-cols-xxl-6 g-3 mb-3">
            @foreach ($allIndiaRanks as $item)
                @include('pages.placement.card', ['item' => $item])
            @endforeach
        </div>
        @if($allIndiaRanks->hasPages())
        <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap">

    <small class="text-muted">
        Showing {{ $allIndiaRanks->firstItem() }}–{{ $allIndiaRanks->lastItem() }} of {{ $allIndiaRanks->total() }}
    </small>

    <div class="d-flex justify-content-end  w-md-auto">
        {{ $allIndiaRanks->withQueryString()->links('pagination::bootstrap-5') }}
    </div>

</div>
        @endif
    @endif

    <hr class="my-4">

    {{-- ════════════════════════════════════════════════════
         SECTION 2: RANK HOLDERS
         ════════════════════════════════════════════════════ --}}
    <div class="section-header rank">
        <div class="section-title rank">
            <i class="bi bi-award-fill" style="font-size:22px; color:#0d6efd;"></i>
            Rank Holders
            <span class="section-count rank">{{ $rankHolders->total() }} records</span>
        </div>
        <a href="{{ route('placement.create', ['category' => 'rank_holder']) }}"
           class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Add
        </a>
    </div>

    @if ($rankHolders->isEmpty())
        <div class="empty-section mb-4">
            <i class="bi bi-award fs-1 d-block mb-2"></i>
            <div class="fw-semibold">No Rank Holders added yet.</div>
            <a href="{{ route('placement.create', ['category' => 'rank_holder']) }}"
               class="btn btn-primary btn-sm mt-3">
                <i class="bi bi-plus-circle me-1"></i> Add First Record
            </a>
        </div>
    @else
        <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 row-cols-xxl-6 g-3 mb-3">
            @foreach ($rankHolders as $item)
                @include('pages.placement.card', ['item' => $item])
            @endforeach
        </div>
        @if($rankHolders->hasPages())
        <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap">

    <small class="text-muted">
        Showing {{ $rankHolders->firstItem() }}–{{ $rankHolders->lastItem() }} of {{ $rankHolders->total() }}
    </small>

    <div class="d-flex justify-content-end  w-md-auto">
        {{ $rankHolders->withQueryString()->links('pagination::bootstrap-5') }}
    </div>

</div>
        @endif
    @endif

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
