@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')

<div class="container-fluid px-4">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0 fw-bold">Students Payment History</h4>
        </div>
    </div>

    {{-- Alerts --}}
    @foreach(['success','error','info','warning'] as $type)
        @if(session($type))
            <div class="alert alert-{{ $type === 'error' ? 'danger' : $type }} alert-dismissible fade show">
                <i class="bi bi-{{ $type === 'success' ? 'check-circle' : 'exclamation-circle' }}-fill me-2"></i>
                {{ session($type) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach

    {{-- ===================== FILTER PANEL ===================== --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" id="filterToggleHeader" style="cursor:pointer;" onclick="toggleFilterPanel()">
            <span class="fw-semibold">
                <i class="bi bi-funnel me-2 text-primary"></i>Filter Payments
            </span>
            <span class="badge bg-primary-subtle text-primary" id="activeFilterBadge" style="display:none;">
                <i class="bi bi-circle-fill me-1" style="font-size:0.5rem;"></i>Filters Active
            </span>
            <i class="bi bi-chevron-down text-muted" id="filterChevron"></i>
        </div>

        <div id="filterPanel" class="{{ request()->hasAny(['from_date','to_date','bill_no','application_no','min_amount','max_amount','course_category','quick_date']) ? '' : 'collapse' }}">
            <div class="card-body border-top">
                <form method="GET" action="{{ url()->current() }}" id="filterForm">

                    {{-- Row 1: Quick Date Presets + Date Range --}}
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold small text-muted text-uppercase" style="letter-spacing:.05em;">Quick Date</label>
                            <select name="quick_date" id="quickDate" class="form-select form-select-sm" onchange="applyQuickDate(this.value)">
                                <option value="">-- Select Preset --</option>
                                <option value="today"      {{ request('quick_date') == 'today'      ? 'selected' : '' }}>Today</option>
                                <option value="yesterday"  {{ request('quick_date') == 'yesterday'  ? 'selected' : '' }}>Yesterday</option>
                                <option value="this_week"  {{ request('quick_date') == 'this_week'  ? 'selected' : '' }}>This Week</option>
                                <option value="this_month" {{ request('quick_date') == 'this_month' ? 'selected' : '' }}>This Month</option>
                                <option value="last_month" {{ request('quick_date') == 'last_month' ? 'selected' : '' }}>Last Month</option>
                                <option value="this_year"  {{ request('quick_date') == 'this_year'  ? 'selected' : '' }}>This Year</option>
                            </select>
                        </div>

                        <div class="col-6 col-md-4">
                            <label class="form-label fw-semibold small text-muted text-uppercase" style="letter-spacing:.05em;">From Date</label>
                            <input type="date" name="from_date" id="fromDate"
                                   class="form-control form-control-sm"
                                   value="{{ request('from_date') }}">
                        </div>

                        <div class="col-6 col-md-4">
                            <label class="form-label fw-semibold small text-muted text-uppercase" style="letter-spacing:.05em;">To Date</label>
                            <input type="date" name="to_date" id="toDate"
                                   class="form-control form-control-sm"
                                   value="{{ request('to_date') }}">
                        </div>
                    </div>

                    {{-- Row 2: Bill No + Application No + Category --}}
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold small text-muted text-uppercase" style="letter-spacing:.05em;">Bill No</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="bi bi-receipt text-muted"></i>
                                </span>
                                <input type="text" name="bill_no"
                                       class="form-control border-start-0"
                                       placeholder="Search bill no..."
                                       value="{{ request('bill_no') }}">
                            </div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold small text-muted text-uppercase" style="letter-spacing:.05em;">Application No</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="bi bi-file-earmark-text text-muted"></i>
                                </span>
                                <input type="text" name="application_no"
                                       class="form-control border-start-0"
                                       placeholder="Search application no..."
                                       value="{{ request('application_no') }}">
                            </div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold small text-muted text-uppercase" style="letter-spacing:.05em;">Course Category</label>
                            <select name="course_category" class="form-select form-select-sm">
                                <option value="">All Categories</option>
                                <option value="1" {{ request('course_category') == '1' ? 'selected' : '' }}>Pre-sea</option>
                                <option value="2" {{ request('course_category') == '2' ? 'selected' : '' }}>Seafarer</option>
                            </select>
                        </div>
                    </div>

                    {{-- Row 3: Amount Range --}}
                    <div class="row g-3 mb-4">
                        <div class="col-6 col-md-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase" style="letter-spacing:.05em;">Min Amount (₹)</label>
                            <input type="number" name="min_amount" min="0" step="0.01"
                                   class="form-control form-control-sm"
                                   placeholder="0.00"
                                   value="{{ request('min_amount') }}">
                        </div>

                        <div class="col-6 col-md-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase" style="letter-spacing:.05em;">Max Amount (₹)</label>
                            <input type="number" name="max_amount" min="0" step="0.01"
                                   class="form-control form-control-sm"
                                   placeholder="99999.00"
                                   value="{{ request('max_amount') }}">
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="d-flex gap-2 flex-wrap">
                        <button type="submit" class="btn btn-primary btn-sm px-4">
                            <i class="bi bi-search me-1"></i> Apply Filters
                        </button>
                        <a href="{{ url()->current() }}" class="btn btn-outline-secondary btn-sm px-4">
                            <i class="bi bi-x-circle me-1"></i> Clear All
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
    {{-- =================== END FILTER PANEL =================== --}}

    {{-- Active Filter Tags --}}
    @php
        $activeFilters = array_filter([
            'from_date'       => request('from_date')       ? 'From: ' . request('from_date') : null,
            'to_date'         => request('to_date')         ? 'To: '   . request('to_date')   : null,
            'bill_no'         => request('bill_no')         ? 'Bill: '  . request('bill_no')  : null,
            'application_no'  => request('application_no')  ? 'App No: '. request('application_no') : null,
            'course_category' => request('course_category') ? 'Category: '. (request('course_category') == 1 ? 'Pre-sea' : 'Seafarer') : null,
            'min_amount'      => request('min_amount')      ? 'Min: ₹'  . request('min_amount') : null,
            'max_amount'      => request('max_amount')      ? 'Max: ₹'  . request('max_amount') : null,
            'quick_date'      => request('quick_date')      ? 'Preset: '. ucwords(str_replace('_',' ', request('quick_date'))) : null,
        ]);
    @endphp

    @if(count($activeFilters))
    <div class="d-flex flex-wrap gap-2 mb-3 align-items-center">
        <span class="small text-muted fw-semibold">Active filters:</span>
        @foreach($activeFilters as $key => $label)
            @php
                $removeUrl = request()->except($key);
                // also remove quick_date when removing a date field
                if(in_array($key,['from_date','to_date'])) $removeUrl = array_diff_key($removeUrl, ['quick_date'=>'']);
            @endphp
            <a href="{{ url()->current() . '?' . http_build_query($removeUrl) }}"
               class="badge text-bg-primary text-decoration-none d-inline-flex align-items-center gap-1 px-2 py-1" style="font-size:.78rem;">
                {{ $label }} <i class="bi bi-x-lg" style="font-size:.6rem;"></i>
            </a>
        @endforeach
        <a href="{{ url()->current() }}" class="small text-danger text-decoration-none ms-1">Clear all</a>
    </div>
    @endif

    {{-- Table --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <span class="fw-semibold">
                Payment History
                <span class="text-muted fw-normal small ms-1">({{ $studentPayments->count() }})</span>
            </span>
        </div>

        @if($studentPayments->isEmpty())
            <div class="card-body text-center py-5">
                <i class="bi bi-people fs-1 text-muted d-block mb-3"></i>
                <p class="text-muted mb-3">No payments found for the selected filters.</p>
                <a href="{{ url()->current() }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-x-circle me-1"></i> Clear Filters
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Application No</th>
                            <th>Bill No</th>
                            <th>Amount</th>
                            <th>Paid Date</th>
                            <th>Document</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $i = 1; @endphp
                        @foreach($studentPayments as $studentPayment)
                        <tr>
                            <td class="text-muted small">{{ $i++ }}</td>
                            <td class="small text-muted">
                                @if($studentPayment?->application?->course?->course_category_id == 1)
                                    <a href="/application/{{ $studentPayment->application?->id }}">{{ $studentPayment->application?->application_number }}</a>
                                @else
                                    <a href="/seafarer-applications/{{ $studentPayment->application?->id }}">{{ $studentPayment->application?->application_number }}</a>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $studentPayment->bill_no }}</td>
                            <td class="small text-muted">{{ $studentPayment->paid_amount ?? 0.00 }}</td>
                            <td class="small text-muted">{{ $studentPayment->paid_date }}</td>
                            <td class="small text-muted">
                                <a href="{{ $studentPayment->document_path }}" download>Download</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($studentPayments->hasPages())
            <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small class="text-muted">
                    Showing {{ $studentPayments->firstItem() }}–{{ $studentPayments->lastItem() }} of {{ $studentPayments->total() }}
                </small>
                {{ $studentPayments->withQueryString()->links() }}
            </div>
            @endif
        @endif
    </div>
</div>

{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Delete User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-muted pt-0">
                Delete user <strong id="deleteUserName" class="text-dark"></strong>?
                This action cannot be undone.
            </div>
            <div class="modal-footer border-0">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

</div>
</main>

@section('js')
<script>
/* ── Filter panel toggle ── */
function toggleFilterPanel() {
    const panel   = document.getElementById('filterPanel');
    const chevron = document.getElementById('filterChevron');
    panel.classList.toggle('collapse');
    chevron.classList.toggle('bi-chevron-down');
    chevron.classList.toggle('bi-chevron-up');
}

/* Auto-open panel if filters are active */
document.addEventListener('DOMContentLoaded', function () {
    const hasActive = {{ count($activeFilters) > 0 ? 'true' : 'false' }};
    const badge     = document.getElementById('activeFilterBadge');
    const chevron   = document.getElementById('filterChevron');
    if (hasActive) {
        badge.style.display = 'inline-flex';
        chevron.classList.remove('bi-chevron-down');
        chevron.classList.add('bi-chevron-up');
    }
});

/* ── Quick date preset → fill from/to date inputs ── */
function applyQuickDate(value) {
    const fromInput = document.getElementById('fromDate');
    const toInput   = document.getElementById('toDate');
    const today     = new Date();

    const fmt = d => d.toISOString().split('T')[0];

    let from, to;
    switch (value) {
        case 'today':
            from = to = fmt(today); break;
        case 'yesterday':
            const yest = new Date(today); yest.setDate(yest.getDate() - 1);
            from = to = fmt(yest); break;
        case 'this_week':
            const weekStart = new Date(today);
            weekStart.setDate(today.getDate() - today.getDay());
            from = fmt(weekStart); to = fmt(today); break;
        case 'this_month':
            from = fmt(new Date(today.getFullYear(), today.getMonth(), 1));
            to   = fmt(today); break;
        case 'last_month':
            from = fmt(new Date(today.getFullYear(), today.getMonth() - 1, 1));
            to   = fmt(new Date(today.getFullYear(), today.getMonth(), 0)); break;
        case 'this_year':
            from = fmt(new Date(today.getFullYear(), 0, 1));
            to   = fmt(today); break;
        default:
            fromInput.value = ''; toInput.value = ''; return;
    }
    fromInput.value = from;
    toInput.value   = to;
}

/* ── Delete modal ── */
function confirmDelete(url, name) {
    document.getElementById('deleteForm').action = url;
    document.getElementById('deleteUserName').textContent = '"' + name + '"';
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
@endsection
@endsection
