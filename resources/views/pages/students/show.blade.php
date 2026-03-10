{{-- resources/views/admin/applications/show.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $application->contact->full_name ?? 'Application' }} – JAMS Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Nunito',sans-serif;background:#f0f4f8;color:#0a1e3d;min-height:100vh;}
.layout{display:flex;min-height:100vh;}

/* Sidebar – same as index */
.sidebar{width:250px;background:linear-gradient(180deg,#0a1628 0%,#0d2347 60%,#0e3a6e 100%);flex-shrink:0;position:fixed;top:0;left:0;height:100vh;z-index:100;display:flex;flex-direction:column;}
.sb-logo{padding:24px 20px 18px;border-bottom:1px solid rgba(255,255,255,.08);}
.sb-logo .anchor{display:flex;align-items:center;gap:12px;}
.sb-logo .lt{font-family:'Cinzel',serif;font-size:13px;color:#fff;line-height:1.3;}
.sb-logo .ls{font-size:10px;color:rgba(212,168,67,.7);letter-spacing:1.5px;text-transform:uppercase;margin-top:2px;}
.rope{height:3px;background:repeating-linear-gradient(90deg,#d4a843 0,#d4a843 6px,#c0392b 6px,#c0392b 12px,#fff 12px,#fff 18px);opacity:.4;}
.sb-nav{flex:1;padding:12px 0;}
.sb-item{display:flex;align-items:center;gap:12px;padding:10px 20px;font-size:13.5px;color:rgba(200,220,240,.65);text-decoration:none;transition:all .2s;border-left:3px solid transparent;}
.sb-item:hover{background:rgba(255,255,255,.06);color:#fff;}
.sb-item svg{width:17px;height:17px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0;}
.sb-footer{padding:16px 20px;border-top:1px solid rgba(255,255,255,.08);font-size:11.5px;color:rgba(160,190,220,.5);}

/* Main */
.main{margin-left:250px;flex:1;}
.topbar{background:#fff;border-bottom:1px solid #e0e8f0;padding:0 28px;height:64px;display:flex;align-items:center;gap:14px;position:sticky;top:0;z-index:50;box-shadow:0 1px 8px rgba(10,22,40,.06);}
.topbar a{display:flex;align-items:center;gap:7px;color:#7a9ab8;text-decoration:none;font-size:13px;font-weight:700;transition:color .2s;padding:6px 10px;border-radius:8px;}
.topbar a:hover{color:#0e3a6e;background:#f4f8fc;}
.topbar a svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:2.5;}
.topbar-mid{flex:1;display:flex;flex-direction:column;}
.topbar-mid h1{font-family:'Cinzel',serif;font-size:16px;color:#0a1628;}
.topbar-mid p{font-size:11.5px;color:#7a9ab8;margin-top:2px;}
.avatar{width:36px;height:36px;background:linear-gradient(135deg,#0e3a6e,#2176c7);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:14px;font-weight:700;}

/* Content */
.content{padding:26px 28px;}
.page-grid{display:grid;grid-template-columns:1fr 340px;gap:22px;align-items:start;}

/* Profile card */
.profile-card{background:#fff;border-radius:16px;box-shadow:0 2px 14px rgba(10,22,40,.08);border:1px solid #e8f0f8;overflow:hidden;margin-bottom:22px;}
.profile-banner{height:80px;background:linear-gradient(135deg,#0a1628,#0e3a6e);position:relative;}
.profile-banner::after{content:'';position:absolute;bottom:0;left:0;right:0;height:3px;background:repeating-linear-gradient(90deg,#d4a843 0,#d4a843 8px,#c0392b 8px,#c0392b 16px,#fff 16px,#fff 24px);opacity:.5;}
.profile-body{padding:0 24px 24px;text-align:center;}
.profile-photo{width:88px;height:108px;border-radius:12px;border:4px solid #fff;box-shadow:0 4px 18px rgba(10,22,40,.15);margin:-44px auto 14px;display:block;object-fit:cover;background:linear-gradient(135deg,#0e3a6e,#2176c7);}
.profile-photo-placeholder{width:88px;height:108px;border-radius:12px;border:4px solid #fff;box-shadow:0 4px 18px rgba(10,22,40,.15);margin:-44px auto 14px;background:linear-gradient(135deg,#0e3a6e,#2176c7);display:flex;align-items:center;justify-content:center;color:#fff;font-size:28px;font-weight:700;}
.profile-name{font-family:'Cinzel',serif;font-size:17px;color:#0a1628;margin-bottom:5px;}
.profile-ref{font-size:12px;color:#7a9ab8;font-family:monospace;margin-bottom:12px;}
.profile-course{display:inline-block;background:#e8f4fd;color:#1a5fa8;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;margin-bottom:16px;}
.profile-contacts{border-top:1px solid #f0f4f8;padding-top:16px;display:flex;flex-direction:column;gap:9px;}
.pci{display:flex;align-items:center;gap:10px;font-size:13px;}
.pci svg{width:15px;height:15px;stroke:#7a9ab8;fill:none;stroke-width:2;flex-shrink:0;}
.pci span{color:#3a4a5a;word-break:break-all;}

/* Status card */
.status-card{background:#fff;border-radius:14px;padding:20px;box-shadow:0 2px 12px rgba(10,22,40,.07);border:1px solid #e8f0f8;margin-bottom:18px;}
.status-card h4{font-size:12px;font-weight:700;color:#7a9ab8;text-transform:uppercase;letter-spacing:1px;margin-bottom:14px;}
.status-select{width:100%;padding:10px 12px;border:1.5px solid #c2d8ed;border-radius:9px;font-family:'Nunito',sans-serif;font-size:14px;color:#0a1e3d;background:#f4f8fc;outline:none;margin-bottom:12px;cursor:pointer;}
.status-select:focus{border-color:#2176c7;}
.btn-update{width:100%;padding:11px;background:linear-gradient(135deg,#0e3a6e,#2176c7);color:#fff;border:none;border-radius:9px;font-family:'Nunito',sans-serif;font-size:13.5px;font-weight:700;cursor:pointer;transition:all .2s;}
.btn-update:hover{transform:translateY(-1px);box-shadow:0 5px 16px rgba(14,58,110,.35);}

/* Timeline */
.timeline-card{background:#fff;border-radius:14px;padding:20px;box-shadow:0 2px 12px rgba(10,22,40,.07);border:1px solid #e8f0f8;margin-bottom:18px;}
.timeline-card h4{font-size:12px;font-weight:700;color:#7a9ab8;text-transform:uppercase;letter-spacing:1px;margin-bottom:14px;}
.tl-item{display:flex;gap:14px;margin-bottom:14px;}
.tl-item:last-child{margin-bottom:0;}
.tl-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0;margin-top:4px;}
.tl-content .tl-t{font-size:13px;font-weight:700;color:#0a1628;}
.tl-content .tl-d{font-size:11.5px;color:#7a9ab8;margin-top:2px;}

/* Docs card sidebar */
.docs-summary{background:#fff;border-radius:14px;padding:20px;box-shadow:0 2px 12px rgba(10,22,40,.07);border:1px solid #e8f0f8;}
.docs-summary h4{font-size:12px;font-weight:700;color:#7a9ab8;text-transform:uppercase;letter-spacing:1px;margin-bottom:12px;}
.doc-row{display:flex;align-items:center;gap:9px;padding:7px 0;border-bottom:1px solid #f4f8fc;font-size:12.5px;}
.doc-row:last-child{border-bottom:none;}
.doc-ok{color:#27ae60;} .doc-miss{color:#c0392b;}
.doc-row svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2.5;flex-shrink:0;}
.doc-row a{color:#2176c7;text-decoration:none;font-size:11px;margin-left:auto;font-weight:700;}
.doc-row a:hover{text-decoration:underline;}

/* Detail sections */
.detail-section{background:#fff;border-radius:14px;box-shadow:0 2px 12px rgba(10,22,40,.07);border:1px solid #e8f0f8;overflow:hidden;margin-bottom:18px;}
.ds-header{background:linear-gradient(135deg,#0a1628,#0d2347);padding:14px 22px;display:flex;align-items:center;gap:12px;}
.ds-header svg{width:18px;height:18px;stroke:rgba(212,168,67,.85);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;}
.ds-header h3{font-family:'Cinzel',serif;font-size:13.5px;color:#fff;letter-spacing:.3px;}
.ds-body{padding:20px 22px;}
.info-grid{display:grid;grid-template-columns:1fr 1fr;gap:0;}
.info-row{padding:9px 0;border-bottom:1px solid #f4f8fc;display:flex;flex-direction:column;gap:3px;}
.info-row:nth-child(odd){padding-right:20px;}
.info-row:last-child,.info-row:nth-last-child(2):nth-child(odd){border-bottom:none;}
.ir-label{font-size:10.5px;font-weight:700;color:#7a9ab8;text-transform:uppercase;letter-spacing:.8px;}
.ir-value{font-size:13.5px;color:#0a1e3d;font-weight:600;}
.info-full{grid-column:span 2;padding:9px 0;border-bottom:1px solid #f4f8fc;}
.info-full:last-child{border-bottom:none;}

/* Marks table */
table.marks{width:100%;border-collapse:collapse;font-size:13px;}
table.marks thead tr{background:#f0f6fc;}
table.marks th{padding:9px 14px;font-size:11.5px;font-weight:700;color:#0e3a6e;text-align:left;border-bottom:1.5px solid #c2d8ed;}
table.marks td{padding:9px 14px;border-bottom:1px solid #f4f8fc;color:#0a1e3d;}
table.marks tr:last-child td{border-bottom:none;}
table.marks .rl{font-weight:700;color:#0e3a6e;}

/* Badge */
.badge{display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:20px;font-size:11.5px;font-weight:700;}
.badge::before{content:'';width:6px;height:6px;border-radius:50%;}
.b-draft{background:#f4f8fc;color:#5a7a9a;}.b-draft::before{background:#7a9ab8;}
.b-submitted{background:#e8f4fd;color:#1a5fa8;}.b-submitted::before{background:#2176c7;}
.b-review{background:#fff8e6;color:#b8860b;}.b-review::before{background:#f0c050;}
.b-approved{background:#e8faf0;color:#1a7a40;}.b-approved::before{background:#27ae60;}
.b-rejected{background:#fdf0ef;color:#7a2418;}.b-rejected::before{background:#c0392b;}

/* Print btn */
.btn-print{display:inline-flex;align-items:center;gap:8px;padding:9px 18px;background:#f4f8fc;border:1.5px solid #c2d8ed;border-radius:9px;font-family:'Nunito',sans-serif;font-size:13px;font-weight:700;color:#0e3a6e;cursor:pointer;transition:all .2s;text-decoration:none;}
.btn-print:hover{background:#e8f0f8;border-color:#2176c7;}
.btn-print svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2;}

/* Toast */
.toast{position:fixed;bottom:24px;right:24px;padding:12px 18px;border-radius:10px;font-size:13.5px;font-weight:600;box-shadow:0 6px 28px rgba(0,0,0,.2);display:flex;align-items:center;gap:9px;transform:translateY(80px);opacity:0;transition:all .35s cubic-bezier(.34,1.56,.64,1);z-index:9999;}
.toast.show{transform:translateY(0);opacity:1;}
.toast.tok{background:#27ae60;color:#fff;} .toast.terror{background:#c0392b;color:#fff;}

@media print{.sidebar,.topbar,.status-card,.btn-print{display:none!important;}.main{margin:0;}.content{padding:10px;}.page-grid{grid-template-columns:1fr;}}
</style>
</head>

@php
  $name    = $application->contact->full_name ?? $application->personal->full_name ?? '—';
  $email   = $application->contact->email ?? $application->personal->candidate_email ?? '—';
  $mobile  = $application->contact->mobile ?? $application->personal->candidate_mobile ?? '—';
  $initials = collect(explode(' ', $name))->take(2)->map(fn($w)=>strtoupper($w[0] ?? ''))->implode('');

  $requiredDocTypes = [
    '10th_marksheet'             => '10th Mark Sheet',
    '12th_marksheet'             => '12th Mark Sheet',
    'transfer_certificate'       => 'Transfer Certificate',
    'passport'                   => 'Passport',
    'community_certificate'      => 'Community Certificate',
    'birth_certificate'          => 'Birth Certificate',
    'medical_fitness_certificate'=> 'Medical Fitness Certificate',
    'passport_size_photo'        => 'Passport Size Photos',
  ];
  $optionalDocTypes = [
    'diploma_marksheet'              => 'Diploma Marksheet',
    'degree_marksheet'               => 'Degree Marksheet',
    'provisional_degree_certificate' => 'Provisional / Degree Certificate',
    'stamp_size_photo'               => 'Stamp Size Photos',
  ];
  $uploadedDocTypes = $application->documents->pluck('document_type')->toArray();
@endphp

<body>
<div class="layout">

{{-- Sidebar --}}
<aside class="sidebar">
  <div class="sb-logo">
    <div class="anchor">
      <svg width="34" height="34" viewBox="0 0 34 34" fill="none">
        <circle cx="17" cy="17" r="15" stroke="rgba(212,168,67,0.5)" stroke-width="1.5"/>
        <circle cx="17" cy="9" r="3.5" stroke="#d4a843" stroke-width="1.8" fill="none"/>
        <line x1="17" y1="12.5" x2="17" y2="28" stroke="#d4a843" stroke-width="2"/>
        <line x1="10" y1="18" x2="24" y2="18" stroke="#d4a843" stroke-width="2"/>
        <path d="M10 26 Q8 29 12 30 Q15 31 17 28" stroke="#d4a843" stroke-width="1.8" fill="none" stroke-linecap="round"/>
        <path d="M24 26 Q26 29 22 30 Q19 31 17 28" stroke="#d4a843" stroke-width="1.8" fill="none" stroke-linecap="round"/>
      </svg>
      <div><div class="lt">JAMS Admin</div><div class="ls">Admissions Portal</div></div>
    </div>
  </div>
  <div class="rope"></div>
  <nav class="sb-nav">
    <a href="{{ route('admin.applications.index') }}" class="sb-item">
      <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
      Back to All Applications
    </a>
    <div style="height:1px;background:rgba(255,255,255,.06);margin:10px 0;"></div>
    <a href="#section-contact"   class="sb-item">
      <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      Contact Details
    </a>
    <a href="#section-personal"  class="sb-item">
      <svg viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
      Personal Details
    </a>
    <a href="#section-education" class="sb-item">
      <svg viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
      Education & Marks
    </a>
    <a href="#section-declaration" class="sb-item">
      <svg viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
      Declaration
    </a>
    <a href="#section-docs" class="sb-item">
      <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
      Documents
    </a>
  </nav>
  <div class="sb-footer">{{ auth()->user()->name ?? 'Admin' }}</div>
</aside>

<div class="main">

  {{-- Topbar --}}
  <div class="topbar">
    <a href="{{ route('admin.applications.index') }}">
      <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
      Applications
    </a>
    <span style="color:#c2d8ed;font-size:16px;">/</span>
    <div class="topbar-mid">
      <h1>{{ $name }}</h1>
      <p>{{ $application->reference_no }} &nbsp;·&nbsp; Applied {{ $application->created_at->format('d M Y') }}</p>
    </div>
    <a href="#" class="btn-print" onclick="window.print();return false;">
      <svg viewBox="0 0 24 24"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
      Print
    </a>
    <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
  </div>

  <div class="content">
    <div class="page-grid">

      {{-- ── LEFT COLUMN ──────────────────────────────────── --}}
      <div>

        {{-- Contact --}}
        <div class="detail-section" id="section-contact">
          <div class="ds-header">
            <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <h3>Contact Details</h3>
          </div>
          <div class="ds-body">
            @if($application->contact)
            <div class="info-grid">
              <div class="info-row"><div class="ir-label">Full Name</div><div class="ir-value">{{ $application->contact->full_name }}</div></div>
              <div class="info-row"><div class="ir-label">Mobile</div><div class="ir-value">{{ $application->contact->mobile }}</div></div>
              <div class="info-row"><div class="ir-label">Email</div><div class="ir-value">{{ $application->contact->email }}</div></div>
              <div class="info-row"><div class="ir-label">Phone</div><div class="ir-value">{{ $application->contact->phone ?? '—' }}</div></div>
              <div class="info-row"><div class="ir-label">Pincode</div><div class="ir-value">{{ $application->contact->pincode }}</div></div>
              <div class="info-row"><div class="ir-label">Course(s)</div><div class="ir-value">{{ $application->courses_list }}</div></div>
              <div class="info-full"><div class="ir-label">Address</div><div class="ir-value">{{ $application->contact->address }}</div></div>
            </div>
            @else
            <p style="color:#7a9ab8;font-size:13px;">No contact details recorded.</p>
            @endif
          </div>
        </div>

        {{-- Personal --}}
        <div class="detail-section" id="section-personal">
          <div class="ds-header">
            <svg viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
            <h3>Personal Details</h3>
          </div>
          <div class="ds-body">
            @if($application->personal)
            @php $p = $application->personal; @endphp
            <div class="info-grid">
              <div class="info-row"><div class="ir-label">Date of Birth</div><div class="ir-value">{{ $p->formatted_dob ?? \Carbon\Carbon::parse($p->date_of_birth)->format('d M Y') }}</div></div>
              <div class="info-row"><div class="ir-label">Age</div><div class="ir-value">{{ $p->age_years ?? '—' }} Y {{ $p->age_months ?? '' }} M</div></div>
              <div class="info-row"><div class="ir-label">Gender</div><div class="ir-value">{{ ucfirst($p->gender) }}</div></div>
              <div class="info-row"><div class="ir-label">Blood Group</div><div class="ir-value">{{ $p->blood_group ?? '—' }}</div></div>
              <div class="info-row"><div class="ir-label">Mother Tongue</div><div class="ir-value">{{ $p->mother_tongue }}</div></div>
              <div class="info-row"><div class="ir-label">Place of Birth</div><div class="ir-value">{{ $p->place_of_birth }}</div></div>
              <div class="info-row"><div class="ir-label">Religion</div><div class="ir-value">{{ $p->religion ?? '—' }}</div></div>
              <div class="info-row"><div class="ir-label">Community / Caste</div><div class="ir-value">{{ $p->community }} / {{ $p->caste ?? '—' }}</div></div>
              <div class="info-row"><div class="ir-label">Indian Citizen</div><div class="ir-value">{{ $p->is_indian_citizen ? 'Yes' : 'No' }}</div></div>
              <div class="info-row"><div class="ir-label">Family Income p.a.</div><div class="ir-value">{{ $p->family_income_per_annum ? '₹'.number_format($p->family_income_per_annum) : '—' }}</div></div>
              <div class="info-row"><div class="ir-label">Father / Guardian</div><div class="ir-value">{{ $p->father_guardian_name }}<br><span style="font-size:12px;color:#7a9ab8;">{{ $p->father_occupation ?? '' }}</span></div></div>
              <div class="info-row"><div class="ir-label">Mother</div><div class="ir-value">{{ $p->mother_name }}<br><span style="font-size:12px;color:#7a9ab8;">{{ $p->mother_occupation ?? '' }}</span></div></div>
              <div class="info-row"><div class="ir-label">Candidate Mobile</div><div class="ir-value">{{ $p->candidate_mobile }}</div></div>
              <div class="info-row"><div class="ir-label">Candidate Email</div><div class="ir-value">{{ $p->candidate_email }}</div></div>
              <div class="info-row"><div class="ir-label">Father Mobile</div><div class="ir-value">{{ $p->father_mobile ?? '—' }}</div></div>
              <div class="info-row"><div class="ir-label">Mother Mobile</div><div class="ir-value">{{ $p->mother_mobile ?? '—' }}</div></div>
              <div class="info-full"><div class="ir-label">Permanent Address</div><div class="ir-value">{{ $p->permanent_address }}, {{ $p->pin_code }}</div></div>
            </div>
            @else
            <p style="color:#7a9ab8;font-size:13px;">No personal details recorded.</p>
            @endif
          </div>
        </div>

        {{-- Education --}}
        <div class="detail-section" id="section-education">
          <div class="ds-header">
            <svg viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
            <h3>Education & Academic Marks</h3>
          </div>
          <div class="ds-body">
            @if($application->education)
            <div class="info-grid" style="margin-bottom:18px;">
              <div class="info-row"><div class="ir-label">Qualification</div><div class="ir-value">{{ $application->education->education_qualification }}</div></div>
              <div class="info-row"><div class="ir-label">Board / University</div><div class="ir-value">{{ $application->education->board_university_name }}</div></div>
              <div class="info-full"><div class="ir-label">School / College</div><div class="ir-value">{{ $application->education->school_college_name }}</div></div>
            </div>
            @endif
            @if($application->marks->isNotEmpty())
            <div style="border-radius:10px;overflow:hidden;border:1.5px solid #c2d8ed;">
              <table class="marks">
                <thead>
                  <tr>
                    <th>Qualification</th>
                    <th>English %</th>
                    <th>Total %</th>
                    <th>EMS %</th>
                    <th>PCM %</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($application->marks as $mark)
                  <tr>
                    <td class="rl">{{ $mark->level_label }}</td>
                    <td>{{ $mark->english_percentage ?? '—' }}</td>
                    <td>{{ $mark->total_percentage ?? '—' }}</td>
                    <td>{{ $mark->ems_percentage ?? '—' }}</td>
                    <td>{{ $mark->pcm_percentage ?? '—' }}</td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
            @endif
          </div>
        </div>

        {{-- Declaration --}}
        <div class="detail-section" id="section-declaration">
          <div class="ds-header">
            <svg viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            <h3>Declaration</h3>
          </div>
          <div class="ds-body">
            @if($application->declaration)
            <div class="info-grid">
              <div class="info-row"><div class="ir-label">Declaration Date</div><div class="ir-value">{{ \Carbon\Carbon::parse($application->declaration->declaration_date)->format('d M Y') }}</div></div>
              <div class="info-row"><div class="ir-label">Place</div><div class="ir-value">{{ $application->declaration->declaration_place }}</div></div>
              <div class="info-row"><div class="ir-label">Agreed to Terms</div><div class="ir-value" style="color:{{ $application->declaration->agreed_to_terms ? '#27ae60':'#c0392b' }};font-weight:700;">{{ $application->declaration->agreed_to_terms ? '✔ Yes' : '✘ No' }}</div></div>
              <div class="info-row"><div class="ir-label">Agreed At</div><div class="ir-value">{{ $application->declaration->agreed_at ? \Carbon\Carbon::parse($application->declaration->agreed_at)->format('d M Y, h:i A') : '—' }}</div></div>
            </div>
            @else
            <p style="color:#7a9ab8;font-size:13px;">No declaration recorded.</p>
            @endif
          </div>
        </div>

        {{-- Documents --}}
        <div class="detail-section" id="section-docs">
          <div class="ds-header">
            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            <h3>Uploaded Documents</h3>
          </div>
          <div class="ds-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
              @foreach(array_merge($requiredDocTypes, $optionalDocTypes) as $type => $label)
              @php
                $doc = $application->documents->firstWhere('document_type', $type);
                $isReq = array_key_exists($type, $requiredDocTypes);
              @endphp
              <div style="display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:9px;background:{{ $doc ? '#f0fdf6' : '#fff8f7' }};border:1.5px solid {{ $doc ? '#b8e0c8' : '#f5c6c2' }};">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="{{ $doc ? '#27ae60' : '#c0392b' }}" stroke-width="2.5" style="flex-shrink:0">
                  @if($doc)
                    <polyline points="20 6 9 17 4 12"/>
                  @else
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                  @endif
                </svg>
                <div style="flex:1;min-width:0;">
                  <div style="font-size:12.5px;font-weight:700;color:#0a1628;">{{ $label }}</div>
                  @if($doc)
                    <div style="font-size:11px;color:#27ae60;">{{ $doc->document_name }} &nbsp;·&nbsp; {{ round($doc->file_size/1024) }}KB</div>
                  @else
                    <div style="font-size:11px;color:#c0392b;">{{ $isReq ? 'Required – Not uploaded' : 'Optional – Not uploaded' }}</div>
                  @endif
                </div>
                @if($doc)
                <a href="{{ Storage::url($doc->file_path) }}" target="_blank" style="font-size:11px;color:#2176c7;font-weight:700;text-decoration:none;white-space:nowrap;">View</a>
                @endif
              </div>
              @endforeach
            </div>
          </div>
        </div>

      </div>{{-- /left --}}

      {{-- ── RIGHT COLUMN ─────────────────────────────────── --}}
      <div>

        {{-- Profile card --}}
        <div class="profile-card">
          <div class="profile-banner"></div>
          <div class="profile-body">
            @if($application->passport_photo)
              <img src="{{ Storage::url($application->passport_photo) }}" class="profile-photo" alt="{{ $name }}">
            @else
              <div class="profile-photo-placeholder">{{ $initials }}</div>
            @endif
            <div class="profile-name">{{ $name }}</div>
            <div class="profile-ref">{{ $application->reference_no }}</div>
            <div class="profile-course">{{ $application->courses_list }}</div>
            <div class="profile-contacts">
              <div class="pci"><svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 11.23 19.79 19.79 0 0 1 1.61 2.6 2 2 0 0 1 3.59.42h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.27a16 16 0 0 0 6 6l.92-.92a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.42 16z"/></svg><span>{{ $mobile }}</span></div>
              <div class="pci"><svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg><span>{{ $email }}</span></div>
              @if($application->personal)
              <div class="pci"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg><span>{{ $application->personal->community }} · {{ $application->personal->religion ?? '—' }}</span></div>
              @endif
              <div class="pci"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg><span>Applied: {{ $application->created_at->format('d M Y') }}</span></div>
            </div>
          </div>
        </div>

        {{-- Status update --}}
        <div class="status-card">
          <h4>Application Status</h4>
          <div style="margin-bottom:12px;">
            @switch($application->status)
              @case('draft')      <span class="badge b-draft">Draft</span> @break
              @case('submitted')  <span class="badge b-submitted">Submitted</span> @break
              @case('under_review') <span class="badge b-review">Under Review</span> @break
              @case('approved')   <span class="badge b-approved">Approved</span> @break
              @case('rejected')   <span class="badge b-rejected">Rejected</span> @break
            @endswitch
          </div>
          <select class="status-select" id="statusSelect">
            <option value="submitted"    {{ $application->status==='submitted'    ? 'selected':'' }}>Submitted</option>
            <option value="under_review" {{ $application->status==='under_review' ? 'selected':'' }}>Under Review</option>
            <option value="approved"     {{ $application->status==='approved'     ? 'selected':'' }}>Approved</option>
            <option value="rejected"     {{ $application->status==='rejected'     ? 'selected':'' }}>Rejected</option>
          </select>
          <button class="btn-update" onclick="updateStatus()">Update Status</button>
        </div>

        {{-- Timeline --}}
        <div class="timeline-card">
          <h4>Timeline</h4>
          <div class="tl-item">
            <div class="tl-dot" style="background:#2176c7;"></div>
            <div class="tl-content"><div class="tl-t">Application Created</div><div class="tl-d">{{ $application->created_at->format('d M Y, h:i A') }}</div></div>
          </div>
          @if($application->status !== 'draft')
          <div class="tl-item">
            <div class="tl-dot" style="background:#27ae60;"></div>
            <div class="tl-content"><div class="tl-t">Submitted</div><div class="tl-d">{{ $application->updated_at->format('d M Y, h:i A') }}</div></div>
          </div>
          @endif
          @if(in_array($application->status, ['approved','rejected','under_review']))
          <div class="tl-item">
            <div class="tl-dot" style="background:{{ $application->status==='approved' ? '#27ae60' : ($application->status==='rejected' ? '#c0392b' : '#f0c050') }};"></div>
            <div class="tl-content"><div class="tl-t">{{ ucfirst(str_replace('_',' ',$application->status)) }}</div><div class="tl-d">{{ $application->updated_at->format('d M Y, h:i A') }}</div></div>
          </div>
          @endif
        </div>

        {{-- Documents summary --}}
        <div class="docs-summary">
          <h4>Document Checklist</h4>
          @foreach($requiredDocTypes as $type => $label)
          @php $uploaded = in_array($type, $uploadedDocTypes); @endphp
          <div class="doc-row {{ $uploaded ? 'doc-ok' : 'doc-miss' }}">
            <svg viewBox="0 0 24 24">
              @if($uploaded)
                <polyline points="20 6 9 17 4 12"/>
              @else
                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
              @endif
            </svg>
            <span style="font-size:12.5px;color:#0a1628;">{{ $label }}</span>
          </div>
          @endforeach
          <div style="margin-top:10px;padding-top:10px;border-top:1px solid #f0f4f8;font-size:12px;color:#7a9ab8;">
            {{ count(array_intersect($uploadedDocTypes, array_keys($requiredDocTypes))) }}/{{ count($requiredDocTypes) }} required documents uploaded
          </div>
        </div>

      </div>{{-- /right --}}
    </div>
  </div>
</div>
</div>

<div class="toast" id="toast"></div>

<script>
function showToast(msg, type) {
  const t = document.getElementById('toast');
  t.textContent = msg; t.className = `toast ${type} show`;
  setTimeout(() => t.classList.remove('show'), 3500);
}

async function updateStatus() {
  const status = document.getElementById('statusSelect').value;
  const csrf   = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  try {
    const res  = await fetch('{{ route("admin.applications.update-status", $application->id) }}', {
      method: 'PATCH',
      headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'Content-Type': 'application/json' },
      body: JSON.stringify({ status })
    });
    const data = await res.json();
    if (data.success) {
      showToast('Status updated to: ' + status.replace('_',' '), 'tok');
      setTimeout(() => location.reload(), 1200);
    } else {
      showToast('Update failed. Try again.', 'terror');
    }
  } catch(e) {
    showToast('Network error.', 'terror');
  }
}

@if(session('success'))
showToast("{{ session('success') }}", 'tok');
@endif
</script>
</body>
</html>
