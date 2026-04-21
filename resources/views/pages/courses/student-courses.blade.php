@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')

@section('content')

<style>
  /* ── Course Card ──────────────────────────────────────────────── */
  .course-card {
    border: none;
    border-radius: 16px;
    box-shadow: 0 2px 12px rgba(0,0,0,.07);
    transition: transform .22s ease, box-shadow .22s ease;
    height: 100%;
  }
  .course-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 28px rgba(0,0,0,.13);
  }
  .course-thumb {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 12px;
  }

  /* ── Info Pill Buttons ────────────────────────────────────────── */
  .info-pills {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 6px;
    margin-top: 14px;
  }
  .info-pill {
    border: none;
    border-radius: 10px;
    padding: 10px 6px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    letter-spacing: .3px;
    transition: filter .18s, transform .15s;
  }
  .info-pill:hover { filter: brightness(.93); transform: translateY(-1px); }
  .pill-eligibility { background: #FFF0D6; color: #9A5800; }
  .pill-fees        { background: #E8F4FD; color: #155A8A; }
  .pill-documents   { background: #EDF7EE; color: #1A6B2A; }
  .pill-eligibility .pill-icon { color: #D08000; }
  .pill-fees .pill-icon        { color: #1A7FBD; }
  .pill-documents .pill-icon   { color: #27A041; }

  /* ── Modal Overrides ──────────────────────────────────────────── */
  .course-modal .modal-content {
    border: none;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,.18);
  }
  .course-modal .modal-header {
    border-bottom: none;
    padding: 22px 26px 10px;
  }
  .course-modal .modal-body {
    padding: 10px 26px 26px;
  }
  .modal-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .4px;
    text-transform: uppercase;
    margin-bottom: 6px;
  }
  .badge-eligibility { background: #FFF0D6; color: #9A5800; }
  .badge-fees        { background: #E8F4FD; color: #155A8A; }
  .badge-documents   { background: #EDF7EE; color: #1A6B2A; }

  /* Eligibility categories */
  .elig-item {
    background: #FAFAFA;
    border-left: 3px solid #F4A62A;
    border-radius: 0 10px 10px 0;
    padding: 12px 16px;
    margin-bottom: 10px;
  }
  .elig-item .elig-category {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
    color: #9A5800;
    margin-bottom: 4px;
  }
  .elig-item p { font-size: 14px; color: #444; margin: 0; }

  /* Fee table */
  .fee-table { width: 100%; border-collapse: separate; border-spacing: 0; }
  .fee-table thead tr th {
    background: #1A7FBD;
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    padding: 10px 14px;
    text-align: center;
    letter-spacing: .3px;
  }
  .fee-table thead tr th:first-child { border-radius: 10px 0 0 0; text-align: left; }
  .fee-table thead tr th:last-child  { border-radius: 0 10px 0 0; }
  .fee-table tbody tr td {
    padding: 10px 14px;
    font-size: 14px;
    border-bottom: 1px solid #EEF2F5;
    text-align: center;
  }
  .fee-table tbody tr td:first-child { font-weight: 600; text-align: left; }
  .fee-table tbody tr:last-child td:first-child { border-radius: 0 0 0 10px; }
  .fee-table tbody tr:last-child td:last-child  { border-radius: 0 0 10px 0; }
  .fee-table .total-row { background: #EBF5FB; font-weight: 700; }
  .fee-total-note {
    background: #EBF5FB;
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 13px;
    font-weight: 600;
    color: #155A8A;
    margin-top: 12px;
    text-align: center;
  }

  /* Documents list */
  .doc-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 14px;
    border-radius: 10px;
    margin-bottom: 8px;
    background: #FAFAFA;
    border: 1px solid #EAECE8;
  }
  .doc-item .doc-icon {
    width: 32px; height: 32px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px; flex-shrink: 0;
  }
  .doc-mandatory .doc-icon { background: #FEE8E8; }
  .doc-optional  .doc-icon { background: #EDF7EE; }
  .doc-item .doc-name { font-size: 14px; font-weight: 600; color: #222; }
  .doc-item .doc-note { font-size: 12px; color: #888; margin-top: 2px; }
  .doc-mandatory .doc-badge { background: #FFE0E0; color: #C0392B; font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 20px; }
  .doc-optional  .doc-badge { background: #E6F9EE; color: #27A041; font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 20px; }

  /* Empty state */
  .empty-state {
    text-align: center;
    padding: 30px 20px;
    color: #aaa;
    font-size: 14px;
  }
  .empty-state i { font-size: 36px; display: block; margin-bottom: 8px; opacity: .4; }

  /* Tab nav inside modal */
  .modal-tab-nav {
    display: flex;
    gap: 4px;
    background: #F4F6F8;
    border-radius: 12px;
    padding: 4px;
    margin-bottom: 18px;
  }
  .modal-tab-btn {
    flex: 1;
    border: none;
    background: transparent;
    border-radius: 9px;
    padding: 8px 10px;
    font-size: 13px;
    font-weight: 600;
    color: #666;
    cursor: pointer;
    transition: background .18s, color .18s;
  }
  .modal-tab-btn.active { background: #fff; color: #222; box-shadow: 0 1px 4px rgba(0,0,0,.1); }
  .modal-tab-content { display: none; }
  .modal-tab-content.active { display: block; }
</style>

{{-- ════════════════════════════════════════════
     PAGE CONTENT
════════════════════════════════════════════ --}}
<div id="layout-wrapper">
  <div class="container-fluid py-4">



    <div class="row g-4">
    @if($courseCategory)
        @foreach ($courseCategory as $courses)
             <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-1">
                <h5 class="mb-0 fw-bold">{{ $courses->category_name }}</h5>
                <span class="badge bg-secondary rounded-pill">{{ $courses->course->count() }} Courses</span>
                </div>
                <hr class="mt-2 mb-4">
            </div>

             @forelse($courses->course as $course)

      <div class="col-md-6 col-xl-6 col-xxl-6">
        <div class="card course-card overflow-hidden">
          <div class="card-body p-3">

            {{-- Thumbnail --}}
            <div class="position-relative">
              <img
                src="{{ env('IMG_URL') }}/{{ $course->image_path ?? 'https://jamsmarine.edu.in/wp-content/uploads/2025/12/BSC-1.jpg' }}"
                alt="{{ $course->name }}"
                class="course-thumb">
            </div>

            {{-- Name + Apply --}}
            <div class="mt-3 d-flex justify-content-between align-items-start">
              <div>
                <h5 class="text-truncate mb-1" style="max-width:260px" title="{{ $course->name }}">
                  {{ $course->name }}
                </h5>
                <p class="fs-12 mb-0 text-danger fw-bold">
                  Duration: <span class="fw-semibold text-body">{{ $course->duration ?? 'N/A' }} </span>  <br>
                </p>
              </div>
              @if($course->course_category_id == 1)
                 <a href="application/create?course_id={{ $course->id }}" class="btn btn-primary btn-sm px-3"><i class="bi bi-plus-circle me-1"></i> Apply</a>
                 @else
                  <form action="{{ route('seafarer.create') }}" method="POST">
            @csrf
            <input type="hidden" name="course_id" value="{{ $course->id }}">
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Apply
            </button>
        </form>


              @endif

            </div>

            <hr class="my-3">

            {{-- Info Pill Buttons — use data-* attributes, NO inline onclick --}}
            <div class="info-pills">
              <button type="button"
                class="info-pill pill-eligibility"
                data-course-id="{{ $course->id }}"
                data-tab="eligibility">
                <span class="pill-icon d-block fs-16 mb-1">🎓</span>
                Eligibility
              </button>
              <button type="button"
                class="info-pill pill-fees"
                data-course-id="{{ $course->id }}"
                data-tab="fees">
                <span class="pill-icon d-block fs-16 mb-1">💰</span>
                Fees
              </button>
              <button type="button"
                class="info-pill pill-documents"
                data-course-id="{{ $course->id }}"
                data-tab="documents">
                <span class="pill-icon d-block fs-16 mb-1">📋</span>
                Documents
              </button>

        </div>

          </div>
        </div>
      </div>
      @empty
        <div class="col-12 text-center py-5 text-muted">No courses available.</div>
      @endforelse

        @endforeach
    @endif



    </div>{{-- /row --}}
  </div>{{-- /container-fluid --}}
</div>{{-- /layout-wrapper --}}
</main>
{{-- ════════════════════════════════════════════
     MODALS  (outside layout-wrapper)
     FIX: Modals placed at root body level so
     Bootstrap can properly manage z-index
     and backdrop without being clipped by
     any parent overflow:hidden containers.
════════════════════════════════════════════ --}}

 @if($courseCategory)
        @forelse ($courseCategory as $category)



    @forelse($category->course as $course)

      <div class="modal fade course-modal"
     id="courseModal{{ $course->id }}"
     tabindex="-1"
     aria-labelledby="modalLabel{{ $course->id }}"
     aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
    <div class="modal-content">

      {{-- Header --}}
      <div class="modal-header">
        <div>
          <h5 class="modal-title fw-bold mb-0" id="modalLabel{{ $course->id }}">
            {{ $course->name }}
          </h5>
          @if($course->duration)
            <p class="text-muted small mb-0">Duration: {{ $course->duration }}</p>
          @endif
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      {{-- Body --}}
      <div class="modal-body">

        {{-- Tab Navigation --}}
        <div class="modal-tab-nav" id="tabNav{{ $course->id }}">
          <button type="button" class="modal-tab-btn"
            data-course-id="{{ $course->id }}" data-tab="eligibility">
            🎓 Eligibility
          </button>
          <button type="button" class="modal-tab-btn"
            data-course-id="{{ $course->id }}" data-tab="fees">
            💰 Fees
          </button>
          <button type="button" class="modal-tab-btn"
            data-course-id="{{ $course->id }}" data-tab="documents">
            📋 Documents
          </button>
        </div>

        {{-- TAB: Eligibility --}}
        <div class="modal-tab-content" id="tab-{{ $course->id }}-eligibility">
          <div class="modal-badge badge-eligibility">🎓 Eligibility Criteria</div>
          @if($course->eligibilities->isNotEmpty())
            @foreach($course->eligibilities as $item)
            <div class="elig-item">
              <div class="elig-category">{{ $item->category }}</div>
              <p>{{ $item->description }}</p>
            </div>
            @endforeach
          @else
            <div class="empty-state">
              <i class="bi bi-clipboard-x"></i>
              No eligibility criteria added yet.
            </div>
          @endif
        </div>

        {{-- TAB: Fees --}}
        <div class="modal-tab-content" id="tab-{{ $course->id }}-fees">
          <div class="modal-badge badge-fees">💰 Fees Structure</div>
          @if($course->fees->isNotEmpty())
            <div class="table-responsive mt-2">
              <table class="fee-table">
                <thead>
                  <tr>
                    <th>Item</th>
                    <th>Year I</th>
                    <th>Year II</th>
                    <th>Year III</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($course->fees as $fee)
                  <tr class="{{ strtolower($fee->fee_label) === 'total' ? 'total-row' : '' }}">
                    <td>{{ $fee->fee_label }}</td>
                    <td>₹{{ number_format($fee->year_1_amount) }}</td>
                    <td>₹{{ number_format($fee->year_2_amount) }}</td>
                    <td>₹{{ number_format($fee->year_3_amount) }}</td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
            @foreach($course->fees->whereNotNull('fee_note') as $fee)
              @if($fee->fee_note)
                <div class="fee-total-note">📌 {{ $fee->fee_note }}</div>
              @endif
            @endforeach
          @else
            <div class="empty-state">
              <i class="bi bi-cash-stack"></i>
              No fee structure added yet.
            </div>
          @endif
        </div>

        {{-- TAB: Documents --}}
        <div class="modal-tab-content" id="tab-{{ $course->id }}-documents">
          <div class="modal-badge badge-documents">📋 Documents Required</div>
          @if($course->documents->isNotEmpty())
            <div class="mt-2">
              @foreach($course->documents as $doc)
              <div class="doc-item {{ $doc->is_mandatory ? 'doc-mandatory' : 'doc-optional' }}">
                <div class="doc-icon">{{ $doc->is_mandatory ? '📄' : '📎' }}</div>
                <div class="flex-grow-1">
                  <div class="doc-name">{{ $doc->document_name }}</div>
                  @if($doc->note)
                    <div class="doc-note">{{ $doc->note }}</div>
                  @endif
                </div>
                <span class="doc-badge">{{ $doc->is_mandatory ? 'Required' : 'Optional' }}</span>
              </div>
              @endforeach
            </div>
          @else
            <div class="empty-state">
              <i class="bi bi-file-earmark-x"></i>
              No documents listed yet.
            </div>
          @endif
        </div>

      </div>{{-- /modal-body --}}

      {{-- Footer --}}
      <div class="modal-footer border-0 pt-0">
        @if($course->ebrochure_path)
          <a href="{{ asset('storage/' . $course->ebrochure_path) }}"
             target="_blank"
             class="btn btn-outline-danger btn-sm">
            📄 Download E-Brochure
          </a>
        @endif
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
        <a href="#" class="btn btn-primary btn-sm">Apply Now</a>
      </div>

    </div>
  </div>
</div>

    @empty
        <p>No courses available</p>
    @endforelse

@empty
    <p>No categories found</p>
@endforelse
    @endif


{{--  ==========================  --}}


@endsection

{{-- ════════════════════════════════════════════
     JS SECTION
     NOTE: script runs after Bootstrap is loaded
     because it is placed in the @section('js')
     stack which renders at the bottom of the
     master layout, after all vendor scripts.
════════════════════════════════════════════ --}}
@section('js')

<script src="assets/libs/apexcharts/apexcharts.min.js"></script>
<script src="assets/js/dashboard/academy.init.js"></script>
<script type="module" src="assets/js/app.js"></script>

<script>
/* ──────────────────────────────────────────────────────────────────
   Wait for the full DOM (and Bootstrap) to be ready.
   Using window.onload instead of DOMContentLoaded ensures that
   async/deferred scripts like app.js have also finished loading.
────────────────────────────────────────────────────────────────── */
window.addEventListener('load', function () {

  // 1. Set default "Eligibility" tab for every modal
  document.querySelectorAll('.course-modal').forEach(function (modalEl) {
    var courseId = modalEl.id.replace('courseModal', '');
    activateTab(courseId, 'eligibility');
  });

  // 2. Pill buttons on course cards → open modal on correct tab
  document.querySelectorAll('.info-pill[data-course-id]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      openCourseModal(this.dataset.courseId, this.dataset.tab);
    });
  });

  // 3. Tab buttons inside modals → switch tab only (no re-open)
  document.querySelectorAll('.modal-tab-btn[data-course-id]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      activateTab(this.dataset.courseId, this.dataset.tab);
    });
  });

});

/* ── openCourseModal ───────────────────────────────────────────── */
function openCourseModal(courseId, tabName) {
  activateTab(courseId, tabName);

  var modalEl = document.getElementById('courseModal' + courseId);
  if (!modalEl) {
    console.warn('[CourseModal] Element not found: courseModal' + courseId);
    return;
  }

  // Bootstrap 5 ─────────────────────────────────────────────────
  if (typeof bootstrap !== 'undefined' && typeof bootstrap.Modal !== 'undefined') {
    var instance = bootstrap.Modal.getInstance(modalEl);
    if (!instance) {
      instance = new bootstrap.Modal(modalEl, { backdrop: true, keyboard: true });
    }
    instance.show();
    return;
  }

  // Bootstrap 4 (jQuery) fallback ───────────────────────────────
  if (typeof jQuery !== 'undefined') {
    jQuery('#courseModal' + courseId).modal('show');
    return;
  }

  console.error('[CourseModal] Bootstrap JS not available. Ensure it is loaded before this script.');
}

/* ── activateTab ───────────────────────────────────────────────── */
function activateTab(courseId, tabName) {
  // Hide all panels for this course
  document.querySelectorAll('[id^="tab-' + courseId + '-"]').forEach(function (el) {
    el.classList.remove('active');
  });

  // Deactivate all tab buttons for this course
  var nav = document.getElementById('tabNav' + courseId);
  if (nav) {
    nav.querySelectorAll('.modal-tab-btn').forEach(function (b) {
      b.classList.remove('active');
    });
  }

  // Show selected panel
  var panel = document.getElementById('tab-' + courseId + '-' + tabName);
  if (panel) { panel.classList.add('active'); }

  // Highlight selected button
  if (nav) {
    var activeBtn = nav.querySelector('[data-tab="' + tabName + '"]');
    if (activeBtn) { activeBtn.classList.add('active'); }
  }
}
</script>
@endsection
