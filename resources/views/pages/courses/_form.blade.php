{{-- resources/views/pages/courses/_form.blade.php --}}
{{--
    Variables expected:
        $course  – Course model instance (empty for create, populated for edit)
        $action  – form action URL
        $method  – PUT | POST
--}}

@php
    $isEdit = isset($course) && $course->exists;
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" id="courseForm">
    @csrf
    @if($method === 'PUT') @method('PUT') @endif

    {{-- ══════════════════════════════════════════════════════════════════════
         SECTION 1 – Course Core Info
    ══════════════════════════════════════════════════════════════════════════ --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white fw-bold">📘 Course Information</div>
        <div class="card-body">

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Course Category</label>
                    <select class="form-select" name="course_category_id">
                        <option>-- Choose Course Category --</option>
                        @if($courseCategory = App\Models\CourseCategory::get())
                            @foreach ($courseCategory as $category)
                                <option value="{{ $category->id }}"
                                    @if($category->id == $course->course_category_id) selected @endif>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Course Name <span class="text-danger">*</span></label>
                    <input type="text" name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $course->name ?? '') }}"
                        placeholder="e.g. B.Sc Nautical Science" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Per Batch Count <span class="text-danger">*</span></label>
                    <input type="number" name="per_batch_count"
                        class="form-control @error('per_batch_count') is-invalid @enderror"
                        value="{{ old('per_batch_count', $course->per_batch_count ?? '') }}"
                        placeholder="e.g. 30" required>
                    @error('per_batch_count') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Short Description <span class="text-danger">*</span></label>
                <textarea name="short_description" rows="4"
                    class="form-control @error('short_description') is-invalid @enderror"
                    placeholder="Brief overview of the course...">{{ old('short_description', $course->short_description ?? '') }}</textarea>
                @error('short_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="mb-3 col-md-4">
                    <label class="form-label fw-semibold">Course Image</label>
                    <input type="file" name="image_path"
                        class="form-control @error('image_path') is-invalid @enderror">
                    @error('image_path') <div class="invalid-feedback">{{ $message }}</div> @enderror

                    @if($isEdit && $course->image_path)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $course->image_path) }}"
                                alt="Current Image" class="img-thumbnail" style="max-height:80px;">
                        </div>
                    @endif
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Duration</label>
                    <input type="text" name="duration" class="form-control"
                        value="{{ old('duration', $course->duration ?? '') }}"
                        placeholder="e.g. 3 Years">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" min="0"
                        value="{{ old('sort_order', $course->sort_order ?? 0) }}">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold d-block">Status</label>
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1"
                            id="isActive"
                            {{ old('is_active', $course->is_active ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="isActive">Active</label>
                    </div>
                </div>

                <div class="mb-3 col-md-4">
                    <label class="form-label fw-semibold">E-Brochure (PDF, max 5 MB)</label>
                    <input type="file" name="ebrochure" accept=".pdf"
                        class="form-control @error('ebrochure') is-invalid @enderror">
                    @error('ebrochure') <div class="invalid-feedback">{{ $message }}</div> @enderror

                    @if($isEdit && $course->ebrochure_path)
                        <div class="mt-2 d-flex align-items-center gap-3">
                            <a href="{{ $course->ebrochure_url }}" target="_blank"
                                class="btn btn-sm btn-outline-danger">
                                📄 View Current Brochure
                            </a>
                            <form action="{{ route('admin.courses.ebrochure.remove', $course) }}"
                                method="POST"
                                onsubmit="return confirm('Remove the current brochure?')"
                                class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-secondary">✕ Remove</button>
                            </form>
                        </div>
                    @endif
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Non Sponsord Course Fees</label>
                    <input type="text" name="non_sponsored_fees" class="form-control"
                        value="{{ old('non_sponsored_fees', $course->non_sponsored_fees ?? '') }}"
                        placeholder="e.g. 0.00">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Sponsord Course Fees</label>
                    <input type="text" name="sponsored_fees" class="form-control"
                        value="{{ old('sponsored_fees', $course->sponsored_fees ?? '') }}"
                        placeholder="e.g. 0.00">
                </div>

            </div>

        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════
         SECTION 2 – Next Batch
    ══════════════════════════════════════════════════════════════════════════ --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-success text-white fw-bold">📅 Next Batch Details</div>
        <div class="card-body">
            <div id="batchRows">
                {{-- FIX #2: $batches is only used here, not re-declared later --}}
                @php $batches = old('batches', $isEdit ? $course->batches->toArray() : []); @endphp
                @foreach($batches as $i => $batch)
                <div class="row g-2 mb-2 batch-row">
                    <div class="col-md-5">
                        <input type="text" name="batches[{{ $i }}][label]"
                            class="form-control" placeholder="Label (e.g. Date of CET)"
                            value="{{ $batch['label'] ?? '' }}">
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="batches[{{ $i }}][value]"
                            class="form-control" placeholder="Value (e.g. 24 - May - 2026)"
                            value="{{ $batch['value'] ?? '' }}">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-outline-danger w-100"
                            onclick="removeRow(this)">✕ Remove</button>
                    </div>
                </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-sm btn-success mt-2"
                onclick="addRow('batchRows', batchRowTemplate)">
                + Add Batch Row
            </button>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════
         SECTION 3 – Eligibility
    ══════════════════════════════════════════════════════════════════════════ --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-warning text-dark fw-bold">🎓 Eligibility Criteria</div>
        <div class="card-body">
            <div id="eligibilityRows">
                @php $eligibilities = old('eligibilities', $isEdit ? $course->eligibilities->toArray() : []); @endphp
                @foreach($eligibilities as $i => $item)
                <div class="mb-3 eligibility-row border rounded p-3">
                    <div class="row g-2 mb-2">
                        <div class="col-md-4">
                            <label class="form-label small">Category</label>
                            <input type="text" name="eligibilities[{{ $i }}][category]"
                                class="form-control" placeholder="e.g. Qualification, Age Limit"
                                value="{{ $item['category'] ?? '' }}">
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small">Description</label>
                            <textarea name="eligibilities[{{ $i }}][description]"
                                class="form-control" rows="2"
                                placeholder="Details...">{{ $item['description'] ?? '' }}</textarea>
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="button" class="btn btn-outline-danger w-100"
                                onclick="removeRow(this)">✕</button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-sm btn-warning mt-2"
                onclick="addRow('eligibilityRows', eligibilityRowTemplate)">
                + Add Eligibility
            </button>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════
         SECTION 4 – Fees Structure
    ══════════════════════════════════════════════════════════════════════════ --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-info text-white fw-bold">💰 Fees Structure</div>
        <div class="card-body">
            <div id="feesRows">
                @php $fees = old('fees', $isEdit ? $course->fees->toArray() : []); @endphp
                @foreach($fees as $i => $fee)
                <div class="row g-2 mb-2 fees-row">
                    <div class="col-md-3">
                        <input type="text" name="fees[{{ $i }}][fee_label]"
                            class="form-control" placeholder="Label (e.g. Tuition Fees)"
                            value="{{ $fee['fee_label'] ?? '' }}">
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="fees[{{ $i }}][year_1_amount]"
                            class="form-control" placeholder="Year I (₹)"
                            value="{{ $fee['year_1_amount'] ?? '' }}" min="0">
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="fees[{{ $i }}][year_2_amount]"
                            class="form-control" placeholder="Year II (₹)"
                            value="{{ $fee['year_2_amount'] ?? '' }}" min="0">
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="fees[{{ $i }}][year_3_amount]"
                            class="form-control" placeholder="Year III (₹)"
                            value="{{ $fee['year_3_amount'] ?? '' }}" min="0">
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="fees[{{ $i }}][fee_note]"
                            class="form-control" placeholder="Note (optional)"
                            value="{{ $fee['fee_note'] ?? '' }}">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-outline-danger w-100"
                            onclick="removeRow(this)">✕</button>
                    </div>
                </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-sm btn-info text-white mt-2"
                onclick="addRow('feesRows', feesRowTemplate)">
                + Add Fee Row
            </button>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════
         SECTION 5 – Area of Study
    ══════════════════════════════════════════════════════════════════════════ --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-secondary text-white fw-bold">📖 Area of Study</div>
        <div class="card-body">
            <div id="studyRows">
                @php $studyAreas = old('study_areas', $isEdit ? $course->studyAreas->toArray() : []); @endphp
                @foreach($studyAreas as $i => $area)
                <div class="row g-2 mb-2 study-row">
                    <div class="col-md-4">
                        <input type="text" name="study_areas[{{ $i }}][title]"
                            class="form-control" placeholder="e.g. Navigation of Ships"
                            value="{{ $area['title'] ?? '' }}">
                    </div>
                    <div class="col-md-7">
                        <textarea name="study_areas[{{ $i }}][description]"
                            class="form-control" rows="1"
                            placeholder="Description (optional)">{{ $area['description'] ?? '' }}</textarea>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-outline-danger w-100"
                            onclick="removeRow(this)">✕</button>
                    </div>
                </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-sm btn-secondary mt-2"
                onclick="addRow('studyRows', studyRowTemplate)">
                + Add Study Area
            </button>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════
         SECTION 6 – Laboratories
    ══════════════════════════════════════════════════════════════════════════ --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-dark text-white fw-bold">🔬 Laboratories</div>
        <div class="card-body">
            <div id="labRows">
                @php $labs = old('laboratories', $isEdit ? $course->laboratories->toArray() : []); @endphp
                @foreach($labs as $i => $lab)
                <div class="row g-2 mb-2 lab-row">
                    <div class="col-md-4">
                        <input type="text" name="laboratories[{{ $i }}][name]"
                            class="form-control" placeholder="e.g. Navigation Laboratory"
                            value="{{ $lab['name'] ?? '' }}">
                    </div>
                    <div class="col-md-7">
                        <textarea name="laboratories[{{ $i }}][description]"
                            class="form-control" rows="1"
                            placeholder="Description (optional)">{{ $lab['description'] ?? '' }}</textarea>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-outline-danger w-100"
                            onclick="removeRow(this)">✕</button>
                    </div>
                </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-sm btn-dark mt-2"
                onclick="addRow('labRows', labRowTemplate)">
                + Add Laboratory
            </button>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════
         SECTION 7 – Documents Needed
    ══════════════════════════════════════════════════════════════════════════ --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-danger text-white fw-bold">📋 Documents Needed</div>
        <div class="card-body">
            <div id="docRows">
                @php $documents = old('documents', $isEdit ? $course->documents->toArray() : []); @endphp
                @foreach($documents as $i => $doc)
                <div class="row g-2 mb-2 doc-row align-items-center">
                    <div class="col-md-4">
                        <input type="text" name="documents[{{ $i }}][document_name]"
                            class="form-control" placeholder="e.g. Passport"
                            value="{{ $doc['document_name'] ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="documents[{{ $i }}][note]"
                            class="form-control" placeholder="Note (optional)"
                            value="{{ $doc['note'] ?? '' }}">
                    </div>
                    <div class="col-md-2">
                        <div class="form-check mt-1">
                            <input class="form-check-input" type="checkbox"
                                name="documents[{{ $i }}][is_mandatory]" value="1"
                                {{ ($doc['is_mandatory'] ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label">Mandatory</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-outline-danger w-100"
                            onclick="removeRow(this)">✕ Remove</button>
                    </div>
                </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-sm btn-danger mt-2"
                onclick="addRow('docRows', docRowTemplate)">
                + Add Document
            </button>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════
         SECTION 8 – Rules & Regulations
         FIX #2: Uses its own $rules variable (was incorrectly reusing $batches)
         FIX #2: Field names are rules[n][label] (were wrongly batches[n][label])
    ══════════════════════════════════════════════════════════════════════════ --}}

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-success text-white fw-bold">📜 Rules & Regulations</div>
        <div class="card-body">
            <div id="rulesRows">
                @php $rules = old('rulesAndRegulations', $isEdit ? $course->rulesAndRegulations->toArray() : []); @endphp
                @foreach($rules as $i => $rule)
                <div class="row g-2 mb-2 rules-row">
                    <div class="col-md-10">
                        <input type="text" name="rules[{{ $i }}][rules]"
                            class="form-control" placeholder="Rule text"
                            value="{{ $rule['rules'] ?? '' }}">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-outline-danger w-100"
                            onclick="removeRow(this)">✕ Remove</button>
                    </div>
                </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-sm btn-success mt-2"
                onclick="addRow('rulesRows', rulesRowTemplate)">
                + Add Rule
            </button>
        </div>
    </div>

    {{-- Submit --}}
    <div class="d-flex gap-3 mb-5">
        <button type="submit" class="btn btn-primary px-5">
            {{ $isEdit ? '💾 Update Course' : '✅ Save Course' }}
        </button>
        <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
    </div>

</form>

{{-- ══════════════════════════════════════════════════════════════════════════
     JS – Dynamic repeater rows
══════════════════════════════════════════════════════════════════════════════ --}}
<script>
// FIX #3: Each section has its own dedicated counter variable
// FIX #5: rulesIdx was missing entirely — now declared
let batchIdx       = {{ count($batches ?? []) }};
let eligibilityIdx = {{ count($eligibilities ?? []) }};
let feesIdx        = {{ count($fees ?? []) }};
let studyIdx       = {{ count($studyAreas ?? []) }};
let labIdx         = {{ count($labs ?? []) }};
let docIdx         = {{ count($documents ?? []) }};
let rulesIdx       = {{ count($rules ?? []) }};   // FIX #5: was missing

// Templates -----------------------------------------------------------------

function batchRowTemplate(i) {
    return `<div class="row g-2 mb-2 batch-row">
        <div class="col-md-5">
            <input type="text" name="batches[${i}][label]" class="form-control" placeholder="Label (e.g. Date of CET)">
        </div>
        <div class="col-md-5">
            <input type="text" name="batches[${i}][value]" class="form-control" placeholder="Value (e.g. 24 - May - 2026)">
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-outline-danger w-100" onclick="removeRow(this)">✕ Remove</button>
        </div>
    </div>`;
}

// FIX #2: rulesRowTemplate now uses rules[n][label] — not batches[n][label]
function rulesRowTemplate(i) {
    return `<div class="row g-2 mb-2 rules-row">
        <div class="col-md-10">
            <input type="text" name="rules[${i}][rules]" class="form-control" placeholder="Rule text">
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-outline-danger w-100" onclick="removeRow(this)">✕ Remove</button>
        </div>
    </div>`;
}

function eligibilityRowTemplate(i) {
    return `<div class="mb-3 eligibility-row border rounded p-3">
        <div class="row g-2 mb-2">
            <div class="col-md-4">
                <label class="form-label small">Category</label>
                <input type="text" name="eligibilities[${i}][category]" class="form-control" placeholder="e.g. Qualification, Age Limit">
            </div>
            <div class="col-md-7">
                <label class="form-label small">Description</label>
                <textarea name="eligibilities[${i}][description]" class="form-control" rows="2" placeholder="Details..."></textarea>
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-outline-danger w-100" onclick="removeRow(this)">✕</button>
            </div>
        </div>
    </div>`;
}

function feesRowTemplate(i) {
    return `<div class="row g-2 mb-2 fees-row">
        <div class="col-md-3">
            <input type="text" name="fees[${i}][fee_label]" class="form-control" placeholder="Label (e.g. Tuition Fees)">
        </div>
        <div class="col-md-2">
            <input type="number" name="fees[${i}][year_1_amount]" class="form-control" placeholder="Year I (₹)" min="0">
        </div>
        <div class="col-md-2">
            <input type="number" name="fees[${i}][year_2_amount]" class="form-control" placeholder="Year II (₹)" min="0">
        </div>
        <div class="col-md-2">
            <input type="number" name="fees[${i}][year_3_amount]" class="form-control" placeholder="Year III (₹)" min="0">
        </div>
        <div class="col-md-2">
            <input type="text" name="fees[${i}][fee_note]" class="form-control" placeholder="Note (optional)">
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-outline-danger w-100" onclick="removeRow(this)">✕</button>
        </div>
    </div>`;
}

function studyRowTemplate(i) {
    return `<div class="row g-2 mb-2 study-row">
        <div class="col-md-4">
            <input type="text" name="study_areas[${i}][title]" class="form-control" placeholder="e.g. Navigation of Ships">
        </div>
        <div class="col-md-7">
            <textarea name="study_areas[${i}][description]" class="form-control" rows="1" placeholder="Description (optional)"></textarea>
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-outline-danger w-100" onclick="removeRow(this)">✕</button>
        </div>
    </div>`;
}

function labRowTemplate(i) {
    return `<div class="row g-2 mb-2 lab-row">
        <div class="col-md-4">
            <input type="text" name="laboratories[${i}][name]" class="form-control" placeholder="e.g. Navigation Laboratory">
        </div>
        <div class="col-md-7">
            <textarea name="laboratories[${i}][description]" class="form-control" rows="1" placeholder="Description (optional)"></textarea>
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-outline-danger w-100" onclick="removeRow(this)">✕</button>
        </div>
    </div>`;
}

function docRowTemplate(i) {
    return `<div class="row g-2 mb-2 doc-row align-items-center">
        <div class="col-md-4">
            <input type="text" name="documents[${i}][document_name]" class="form-control" placeholder="e.g. Passport">
        </div>
        <div class="col-md-4">
            <input type="text" name="documents[${i}][note]" class="form-control" placeholder="Note (optional)">
        </div>
        <div class="col-md-2">
            <div class="form-check mt-1">
                <input class="form-check-input" type="checkbox" name="documents[${i}][is_mandatory]" value="1" checked>
                <label class="form-check-label">Mandatory</label>
            </div>
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-outline-danger w-100" onclick="removeRow(this)">✕ Remove</button>
        </div>
    </div>`;
}

// FIX #3 & #4: Every container has its own counter; no duplicates
const counters = {
    batchRows:       () => batchIdx++,
    rulesRows:       () => rulesIdx++,   // FIX #3: was sharing batchIdx; FIX #4: was duplicated
    eligibilityRows: () => eligibilityIdx++,
    feesRows:        () => feesIdx++,
    studyRows:       () => studyIdx++,
    labRows:         () => labIdx++,
    docRows:         () => docIdx++,
};

function addRow(containerId, templateFn) {
    const container = document.getElementById(containerId);
    const idx = counters[containerId]();
    container.insertAdjacentHTML('beforeend', templateFn(idx));
}

function removeRow(btn) {
    btn.closest('.batch-row, .rules-row, .eligibility-row, .fees-row, .study-row, .lab-row, .doc-row').remove();
}
</script>
