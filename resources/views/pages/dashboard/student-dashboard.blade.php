@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
{{--  @section('pagetitle', 'Student Dashboard')  --}}
@section('content')
<style>
    .detail-card {
    border: 1px solid #e9ecef;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 24px;
    box-shadow: 0 1px 4px rgba(0,0,0,.05);
}
.detail-card-header {
    background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
    color: #fff;
    padding: 13px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-weight: 600;
    font-size: 14px;
}
.detail-card-header .edit-link {
    font-size: 12px;
    font-weight: 400;
    color: rgba(255,255,255,.85);
    text-decoration: none;
    background: rgba(255,255,255,.15);
    padding: 3px 10px;
    border-radius: 20px;
    transition: background .2s;
}
.detail-card-header .edit-link:hover { background: rgba(255,255,255,.25); color: #fff; }
.detail-card-body { padding: 22px 20px; background: #fff; }

    /* ── Step tracker ── */
.step-tracker { display: flex; gap: 0; margin-bottom: 0; }
.step-dot {
    flex: 1; text-align: center; padding: 8px 4px;
    font-size: 11px; color: #6c757d; position: relative;
}
.step-dot:not(:last-child)::after {
    content: ''; position: absolute; top: 16px; left: 50%; right: -50%;
    height: 2px; background: #dee2e6;
}
.step-dot.done:not(:last-child)::after { background: #0d6efd; }
.step-dot-icon {
    width: 32px; height: 32px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; margin: 0 auto 4px;
    border: 2px solid #dee2e6; background: #fff; color: #adb5bd;
    position: relative; z-index: 1;
}
.step-dot.done  .step-dot-icon { border-color: #0d6efd; background: #0d6efd; color: #fff; }
.step-dot.current .step-dot-icon { border-color: #0d6efd; color: #0d6efd; background: #e7f1ff; }

/* ── Timeline ── */
.timeline { border-left: 2px solid #e9ecef; padding-left: 20px; margin-left: 8px; }
.timeline-item { position: relative; margin-bottom: 16px; }
.timeline-item:last-child { margin-bottom: 0; }
.timeline-item::before {
    content: ''; position: absolute; left: -26px; top: 4px;
    width: 10px; height: 10px; border-radius: 50%;
    background: #0d6efd; border: 2px solid #fff;
    box-shadow: 0 0 0 2px #0d6efd;
}
.timeline-date { font-size: 11px; color: #6c757d; }
.timeline-text { font-size: 13px; color: #343a40; }
</style>
<div class="container-fluid px-4">

    {{-- ══════════════════════════════════════════════════════════
         WELCOME HEADER
    ══════════════════════════════════════════════════════════ --}}
    <div class="card border-0 shadow-sm mb-4 overflow-hidden">
        <div style="background:linear-gradient(135deg,#1a1a2e 0%,#16213e 55%,#0f3460 100%);">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 p-4">

                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-white d-flex align-items-center justify-content-center
                                fw-bold text-primary flex-shrink-0"
                         style="width:60px;height:60px;font-size:22px;">
                        {{ strtoupper(substr($student->name ?? 'S', 0, 1)) }}
                    </div>
                    <div>
                        <h5 class="mb-1 fw-bold text-white">
                            Welcome, {{ $student->name ?? 'Student' }} 👋
                        </h5>
                        <div class="text-white text-opacity-75 small">
                            {{ $student->email }}
                        </div>
                        <div class="mt-1 d-flex gap-2 flex-wrap">
                            <span class="badge bg-white bg-opacity-15 text-danger border border-white border-opacity-25" >
                                <i class="bi bi-layers me-1"></i>
                                {{ $allStats['total'] }} Application{{ $allStats['total'] !== 1 ? 's' : '' }}
                            </span>
                            @if($allStats['approved'] > 0)
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i>
                                    {{ $allStats['approved'] }} Approved
                                </span>
                            @endif
                            @if($allStats['under_review'] > 0)
                                <span class="badge bg-warning text-dark">
                                    <i class="bi bi-hourglass-split me-1"></i>
                                    {{ $allStats['under_review'] }} Under Review
                                </span>
                            @endif
                            @if($allStats['rejected'] > 0)
                                <span class="badge bg-danger">
                                    <i class="bi bi-x-circle me-1"></i>
                                    {{ $allStats['rejected'] }} Rejected
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <a href="/student-courses" class="btn btn-light btn-sm fw-semibold">
                    <i class="bi bi-plus-lg me-1"></i> Apply for Another Course
                </a>

            </div>

            {{-- Profile completion bar --}}
            @if($application)
            <div class="px-4 pb-3">
                <div class="d-flex justify-content-between mb-1">
                    <span class="small text-white text-opacity-75">
                        Profile Completion
                        <span class="text-white fw-semibold ms-1">
                            ({{ $application->application_number }})
                        </span>
                    </span>
                    <span class="small fw-bold
                        {{ $profilePct >= 80 ? 'text-success' : ($profilePct >= 50 ? 'text-warning' : 'text-danger') }}">
                        {{ $profilePct }}%
                    </span>
                </div>
                <div class="progress" style="height:6px;border-radius:10px;background:rgba(255,255,255,.2);">
                    <div class="progress-bar
                        {{ $profilePct >= 80 ? 'bg-success' : ($profilePct >= 50 ? 'bg-warning' : 'bg-danger') }}"
                         style="width:{{ $profilePct }}%;border-radius:10px;transition:width 1.2s ease;">
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════
         APPLICATION TABS (shown only when multiple applications)
    ══════════════════════════════════════════════════════════ --}}
    @if($applications->count() > 1)
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-layers text-primary me-2"></i>
                    Your Applications
                    <span class="badge bg-primary ms-1">{{ $applications->count() }}</span>
                </h6>
                <a href="/student-courses" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-plus-lg me-1"></i> New Application
                </a>
            </div>

            {{-- Application Cards --}}
            <div class="row g-2">
                @foreach($applications as $app)
                @php
                    $isSelected = $application?->id === $app->id;
                    $statusColor = match($app->status) {
                        'approved'     => 'success',
                        'under_review' => 'warning',
                        'submitted'    => 'info',
                        'rejected'     => 'danger',
                        default        => 'secondary',
                    };
                    $statusIcon = match($app->status) {
                        'approved'     => 'bi-patch-check-fill',
                        'under_review' => 'bi-hourglass-split',
                        'submitted'    => 'bi-send-fill',
                        'rejected'     => 'bi-x-circle-fill',
                        default        => 'bi-pencil-square',
                    };
                @endphp
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ route('student.student-dashboard', ['app_id' => $app->id]) }}"
                       class="text-decoration-none">
                        <div class="rounded-3 p-3 border h-100 d-flex align-items-center gap-3
                                    {{ $isSelected
                                        ? 'border-primary bg-primary-subtle'
                                        : 'border-secondary-subtle bg-light' }}"
                             style="transition:.2s;">

                            {{-- Status icon --}}
                            <div class="rounded-circle bg-{{ $statusColor }}-subtle
                                        d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width:42px;height:42px;">
                                <i class="bi {{ $statusIcon }} text-{{ $statusColor }}"></i>
                            </div>

                            <div class="overflow-hidden flex-grow-1">
                                <div class="fw-semibold text-truncate small
                                            {{ $isSelected ? 'text-primary' : 'text-dark' }}">
                                    {{ $app->course?->name ?? 'Course ID: '.$app->course_id }}
                                </div>
                                <div class="d-flex align-items-center gap-2 mt-1 flex-wrap">
                                    <span class="badge bg-{{ $statusColor }}-subtle
                                                 text-{{ $statusColor }}
                                                 border border-{{ $statusColor }}-subtle"
                                          style="font-size:10px;">
                                        {{ ucfirst(str_replace('_', ' ', $app->status)) }}
                                    </span>

                                    <span class="text-muted" style="font-size:11px;">
                                        {{ $app->batch?->batch_name ?? 'Batch: '.$app->batch?->batch_name }}
                                    </span>
                                </div>
                                <div class="text-muted mt-1" style="font-size:10px;">
                                    <i class="bi bi-hash"></i>{{ $app->application_number ?? $application->temp_application_no }}
                                </div>
                            </div>

                            @if($isSelected)
                                <i class="bi bi-check-circle-fill text-primary flex-shrink-0"></i>
                            @endif

                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- ══════════════════════════════════════════════════════════
         NO APPLICATION STATE
    ══════════════════════════════════════════════════════════ --}}
    @if(!$application)
    <div class="card shadow-sm mb-4">
        <div class="card-body text-center py-5">
            <i class="bi bi-journal-plus fs-1 text-muted d-block mb-3"></i>
            <h5 class="fw-bold mb-2">No Application Found</h5>
            <p class="text-muted mb-4">You haven't applied for any course yet. Start your application now!</p>
            <a href="/student-courses" class="btn btn-primary px-5">
                <i class="bi bi-plus-lg me-1"></i> Start Application
            </a>
        </div>
    </div>
    @else

    {{-- ══════════════════════════════════════════════════════════
         NOTIFICATIONS
    ══════════════════════════════════════════════════════════ --}}
    @if(!empty($notifications))
    <div class="mb-4">
        @foreach($notifications as $note)
        <div class="alert alert-{{ $note['type'] }} alert-dismissible fade show
                    d-flex align-items-center gap-2 mb-2 py-2">
            <i class="bi {{ $note['icon'] }} flex-shrink-0"></i>
            <span class="small flex-grow-1">{!! $note['message'] !!}</span>
            @if($note['action'])
                <a href="{{ $note['action']['url'] }}"
                   class="btn btn-sm btn-{{ $note['type'] === 'secondary' ? 'outline-secondary' : $note['type'] }}
                          flex-shrink-0 ms-2">
                    {{ $note['action']['label'] }}
                </a>
            @endif
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endforeach
    </div>
    @endif


    {{-- ══════════════════════════════════════════════════════════
         QUICK INFO CARDS (for selected application)
    ══════════════════════════════════════════════════════════ --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['label'=>'Course',   'value'=>$application->course?->name ?? '—',     'icon'=>'bi-mortarboard-fill',    'color'=>'primary'],
            ['label'=>'Batch',    'value'=>$application->batch?->batch_name ?? '—',      'icon'=>'bi-calendar2-week-fill', 'color'=>'success'],
            ['label'=>'Fees',     'value'=>'₹'.number_format($application->admission_fees ?? 0), 'icon'=>'bi-currency-rupee',    'color'=>'warning'],
            ['label'=>'Duration', 'value'=>$application->duration ?? '—',           'icon'=>'bi-clock-fill',          'color'=>'info'],
        ] as $card)
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-{{ $card['color'] }}-subtle flex-shrink-0
                                d-flex align-items-center justify-content-center"
                         style="width:46px;height:46px;">
                        <i class="bi {{ $card['icon'] }} text-{{ $card['color'] }} fs-5"></i>
                    </div>
                    <div class="overflow-hidden">
                        <div class="text-muted small">{{ $card['label'] }}</div>
                        <div class="fw-bold text-truncate">{{ $card['value'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ══════════════════════════════════════════════════════════
         APPLICATION STATUS TRACKER
    ══════════════════════════════════════════════════════════ --}}

    @if($application->course?->course_category_id == 1)
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h6 class="mb-0 fw-semibold">
                <i class="bi bi-clipboard2-check text-primary me-2"></i>
                Application Status
                @if($applications->count() > 1)
                    <span class="text-muted fw-normal small ms-2">
                        — {{ $application->course?->name ?? $application->application_number }}
                    </span>
                @endif
            </h6>
            <span class="badge
                @if($application->status === 'approved')     bg-success
                @elseif($application->status === 'rejected') bg-danger
                @elseif($application->status === 'under_review') bg-warning text-dark
                @elseif($application->status === 'submitted')    bg-info text-dark
                @else bg-secondary @endif
                px-3 py-2" style="font-size:12px;">
                {{ ucfirst(str_replace('_', ' ', $application->status)) }}
            </span>
        </div>
        <div class="card-body py-4">

            @php
                $steps = [
                    1 => ['label'=>'Applied',      'icon'=>'bi-send-fill',        'desc'=>'Application submitted'],
                    2 => ['label'=>'Docs Submitted','icon'=>'bi-paperclip',       'desc'=>'Documents uploaded'],
                    3 => ['label'=>'Under Review',  'icon'=>'bi-hourglass-split', 'desc'=>'Being reviewed'],
                    4 => ['label'=>$application->status === 'rejected' ? 'Rejected' : 'Approved',
                          'icon'=>$application->status === 'rejected' ? 'bi-x-circle-fill' : 'bi-patch-check-fill',
                          'desc'=>$application->status === 'rejected' ? 'Not approved' : 'Approved!'],
                    5 => ['label'=>'Enrolled',      'icon'=>'bi-mortarboard-fill','desc'=>'Enrolled in course'],
                ];
                $isRejected = $application->status === 'rejected';
            @endphp

            <div class="position-relative px-2">
                {{-- Background line --}}
                <div class="position-absolute"
                     style="height:3px;background:#e9ecef;top:21px;left:10%;right:10%;z-index:0;"></div>
                {{-- Progress line --}}
                <div class="position-absolute"
                     style="height:3px;
                            background: {{ $isRejected ? '#dc3545' : '#0d6efd' }};
                            top:21px;left:10%;z-index:1;
                            width:{{ max(0, ($currentStep - 1) / 4 * 80) }}%;
                            transition:width 1.2s ease;"></div>

                <div class="d-flex justify-content-between position-relative">
                    @foreach($steps as $num => $step)
                    @php
                        $done    = $num < $currentStep;
                        $current = $num === $currentStep;
                        $isRejectStep = $isRejected && $num === 4;
                    @endphp
                    <div class="d-flex flex-column align-items-center" style="width:20%;z-index:2;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center mb-2
                                    @if($isRejectStep)   bg-danger text-white
                                    @elseif($done)        bg-primary text-white
                                    @elseif($current)     bg-primary text-white
                                    @else                 bg-white border border-2 border-secondary-subtle text-muted
                                    @endif"
                             style="width:44px;height:44px;
                                    @if($current && !$isRejectStep) box-shadow:0 0 0 5px rgba(13,110,253,.15); @endif
                                    @if($isRejectStep) box-shadow:0 0 0 5px rgba(220,53,69,.15); @endif">
                            @if($done && !$isRejectStep)
                                <i class="bi bi-check-lg fs-5"></i>
                            @else
                                <i class="bi {{ $step['icon'] }}"></i>
                            @endif
                        </div>
                        <div class="text-center" style="font-size:11px;">
                            <div class="fw-semibold
                                @if($isRejectStep)  text-danger
                                @elseif($current)   text-primary
                                @else               text-muted @endif">
                                {{ $step['label'] }}
                            </div>
                            @if($current || $isRejectStep)
                                <span class="badge mt-1
                                    {{ $isRejectStep ? 'bg-danger-subtle text-danger border border-danger-subtle' : 'bg-primary-subtle text-primary border border-primary-subtle' }}"
                                    style="font-size:9px;">
                                    {{ $isRejectStep ? 'Rejected' : 'Current' }}
                                </span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Rejected notice --}}
            @if($isRejected)
            <div class="alert alert-danger d-flex align-items-center gap-2 mt-4 mb-0">
                <i class="bi bi-x-circle-fill flex-shrink-0"></i>
                <div class="small">
                    <strong>Application Not Approved.</strong>
                    Your application for <strong>{{ $application->course?->name }}</strong> was not approved.
                    You may apply for a different course.
                    <a href="{{ route('application.create') }}" class="alert-link ms-1">Apply again →</a>
                </div>
            </div>
            @endif

            @if($application->status === 'approved')
            <div class="alert alert-success d-flex align-items-center gap-2 mt-4 mb-0">
                <i class="bi bi-patch-check-fill flex-shrink-0 fs-5"></i>
                <div class="small">
                    <strong>Congratulations!</strong>
                    Your application for <strong>{{ $application->course?->name }}</strong> has been approved.
                    Please complete the fee payment and enrollment formalities.
                </div>
            </div>
            @endif


            <div class="text-center mt-3">
                <small class="text-muted">
                    Applied on <strong>{{ $application->created_at->format('d M Y') }}</strong>
                    · Last updated <strong>{{ $application->updated_at->diffForHumans() }}</strong>
                    @if($application->course?->course_category_id == 1)
                    · <a href="{{ route('application.show', $application) }}" class="text-primary">
                        View full application →
                    </a>
                    @else
                    · <a href='/seafarer-applications/{{ $application->id }}' class="text-primary">
                        View full application →
                    </a>
                    @endif

                </small>
            </div>

        </div>
    </div>
    @else
     <div class="detail-card h-100 mb-4">
                <div class="detail-card-header">
                   Application Status
                @if($applications->count() > 1)
                    <span class="text-muted fw-normal small ms-2">
                        — {{ $application->course?->name ?? $application->application_number }}
                    </span>
                @endif
                </div>
                <div class="detail-card-body">
                    @php
                        $currentStep = $application->current_step ?? 1;
                        $stepLabels  = ['Personal Details', 'Document Details', 'Upload Documents', 'Declaration'];
                        $completedCount = $currentStep - 1;
                        $progressPct = round(min($completedCount, 3) / 3 * 100);
                    @endphp

                    <div class="step-tracker mb-3">
                        @foreach ($stepLabels as $i => $label)
                            @php
                                $sNum = $i + 1;
                                $isDone    = $sNum < $currentStep;
                                $isCurrent = $sNum === $currentStep;
                                $dotClass  = $isDone ? 'done' : ($isCurrent ? 'current' : '');
                            @endphp
                            <div class="step-dot {{ $dotClass }}">
                                <div class="step-dot-icon">
                                    @if ($isDone)
                                        <i class="bi bi-check-lg"></i>
                                    @else
                                        {{ $sNum }}
                                    @endif
                                </div>
                                <div style="font-size:11px;">{{ $label }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted small">{{ $completedCount }}/3 steps completed</span>
                        <span class="text-muted small fw-semibold">{{ $progressPct }}%</span>
                    </div>
                    <div class="progress" style="height: 6px; border-radius: 4px;">
                        <div class="progress-bar bg-primary" style="width: {{ $progressPct }}%"></div>
                    </div>
                    <div class="text-center mt-3">
                <small class="text-muted">
                    Applied on <strong>{{ $application->created_at->format('d M Y') }}</strong>
                    · Last updated <strong>{{ $application->updated_at->diffForHumans() }}</strong>
                    @if($application->course?->course_category_id == 1)
                    · <a href="{{ route('application.show', $application) }}" class="text-primary">
                        View full application →
                    </a>
                    @else
                    · <a href='/seafarer-applications/{{ $application->id }}' class="text-primary">
                        View full application →
                    </a>
                    @endif

                </small>
            </div>
                </div>
            </div>
    @endif



    {{-- ══════════════════════════════════════════════════════════
         ALL APPLICATIONS MINI TABLE (when multiple)
    ══════════════════════════════════════════════════════════ --}}
    @if($applications->count() > 1)
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-semibold">
                <i class="bi bi-table text-primary me-2"></i>All Applications Overview
            </h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>App No.</th>
                        <th>Course</th>
                        <th>Batch</th>
                        <th>Applied</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($applications as $app)
                    @php
                        $sc = match($app->status) {
                            'approved'     => 'success',
                            'under_review' => 'warning',
                            'submitted'    => 'info',
                            'rejected'     => 'danger',
                            default        => 'secondary',
                        };
                    @endphp
                    <tr class="{{ $application->id === $app->id ? 'table-primary' : '' }}">
                        <td>
                            <code class="small">{{ $app->application_number ?? $app->temp_application_no }}</code>
                            @if($application->id === $app->id)
                                <span class="badge bg-primary ms-1" style="font-size:9px;">Viewing</span>
                            @endif
                        </td>
                        <td class="fw-semibold small">
                            {{ $app->course?->name ?? 'Course ID: '.$app->course_id }}
                        </td>
                        <td class="small text-muted">
                            {{ $app->batch?->name ?? 'Batch: '.$app->batch_id }}
                        </td>
                        <td class="small text-muted text-nowrap">
                            {{ $app->created_at->format('d M Y') }}
                        </td>
                        <td>
                            <span class="badge bg-{{ $sc }}-subtle text-{{ $sc }} border border-{{ $sc }}-subtle">
                                {{ ucfirst(str_replace('_', ' ', $app->status)) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('student.student-dashboard', ['app_id' => $app->id]) }}"
                                   class="btn btn-outline-secondary" title="View in Dashboard">
                                    <i class="bi bi-speedometer2"></i>
                                </a>

                                @if($app->course?->course_category_id == 1)
                                    <a href="{{ route('application.show', $app) }}"
                                         class="btn btn-outline-secondary" title="View Application">
                                         <i class="bi bi-eye"></i>
                                     </a>
                                     @else
                                      <a href="/seafarer-applications/{{ $app->id }}"
                                         class="btn btn-outline-secondary" title="View Application">
                                         <i class="bi bi-eye"></i>
                                     </a>
                                @endif

                                @if(in_array($app->status, ['draft']))
                                <a href="{{ route('application.edit', [$app, 'step' => 1]) }}"
                                   class="btn btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ══════════════════════════════════════════════════════════
         DOCUMENTS + UPCOMING DATES ROW
    ══════════════════════════════════════════════════════════ --}}
    <div class="row g-4 mb-4">

        {{-- Document checklist --}}
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-folder2-open text-primary me-2"></i>Documents
                        <small class="text-muted fw-normal small ms-1">
                            ({{ $application->application_number }})
                        </small>
                    </h6>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                        {{ $completedDocs }}/{{ count($documents) }}
                    </span>
                </div>
                <ul class="list-group list-group-flush">
                    @foreach($documents as $doc)
                    @php $uploaded = !empty($application->{$doc['key']}); @endphp
                    <li class="list-group-item d-flex align-items-center justify-content-between py-2 px-3">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi {{ $uploaded ? 'bi-check-circle-fill text-success' : 'bi-circle text-muted' }}"></i>
                            <span class="small {{ $uploaded ? '' : 'text-muted' }}">{{ $doc['label'] }}</span>
                        </div>
                        @if($uploaded)
                            <a href="{{ asset('storage/'.$application->{$doc['key']}) }}" target="_blank"
                               class="badge bg-success-subtle text-success border border-success-subtle text-decoration-none">
                                <i class="bi bi-eye me-1"></i>View
                            </a>
                        @else
                            <a href="{{ route('application.edit', [$application, 'step' => 6]) }}"
                               class="badge bg-danger-subtle text-danger border border-danger-subtle text-decoration-none">
                                <i class="bi bi-upload me-1"></i>Upload
                            </a>
                        @endif
                    </li>
                    @endforeach
                </ul>
                <div class="card-footer bg-white p-2">
                    <a href="{{ route('application.edit', [$application, 'step' => 6]) }}"
                       class="btn btn-sm btn-outline-primary w-100">
                        <i class="bi bi-cloud-upload me-1"></i> Manage Documents
                    </a>
                </div>
            </div>
        </div>

        {{-- Upcoming dates --}}
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-calendar-event text-primary me-2"></i>Upcoming Dates
                    </h6>
                </div>
                <ul class="list-group list-group-flush">
                    @foreach($upcomingDates as $event)
                    <li class="list-group-item px-3 py-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 bg-{{ $event['color'] }}-subtle flex-shrink-0
                                        d-flex align-items-center justify-content-center"
                                 style="width:42px;height:42px;">
                                <div class="text-center lh-1">
                                    <div class="fw-bold text-{{ $event['color'] }}" style="font-size:14px;">
                                        {{ $event['date']->format('d') }}
                                    </div>
                                    <div class="text-{{ $event['color'] }}" style="font-size:9px;text-transform:uppercase;">
                                        {{ $event['date']->format('M') }}
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="small fw-semibold">{{ $event['label'] }}</div>
                                <div class="text-muted" style="font-size:11px;">
                                    {{ $event['date']->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Support card --}}
        <div class="col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-headset text-primary me-2"></i>Support
                    </h6>
                </div>
                <div class="card-body d-flex flex-column gap-3">
                    <div class="text-center p-3 bg-light rounded-3">
                        <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center
                                    mx-auto mb-2 text-white fw-bold"
                             style="width:46px;height:46px;font-size:18px;">A</div>
                        <div class="fw-semibold small">Admissions Team</div>
                        <div class="text-muted" style="font-size:11px;">Mon–Sat, 9am–6pm</div>
                    </div>
                    <a href="tel:+919999999999"
                       class="btn btn-outline-primary btn-sm d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-telephone-fill"></i> +91 99999 99999
                    </a>
                    <a href="https://wa.me/919999999999" target="_blank"
                       class="btn btn-sm d-flex align-items-center justify-content-center gap-2"
                       style="background:#25d366;color:#fff;">
                        <i class="bi bi-whatsapp"></i> WhatsApp Us
                    </a>
                    <a href="mailto:admissions@institute.edu"
                       class="btn btn-outline-secondary btn-sm d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-envelope-fill"></i> Send Email
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════
         LATEST NEWS
    ══════════════════════════════════════════════════════════ --}}
    @if($latestNews->isNotEmpty())
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-semibold">
                <i class="bi bi-megaphone text-primary me-2"></i>Announcements & News
            </h6>
            <a href="{{ route('news.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
        </div>
        <div class="row g-0">
            @foreach($latestNews as $item)
            <div class="col-md-4 {{ !$loop->last ? 'border-end' : '' }}">
                <div class="p-3">
                    <div class="d-flex gap-3 align-items-start">
                        @if($item->featured_image)
                            <img src="{{ asset('storage/'.$item->featured_image) }}"
                                 class="rounded border flex-shrink-0"
                                 style="width:52px;height:52px;object-fit:cover;" alt="">
                        @else
                            <div class="rounded bg-primary-subtle border flex-shrink-0
                                        d-flex align-items-center justify-content-center"
                                 style="width:52px;height:52px;">
                                <i class="bi bi-newspaper text-primary"></i>
                            </div>
                        @endif
                        <div class="overflow-hidden">
                            @if($item->category)
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-1"
                                      style="font-size:10px;">{{ $item->category }}</span>
                            @endif
                            <div class="fw-semibold small text-truncate">{{ $item->title }}</div>
                            @if($item->short_description)
                                <div class="text-muted text-truncate mt-1" style="font-size:12px;">
                                    {{ $item->short_description }}
                                </div>
                            @endif
                            <div class="text-muted mt-1" style="font-size:11px;">
                                {{ $item->date?->format('d M Y') ?? $item->created_at->format('d M Y') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @endif {{-- end if $application --}}

</div>
</div>
</main>
@endsection
