{{-- Step 5: Degree / Diploma + College Details --}}
@php $a = $app ?? null; @endphp


{{-- College Details --}}
<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-building text-primary me-2"></i>ITI Details</h6>
        <small class="text-muted">Fill if applicable</small>
    </div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-4">
                <label class="form-label fw-semibold">Select Your Qualification</label>
                <select name="college_qualification"
                        class="form-select @error('college_qualification') is-invalid @enderror">
                    <option value="">— Select —</option>
                    @foreach(['ITI'] as $q)
                        <option value="{{ $q }}"
                            {{ old('college_qualification', $a?->college_qualification)==$q ? 'selected' : '' }}>
                            {{ $q }}
                        </option>
                    @endforeach
                </select>
                @error('college_qualification') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">College / Institution Name</label>
                <input type="text" name="college_institution"
                       class="form-control @error('college_institution') is-invalid @enderror"
                       placeholder="College or institution name"
                       value="{{ old('college_institution', $a?->college_institution) }}">
                @error('college_institution') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Department</label>
                <input type="text" name="department_name"
                       class="form-control @error('department_name') is-invalid @enderror"
                       placeholder="Department name"
                       value="{{ old('department_name', $a?->department_name) }}">
                @error('department_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-5">
                <label class="form-label fw-semibold">Name of the Board / University</label>
                <input type="text" name="college_board"
                       class="form-control @error('college_board') is-invalid @enderror"
                       placeholder="University or board name"
                       value="{{ old('college_board', $a?->college_board) }}">
                @error('college_board') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Year of Passing</label>
                <input type="number" name="college_year_of_passing" min="1990" max="{{ date('Y') }}"
                       class="form-control @error('college_year_of_passing') is-invalid @enderror"
                       placeholder="{{ date('Y') }}"
                       value="{{ old('college_year_of_passing', $a?->college_year_of_passing) }}">
                @error('college_year_of_passing') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{--  <div class="col-md-4">
                <label class="form-label fw-semibold">Course Name</label>
                <input type="text" name="college_course_name"
                       class="form-control @error('college_course_name') is-invalid @enderror"
                       placeholder="e.g. Computer Science and Engineering"
                       value="{{ old('college_course_name', $a?->college_course_name) }}">
                @error('college_course_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>  --}}

             <div class="col-md-4">
                <label class="form-label fw-semibold">Percentage</label>
                <div class="input-group">
                    <input type="number" name="iti_percentage" min="0" max="100" step="0.01"
                           class="form-control @error('iti_percentage') is-invalid @enderror"
                           placeholder="0.00"
                           value="{{ old('iti_percentage', $a?->iti_percentage) }}">
                    <span class="input-group-text">%</span>
                    @error('iti_percentage') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

        </div>
    </div>
</div>

{{-- Degree / Diploma --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-award text-primary me-2"></i>Diploma</h6>
        <small class="text-muted">Fill if applicable</small>
    </div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-4">
                <label class="form-label fw-semibold">Select Your Qualification</label>
                <select name="diploma_qualification"
                        class="form-select @error('diploma_qualification') is-invalid @enderror">
                    <option value="">— Select —</option>
                    @foreach(['Diploma'] as $q)
                        <option value="{{ $q }}"
                            {{ old('diploma_qualification', $a?->diploma_qualification)==$q ? 'selected' : '' }}>
                            {{ $q }}
                        </option>
                    @endforeach
                </select>
                @error('diploma_qualification') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">College / Institution Name</label>
                <input type="text" name="diploma_institution"
                       class="form-control @error('diploma_institution') is-invalid @enderror"
                       placeholder="Institution name"
                       value="{{ old('diploma_institution', $a?->diploma_institution) }}">
                @error('diploma_institution') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

             <div class="col-md-4">
                <label class="form-label fw-semibold">Department</label>
                <input type="text" name="department_name"
                       class="form-control @error('department_name') is-invalid @enderror"
                       placeholder="Department name"
                       value="{{ old('department_name', $a?->department_name) }}">
                @error('department_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-5">
                <label class="form-label fw-semibold">Name of the Board / University</label>
                <input type="text" name="diploma_board"
                       class="form-control @error('diploma_board') is-invalid @enderror"
                       placeholder="Board or university name"
                       value="{{ old('diploma_board', $a?->diploma_board) }}">
                @error('diploma_board') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Year of Passing</label>
                <input type="number" name="diploma_year_of_passing" min="1990" max="{{ date('Y') }}"
                       class="form-control @error('diploma_year_of_passing') is-invalid @enderror"
                       placeholder="{{ date('Y') }}"
                       value="{{ old('diploma_year_of_passing', $a?->diploma_year_of_passing) }}">
                @error('diploma_year_of_passing') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{--  <div class="col-md-2">
                <label class="form-label fw-semibold">English Marks</label>
                <input type="number" name="diploma_english_obtained" min="0" step="0.01"
                       class="form-control @error('diploma_english_obtained') is-invalid @enderror"
                       placeholder="Marks"
                       value="{{ old('diploma_english_obtained', $a?->diploma_english_obtained) }}">
                @error('diploma_english_obtained') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>  --}}

            <div class="col-md-4">
                <label class="form-label fw-semibold">Percentage</label>
                <div class="input-group">
                    <input type="number" name="diploma_percentage" min="0" max="100" step="0.01"
                           class="form-control @error('diploma_percentage') is-invalid @enderror"
                           placeholder="0.00"
                           value="{{ old('diploma_percentage', $a?->diploma_percentage) }}">
                    <span class="input-group-text">%</span>
                    @error('diploma_percentage') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

        </div>
    </div>
</div>



{{-- College Details --}}
<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-building text-primary me-2"></i>Degree Details</h6>
        <small class="text-muted">Fill if applicable</small>
    </div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-4">
                <label class="form-label fw-semibold">Select Your Qualification</label>
                <select name="degree_college_qualification"
                        class="form-select @error('degree_college_qualification') is-invalid @enderror">
                    <option value="">— Select —</option>
                    @foreach(['Degree'] as $q)
                        <option value="{{ $q }}"
                            {{ old('degree_college_qualification', $a?->degree_college_qualification)==$q ? 'selected' : '' }}>
                            {{ $q }}
                        </option>
                    @endforeach
                </select>
                @error('degree_college_qualification') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">College / Institution Name</label>
                <input type="text" name="degree_college_institution"
                       class="form-control @error('degree_college_institution') is-invalid @enderror"
                       placeholder="College or institution name"
                       value="{{ old('degree_college_institution', $a?->degree_college_institution) }}">
                @error('degree_college_institution') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Department</label>
                <input type="text" name="degree_department_name"
                       class="form-control @error('degree_department_name') is-invalid @enderror"
                       placeholder="Department name"
                       value="{{ old('degree_department_name', $a?->degree_department_name) }}">
                @error('degree_department_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-5">
                <label class="form-label fw-semibold">Name of the Board / University</label>
                <input type="text" name="degree_college_board"
                       class="form-control @error('degree_college_board') is-invalid @enderror"
                       placeholder="University or board name"
                       value="{{ old('degree_college_board', $a?->degree_college_board) }}">
                @error('degree_college_board') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Year of Passing</label>
                <input type="number" name="degree_college_year_of_passing" min="1990" max="{{ date('Y') }}"
                       class="form-control @error('degree_college_year_of_passing') is-invalid @enderror"
                       placeholder="{{ date('Y') }}"
                       value="{{ old('degree_college_year_of_passing', $a?->degree_college_year_of_passing) }}">
                @error('degree_college_year_of_passing') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Percentage</label>
                <div class="input-group">
                    <input type="number" name="degree_percentage" min="0" max="100" step="0.01"
                           class="form-control @error('degree_percentage') is-invalid @enderror"
                           placeholder="0.00"
                           value="{{ old('degree_percentage', $a?->degree_percentage) }}">
                    <span class="input-group-text">%</span>
                    @error('degree_percentage') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            {{--  <div class="col-md-4">
                <label class="form-label fw-semibold">Course Name</label>
                <input type="text" name="college_course_name"
                       class="form-control @error('college_course_name') is-invalid @enderror"
                       placeholder="e.g. Computer Science and Engineering"
                       value="{{ old('college_course_name', $a?->college_course_name) }}">
                @error('college_course_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>  --}}

        </div>
    </div>
</div>
