@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Student Dashboard')
@section('content')

@section('css')
<style>
    .stat-card        { border-radius: 14px; border: none; transition: transform .2s, box-shadow .2s; }
    .stat-card:hover  { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.10) !important; }
    .stat-icon        { width: 52px; height: 52px; border-radius: 14px; flex-shrink: 0;
                        display: flex; align-items: center; justify-content: center; font-size: 22px; }
    .chart-card       { border-radius: 14px; border: none; }
    .section-title    { font-size: 14px; font-weight: 700; text-transform: uppercase;
                        letter-spacing: .6px; color: #6c757d; margin-bottom: 14px; }
    .status-dot       { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }
    .activity-item    { border-left: 3px solid #e9ecef; padding-left: 14px; position: relative; }
    .activity-item::before {
        content: ''; position: absolute; left: -6px; top: 4px;
        width: 10px; height: 10px; border-radius: 50%;
        background: #0d6efd; border: 2px solid #fff;
    }
    .pending-row:hover { background: #f8f9fa; }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">

    {{-- ══════════════════════════════════════════════════════════
         HEADER
    ══════════════════════════════════════════════════════ --}}
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-0 fw-bold">Dashboard</h4>
            <p class="text-muted mb-0 small">
                {{ now()->format('l, d F Y') }} · Welcome back, {{ auth()->user()->name ?? 'Admin' }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('application.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-people me-1"></i> Applications
            </a>
            <a href="{{ route('application.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> New Application
            </a>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════
         TOP KPI CARDS
    ══════════════════════════════════════════════════════ --}}
    <div class="row g-3 mb-4">

        {{-- Total Applications --}}
        <div class="col-6 col-md-3">
            <div class="card shadow-sm stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div class="stat-icon bg-primary-subtle">
                        <i class="bi bi-file-earmark-person text-primary"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Applications</div>
                        <div class="fs-3 fw-bold lh-1 mt-1">{{ number_format($appStats['total']) }}</div>
                        <div class="text-muted" style="font-size:11px;">
                            <i class="bi bi-arrow-up text-success"></i>
                            {{ $appStats['today'] }} today
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pending Review --}}
        <div class="col-6 col-md-3">
            <div class="card shadow-sm stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div class="stat-icon bg-warning-subtle">
                        <i class="bi bi-hourglass-split text-warning"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Pending Review</div>
                        <div class="fs-3 fw-bold lh-1 mt-1">
                            {{ number_format($appStats['submitted'] + $appStats['under_review']) }}
                        </div>
                        <div class="text-muted" style="font-size:11px;">
                            {{ $appStats['submitted'] }} submitted · {{ $appStats['under_review'] }} reviewing
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Approved --}}
        <div class="col-6 col-md-3">
            <div class="card shadow-sm stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div class="stat-icon bg-success-subtle">
                        <i class="bi bi-patch-check text-success"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Approved</div>
                        <div class="fs-3 fw-bold lh-1 mt-1">{{ number_format($appStats['approved']) }}</div>
                        <div class="text-muted" style="font-size:11px;">
                            @if($appStats['total'] > 0)
                                {{ round(($appStats['approved'] / $appStats['total']) * 100) }}% approval rate
                            @else
                                No applications yet
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- This Month --}}
        <div class="col-6 col-md-3">
            <div class="card shadow-sm stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div class="stat-icon bg-info-subtle">
                        <i class="bi bi-calendar2-week text-info"></i>
                    </div>
                    <div>
                        <div class="text-muted small">This Month</div>
                        <div class="fs-3 fw-bold lh-1 mt-1">{{ number_format($appStats['this_month']) }}</div>
                        <div class="text-muted" style="font-size:11px;">
                            {{ $appStats['this_week'] }} this week
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ══════════════════════════════════════════════════════════
         STATUS BREAKDOWN ROW
    ══════════════════════════════════════════════════════ --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['label'=>'Draft',        'key'=>'draft',        'color'=>'secondary', 'icon'=>'bi-pencil-square'],
            ['label'=>'Submitted',    'key'=>'submitted',    'color'=>'info',      'icon'=>'bi-send-fill'],
            ['label'=>'Under Review', 'key'=>'under_review', 'color'=>'warning',   'icon'=>'bi-search'],
            ['label'=>'Approved',     'key'=>'approved',     'color'=>'success',   'icon'=>'bi-check-circle-fill'],
            ['label'=>'Rejected',     'key'=>'rejected',     'color'=>'danger',    'icon'=>'bi-x-circle-fill'],
        ] as $s)
        <div class="col-6 col-sm-4 col-md">
            <a href="{{ route('application.index', ['status' => $s['key']]) }}"
               class="text-decoration-none">
                <div class="card border-0 shadow-sm stat-card text-center py-3 px-2 h-100">
                    <div class="fw-bold fs-4 text-{{ $s['color'] }}">
                        {{ number_format($appStats[$s['key']]) }}
                    </div>
                    <div class="d-flex align-items-center justify-content-center gap-1 mt-1">
                        <i class="bi {{ $s['icon'] }} text-{{ $s['color'] }}" style="font-size:12px;"></i>
                        <span class="text-muted small">{{ $s['label'] }}</span>
                    </div>
                    @if($appStats['total'] > 0)
                        <div class="mt-2 px-2">
                            <div class="progress" style="height:4px;border-radius:10px;">
                                <div class="progress-bar bg-{{ $s['color'] }}"
                                     style="width:{{ round(($appStats[$s['key']] / $appStats['total']) * 100) }}%">
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </a>
        </div>
        @endforeach
    </div>

    {{-- ══════════════════════════════════════════════════════════
         CHARTS ROW
    ══════════════════════════════════════════════════════ --}}
    <div class="row g-4 mb-4">

        {{-- Monthly Applications Bar Chart --}}
        <div class="col-lg-8">
            <div class="card shadow-sm chart-card h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-bar-chart-fill text-primary me-2"></i>
                        Monthly Applications (Last 6 Months)
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="monthlyChart" height="100"></canvas>
                </div>
            </div>
        </div>

        {{-- Status Donut Chart --}}
        <div class="col-lg-4">
            <div class="card shadow-sm chart-card h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-pie-chart-fill text-primary me-2"></i>
                        Status Distribution
                    </h6>
                </div>
                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                    <canvas id="statusChart" style="max-height:200px;"></canvas>
                    <div class="mt-3 w-100">
                        @foreach($statusDistribution as $s)
                        @if($s['count'] > 0)
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <div class="d-flex align-items-center gap-2">
                                <span class="status-dot" style="background:{{ $s['color'] }};"></span>
                                <span class="small">{{ $s['label'] }}</span>
                            </div>
                            <span class="small fw-bold">{{ $s['count'] }}</span>
                        </div>
                        @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ══════════════════════════════════════════════════════════
         CONTENT + DEMOGRAPHICS ROW
    ══════════════════════════════════════════════════════ --}}
    <div class="row g-4 mb-4">

        {{-- Applications by Course --}}
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-mortarboard text-primary me-2"></i>
                        Applications by Course
                    </h6>
                </div>
                <div class="card-body py-2">
                    @forelse($byCourse as $row)
                    @php
                        $pct = $appStats['total'] > 0 ? round(($row->total / $appStats['total']) * 100) : 0;
                    @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small fw-semibold text-truncate" style="max-width:220px;">
                                {{ $row->course?->name ?? 'Course ID: '.$row->course_id }}
                            </span>
                            <span class="small fw-bold text-muted ms-2">{{ $row->total }}</span>
                        </div>
                        <div class="progress" style="height:6px;border-radius:10px;">
                            <div class="progress-bar bg-primary" style="width:{{ $pct }}%;border-radius:10px;"></div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted py-4">No applications yet.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Demographics --}}
        <div class="col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-gender-ambiguous text-primary me-2"></i>
                        Gender Breakdown
                    </h6>
                </div>
                <div class="card-body">
                    @php
                        $gTotal = $genderBreakdown->sum();
                        $gColors = ['male'=>'primary','female'=>'danger','other'=>'secondary'];
                    @endphp
                    @forelse($genderBreakdown as $gender => $count)
                    @php $gpct = $gTotal > 0 ? round(($count/$gTotal)*100) : 0; @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="small fw-semibold text-capitalize">{{ $gender ?: 'Unknown' }}</span>
                            <span class="small text-muted">{{ $count }} ({{ $gpct }}%)</span>
                        </div>
                        <div class="progress" style="height:8px;border-radius:10px;">
                            <div class="progress-bar bg-{{ $gColors[$gender] ?? 'secondary' }}"
                                 style="width:{{ $gpct }}%;border-radius:10px;"></div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted py-4 small">No data available.</div>
                    @endforelse

                    <hr>
                    <p class="section-title mb-2">Community</p>
                    @forelse($communityBreakdown as $community => $count)
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small text-truncate" style="max-width:130px;">{{ $community ?: 'Unknown' }}</span>
                        <span class="badge bg-secondary-subtle text-secondary border">{{ $count }}</span>
                    </div>
                    @empty
                    <div class="text-muted small text-center">No data.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Content Stats --}}
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-grid-fill text-primary me-2"></i>
                        Content Overview
                    </h6>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach([
                            ['label'=>'Total Students',  'value'=>$contentStats['students_total'],
                             'icon'=>'bi-people-fill',   'color'=>'primary',
                             'url'=> '#'],
                            ['label'=>'News Articles',   'value'=>$contentStats['news_total'],
                             'icon'=>'bi-newspaper',     'color'=>'info',
                             'sub'=> $contentStats['news_active'].' active',
                             'url'=> route('news.index')],
                            ['label'=>'Gallery Photos',  'value'=>$contentStats['gallery_total'],
                             'icon'=>'bi-images',        'color'=>'success',
                             'sub'=> $contentStats['gallery_active'].' visible',
                             'url'=> route('gallery.index')],
                            ['label'=>'Draft Applications','value'=>$appStats['draft'],
                             'icon'=>'bi-pencil-square', 'color'=>'warning',
                             'sub'=> 'Not submitted',
                             'url'=> route('application.index', ['status'=>'draft'])],
                        ] as $item)
                        <li class="list-group-item px-4 py-3">
                            <a href="{{ $item['url'] }}" class="text-decoration-none">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-3 bg-{{ $item['color'] }}-subtle
                                                    d-flex align-items-center justify-content-center"
                                             style="width:38px;height:38px;">
                                            <i class="bi {{ $item['icon'] }} text-{{ $item['color'] }}"></i>
                                        </div>
                                        <div>
                                            <div class="small fw-semibold text-dark">{{ $item['label'] }}</div>
                                            @if(!empty($item['sub']))
                                                <div class="text-muted" style="font-size:11px;">{{ $item['sub'] }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    <span class="fw-bold fs-5 text-{{ $item['color'] }}">
                                        {{ number_format($item['value']) }}
                                    </span>
                                </div>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

    </div>

    {{-- ══════════════════════════════════════════════════════════
         PENDING REVIEW + RECENT APPLICATIONS
    ══════════════════════════════════════════════════════ --}}
    <div class="row g-4 mb-4">

        {{-- Needs Action: Submitted Applications --}}
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-bell-fill text-warning me-2"></i>
                        Needs Action
                        @if($appStats['submitted'] > 0)
                            <span class="badge bg-warning text-dark ms-1">{{ $appStats['submitted'] }}</span>
                        @endif
                    </h6>
                    <a href="{{ route('application.index', ['status'=>'submitted']) }}"
                       class="btn btn-sm btn-outline-warning">View All</a>
                </div>
                @if($pendingReview->isEmpty())
                    <div class="card-body text-center py-4">
                        <i class="bi bi-check2-circle fs-2 text-success d-block mb-2"></i>
                        <p class="text-muted small mb-0">All caught up! No pending reviews.</p>
                    </div>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($pendingReview as $app)
                        <li class="list-group-item px-3 py-3 pending-row">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div class="overflow-hidden">
                                    <div class="fw-semibold small text-truncate">
                                        {{ $app->first_name }} {{ $app->last_name }}
                                    </div>
                                    <div class="text-muted" style="font-size:11px;">
                                        {{ $app->course?->name ?? 'N/A' }} ·
                                        {{ $app->created_at->diffForHumans() }}
                                    </div>
                                    <code style="font-size:10px;">{{ $app->application_number }}</code>
                                </div>
                                <div class="d-flex flex-column gap-1">
                                    <a href="{{ route('application.show', $app) }}"
                                       class="btn btn-sm btn-outline-primary px-2 py-1"
                                       style="font-size:11px;">
                                        Review
                                    </a>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        {{-- Recent Applications --}}
        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-clock-history text-primary me-2"></i>
                        Recent Applications
                    </h6>
                    <a href="{{ route('application.index') }}"
                       class="btn btn-sm btn-outline-secondary">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size:13px;">
                        <thead class="table-light">
                            <tr>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Status</th>
                                <th>Applied</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentApplications as $app)
                            @php
                                $sc = match($app->status) {
                                    'approved'     => 'success',
                                    'under_review' => 'warning',
                                    'submitted'    => 'info',
                                    'rejected'     => 'danger',
                                    default        => 'secondary',
                                };
                            @endphp
                            <tr>
                                <td>
                                    <div class="fw-semibold text-truncate" style="max-width:130px;">
                                        {{ $app->first_name }} {{ $app->last_name }}
                                    </div>
                                    <div class="text-muted" style="font-size:11px;">
                                        {{ $app->email }}
                                    </div>
                                </td>
                                <td class="text-truncate" style="max-width:120px;">
                                    {{ $app->course?->name ?? 'N/A' }}
                                </td>
                                <td>
                                    <span class="badge bg-{{ $sc }}-subtle text-{{ $sc }}
                                                 border border-{{ $sc }}-subtle">
                                        {{ ucfirst(str_replace('_', ' ', $app->status)) }}
                                    </span>
                                </td>
                                <td class="text-muted text-nowrap">
                                    {{ $app->created_at->format('d M') }}
                                </td>
                                <td>
                                    <a href="{{ route('application.show', $app) }}"
                                       class="btn btn-sm btn-outline-secondary px-2 py-1"
                                       style="font-size:11px;">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No applications yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    {{-- ══════════════════════════════════════════════════════════
         QUICK ACTIONS + RECENT NEWS
    ══════════════════════════════════════════════════════ --}}
    <div class="row g-4 mb-4">

        {{-- Quick Actions --}}
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-lightning-fill text-primary me-2"></i>Quick Actions
                    </h6>
                </div>
                <div class="card-body d-flex flex-column gap-2">
                    @foreach([
                        ['icon'=>'bi-person-plus-fill',    'color'=>'primary',   'label'=>'New Application',      'url'=> route('application.create')],
                        ['icon'=>'bi-newspaper',           'color'=>'info',      'label'=>'Add News Article',     'url'=> route('news.create')],
                        ['icon'=>'bi-images',              'color'=>'success',   'label'=>'Upload Gallery Photo', 'url'=> route('gallery.create')],
                        ['icon'=>'bi-calendar2-event',     'color'=>'warning',   'label'=>'Create Event',         'url'=> route('events.create')],
                        ['icon'=>'bi-people-fill',         'color'=>'secondary', 'label'=>'View All Applications','url'=> route('application.index')],
                    ] as $action)
                    <a href="{{ $action['url'] }}"
                       class="btn btn-outline-{{ $action['color'] }} text-start d-flex align-items-center gap-2">
                        <i class="bi {{ $action['icon'] }}"></i>
                        {{ $action['label'] }}
                    </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Recent News --}}
        <div class="col-lg-8">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-newspaper text-primary me-2"></i>Recent News
                    </h6>
                    <div class="d-flex gap-2">
                        <a href="{{ route('news.create') }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-plus-lg me-1"></i> Add
                        </a>
                        <a href="{{ route('news.index') }}" class="btn btn-sm btn-outline-secondary">
                            View All
                        </a>
                    </div>
                </div>
                @if($recentNews->isEmpty())
                    <div class="card-body text-center py-4">
                        <i class="bi bi-newspaper fs-2 text-muted d-block mb-2"></i>
                        <p class="text-muted small mb-2">No news articles yet.</p>
                        <a href="{{ route('news.create') }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-plus-lg me-1"></i> Add Article
                        </a>
                    </div>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($recentNews as $item)
                        <li class="list-group-item px-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                @if($item->featured_image)
                                    <img src="{{ asset('storage/'.$item->featured_image) }}"
                                         class="rounded border flex-shrink-0"
                                         style="width:46px;height:46px;object-fit:cover;" alt="">
                                @else
                                    <div class="rounded bg-primary-subtle border flex-shrink-0
                                                d-flex align-items-center justify-content-center"
                                         style="width:46px;height:46px;">
                                        <i class="bi bi-newspaper text-primary"></i>
                                    </div>
                                @endif
                                <div class="flex-grow-1 overflow-hidden">
                                    <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                        @if($item->category)
                                            <span class="badge bg-primary-subtle text-primary
                                                         border border-primary-subtle"
                                                  style="font-size:10px;">{{ $item->category }}</span>
                                        @endif
                                        <span class="badge
                                            {{ $item->status === 'active'
                                                ? 'bg-success-subtle text-success border border-success-subtle'
                                                : 'bg-secondary-subtle text-secondary border' }}"
                                              style="font-size:10px;">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </div>
                                    <div class="fw-semibold small text-truncate">{{ $item->title }}</div>
                                    <div class="text-muted" style="font-size:11px;">
                                        {{ $item->date?->format('d M Y') ?? $item->created_at->format('d M Y') }}
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <a href="{{ route('news.edit', $item) }}"
                                       class="btn btn-sm btn-outline-primary px-2 py-1"
                                       style="font-size:11px;">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

    </div>

</div>
</div>
</main>
@endsection

@section('js')

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// ── Monthly Bar Chart ──────────────────────────────────────────
const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
new Chart(monthlyCtx, {
    type: 'bar',
    data: {
        labels : @json(collect($monthlyData)->pluck('label')),
        datasets: [{
            label          : 'Applications',
            data           : @json(collect($monthlyData)->pluck('count')),
            backgroundColor: 'rgba(13,110,253,.15)',
            borderColor    : 'rgba(13,110,253,.8)',
            borderWidth    : 2,
            borderRadius   : 8,
            borderSkipped  : false,
        }],
    },
    options: {
        responsive   : true,
        maintainAspectRatio: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ' ' + ctx.parsed.y + ' applications',
                },
            },
        },
        scales: {
            y: {
                beginAtZero : true,
                ticks       : { stepSize: 1, precision: 0 },
                grid        : { color: 'rgba(0,0,0,.05)' },
            },
            x: {
                grid: { display: false },
            },
        },
    },
});

// ── Status Donut Chart ─────────────────────────────────────────
const statusData   = @json($statusDistribution);
const filteredData = statusData.filter(s => s.count > 0);

if (filteredData.length > 0) {
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels  : filteredData.map(s => s.label),
            datasets: [{
                data           : filteredData.map(s => s.count),
                backgroundColor: filteredData.map(s => s.color),
                borderWidth    : 3,
                borderColor    : '#fff',
                hoverOffset    : 6,
            }],
        },
        options: {
            responsive : true,
            cutout     : '68%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ' ' + ctx.label + ': ' + ctx.parsed + ' applications',
                    },
                },
            },
        },
    });
} else {
    document.getElementById('statusChart').closest('.card-body').innerHTML =
        '<div class="text-center text-muted py-4"><i class="bi bi-pie-chart fs-2 d-block mb-2"></i><p class="small">No data yet.</p></div>';
}
</script>
@endsection
