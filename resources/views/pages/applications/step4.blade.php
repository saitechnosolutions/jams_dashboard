{{-- Step 4: 10th Standard + 12th Standard Education Details --}}
@php $a = $app ?? null; @endphp

{{-- 10th Standard --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-book text-primary me-2"></i>10th Standard Details</h6>
    </div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-4">
                <label class="form-label fw-semibold">School Name <span class="text-danger">*</span></label>
                <input type="text" name="tenth_school_name"
                       class="form-control @error('tenth_school_name') is-invalid @enderror"
                       placeholder="Full school name"
                       value="{{ old('tenth_school_name', $a?->tenth_school_name) }}">
                @error('tenth_school_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Name of the Board <span class="text-danger">*</span></label>
                <input type="text" name="tenth_board"
                       class="form-control @error('tenth_board') is-invalid @enderror"
                       placeholder="e.g. CBSE, ICSE, State Board"
                       value="{{ old('tenth_board', $a?->tenth_board) }}">
                @error('tenth_board') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Year of Passing <span class="text-danger">*</span></label>
                <input type="number" name="tenth_year_of_passing" min="1990" max="{{ date('Y') }}"
                       class="form-control @error('tenth_year_of_passing') is-invalid @enderror"
                       placeholder="{{ date('Y') }}"
                       value="{{ old('tenth_year_of_passing', $a?->tenth_year_of_passing) }}">
                @error('tenth_year_of_passing') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>



            {{-- Overall marks --}}
            <div class="col-12"><hr class="my-1"><small class="text-muted fw-semibold text-uppercase" style="font-size:11px;letter-spacing:.5px;">Overall Marks</small></div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Total Marks <span class="text-danger">*</span></label>
                <input type="number" name="tenth_total_mark" min="0" step="0.01"
                       class="form-control @error('tenth_total_mark') is-invalid @enderror"
                       placeholder="e.g. 500"
                       value="{{ old('tenth_total_mark', $a?->tenth_total_mark) }}"
                       oninput="calcPct('tenth')">
                @error('tenth_total_mark') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Marks Obtained <span class="text-danger">*</span></label>
                <input type="number" name="tenth_obtained_mark" min="0" step="0.01"
                       class="form-control @error('tenth_obtained_mark') is-invalid @enderror"
                       placeholder="e.g. 420"
                       value="{{ old('tenth_obtained_mark', $a?->tenth_obtained_mark) }}"
                       oninput="calcPct('tenth')">
                @error('tenth_obtained_mark') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Percentage <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="number" name="tenth_percentage" min="0" max="100" step="0.01"
                           id="tenth_percentage"
                           class="form-control @error('tenth_percentage') is-invalid @enderror"
                           placeholder=""
                           value="{{ old('tenth_percentage', $a?->tenth_percentage) }}">
                    <span class="input-group-text">%</span>
                    @error('tenth_percentage') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- English marks --}}
            <div class="col-12"><hr class="my-1"><small class="text-muted fw-semibold text-uppercase" style="font-size:11px;letter-spacing:.5px;">English Marks</small></div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">English Total <span class="text-danger">*</span></label>
                <input type="number" name="tenth_english_total" min="0" step="0.01"
                       class="form-control @error('tenth_english_total') is-invalid @enderror"
                       placeholder="e.g. 100"
                       value="{{ old('tenth_english_total', $a?->tenth_english_total) }}"
                       oninput="calcPct('tenth_eng')">
                @error('tenth_english_total') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Marks Obtained <span class="text-danger">*</span></label>
                <input type="number" name="tenth_english_obtained" min="0" step="0.01"
                       class="form-control @error('tenth_english_obtained') is-invalid @enderror"
                       placeholder="e.g. 85"
                       value="{{ old('tenth_english_obtained', $a?->tenth_english_obtained) }}"
                       oninput="calcPct('tenth_eng')">
                @error('tenth_english_obtained') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Percentage <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="number" name="tenth_english_percentage" min="0" max="100" step="0.01"
                           id="tenth_eng_percentage"
                           class="form-control @error('tenth_english_percentage') is-invalid @enderror"
                           placeholder=""
                           value="{{ old('tenth_english_percentage', $a?->tenth_english_percentage) }}">
                    <span class="input-group-text">%</span>
                    @error('tenth_english_percentage') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

        </div>
    </div>
</div>

{{-- 12th Standard --}}
<div class="card shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-book-half text-primary me-2"></i>Have you completed 12th standard?</h6>
        <div class="form-check form-switch mb-0">
            <input type="hidden" name="has_passed_12th" value="0">

            <input class="form-check-input" type="checkbox" name="has_passed_12th" value="1"
                   id="has_passed_12th"
                   {{ old('has_passed_12th', $a?->has_passed_12th) ? 'checked' : '' }}
                   onchange="toggle12th(this.checked)">
            <label class="form-check-label fw-semibold" for="has_passed_12th">
                Yes, I have completed it
            </label>
        </div>
    </div>
    <div class="card-body" id="twelfth_fields"
         style="{{ old('has_passed_12th', $a?->has_passed_12th) ? '' : 'display:none' }}">
        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label fw-semibold">School Name</label>
                <input type="text" name="twelfth_school_name"
                       class="form-control @error('twelfth_school_name') is-invalid @enderror"
                       placeholder="Full school name"
                       value="{{ old('twelfth_school_name', $a?->twelfth_school_name) }}">
                @error('twelfth_school_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Name of the Board</label>
                <input type="text" name="twelfth_board"
                       class="form-control @error('twelfth_board') is-invalid @enderror"
                       placeholder="e.g. CBSE, State Board"
                       value="{{ old('twelfth_board', $a?->twelfth_board) }}">
                @error('twelfth_board') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-2">
                <label class="form-label fw-semibold">Year of Passing</label>
                <input type="number" name="twelfth_year_of_passing" min="1990" max="{{ date('Y') }}"
                       class="form-control @error('twelfth_year_of_passing') is-invalid @enderror"
                       placeholder="{{ date('Y') }}"
                       value="{{ old('twelfth_year_of_passing', $a?->twelfth_year_of_passing) }}">
                @error('twelfth_year_of_passing') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>




            <div class="col-12"><hr class="my-1"><small class="text-muted fw-semibold text-uppercase" style="font-size:11px;letter-spacing:.5px;">Subject Marks (Physics + Chemistry + Maths)</small></div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Total Mark (P+C+M)</label>
                <input type="number" name="twelfth_total_mark" min="0" step="0.01"
                       class="form-control @error('twelfth_total_mark') is-invalid @enderror"
                       placeholder="e.g. 300"
                       value="{{ old('twelfth_total_mark', $a?->twelfth_total_mark) }}"
                       oninput="calcPct('twelfth')">
                @error('twelfth_total_mark') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Physics</label>
                <input type="number" name="twelfth_physics" min="0" step="0.01"
                       class="form-control @error('twelfth_physics') is-invalid @enderror"
                       placeholder="Physics marks"
                       value="{{ old('twelfth_physics', $a?->twelfth_physics) }}">
                @error('twelfth_physics') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Chemistry</label>
                <input type="number" name="twelfth_chemistry" min="0" step="0.01"
                       class="form-control @error('twelfth_chemistry') is-invalid @enderror"
                       placeholder="Chemistry marks"
                       value="{{ old('twelfth_chemistry', $a?->twelfth_chemistry) }}">
                @error('twelfth_chemistry') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Maths</label>
                <input type="number" name="twelfth_maths" min="0" step="0.01"
                       class="form-control @error('twelfth_maths') is-invalid @enderror"
                       placeholder="Maths marks"
                       value="{{ old('twelfth_maths', $a?->twelfth_maths) }}">
                @error('twelfth_maths') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Percentage</label>
                <div class="input-group">
                    <input type="number" name="twelfth_percentage" min="0" max="100" step="0.01"
                           id="twelfth_percentage"
                           class="form-control @error('twelfth_percentage') is-invalid @enderror"
                           placeholder="Auto-calc"
                           value="{{ old('twelfth_percentage', $a?->twelfth_percentage) }}">
                    <span class="input-group-text">%</span>
                </div>
            </div>

            <div class="col-12"><hr class="my-1"><small class="text-muted fw-semibold text-uppercase" style="font-size:11px;letter-spacing:.5px;">English Marks</small></div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">English Total</label>
                <input type="number" name="twelfth_english_total" min="0" step="0.01"
                       class="form-control" placeholder="e.g. 100"
                       value="{{ old('twelfth_english_total', $a?->twelfth_english_total) }}"
                       oninput="calcPct('twelfth_eng')">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Marks Obtained</label>
                <input type="number" name="twelfth_english_obtained" min="0" step="0.01"
                       class="form-control" placeholder="e.g. 78"
                       value="{{ old('twelfth_english_obtained', $a?->twelfth_english_obtained) }}"
                       oninput="calcPct('twelfth_eng')">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Percentage</label>
                <div class="input-group">
                    <input type="number" name="twelfth_english_percentage" min="0" max="100" step="0.01"
                           id="twelfth_eng_percentage"
                           class="form-control" placeholder="Auto-calc"
                           value="{{ old('twelfth_english_percentage', $a?->twelfth_english_percentage) }}">
                    <span class="input-group-text">%</span>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-book text-primary me-2"></i>IMU CET Details</h6>
    </div>
    <div class="card-body">
        <div class="row g-3">



            <div class="col-md-4">
                <label class="form-label fw-semibold">IMU CET Rank</label>
                <input type="number" name="imect_rank"
                       class="form-control @error('imect_rank') is-invalid @enderror"
                       placeholder="IMUCET"
                       value="{{ old('imect_rank', $a?->imect_rank) }}">
                @error('imect_rank') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>





        </div>
    </div>
</div>

@section('js')
<script>
function toggle12th(show) {
    document.getElementById('twelfth_fields').style.display = show ? '' : 'none';
}

function calcPct(prefix) {
    const map = {
        'tenth':     ['[name="tenth_total_mark"]',   '[name="tenth_obtained_mark"]',   '#tenth_percentage'],
        'tenth_eng': ['[name="tenth_english_total"]','[name="tenth_english_obtained"]','#tenth_eng_percentage'],
        'twelfth':   ['[name="twelfth_total_mark"]', null, '#twelfth_percentage'],
        'twelfth_eng':['[name="twelfth_english_total"]','[name="twelfth_english_obtained"]','#twelfth_eng_percentage'],
    };
    const [totalSel, obtSel, pctSel] = map[prefix] || [];
    if (!totalSel || !pctSel) return;

    if (prefix === 'twelfth') {
        const p = parseFloat(document.querySelector('[name="twelfth_physics"]')?.value) || 0;
        const c = parseFloat(document.querySelector('[name="twelfth_chemistry"]')?.value) || 0;
        const m = parseFloat(document.querySelector('[name="twelfth_maths"]')?.value) || 0;
        const total = parseFloat(document.querySelector(totalSel)?.value) || 0;
        if (total > 0) {
            document.querySelector(pctSel).value = (((p+c+m)/total)*100).toFixed(2);
        }
        return;
    }

    const total = parseFloat(document.querySelector(totalSel)?.value) || 0;
    const obt   = parseFloat(document.querySelector(obtSel)?.value)   || 0;
    if (total > 0) {
        document.querySelector(pctSel).value = ((obt / total) * 100).toFixed(2);
    }
}

// Also recalculate 12th when subject marks change
['twelfth_physics','twelfth_chemistry','twelfth_maths'].forEach(n => {
    document.querySelector(`[name="${n}"]`)?.addEventListener('input', () => calcPct('twelfth'));
});
</script>
@endsection
