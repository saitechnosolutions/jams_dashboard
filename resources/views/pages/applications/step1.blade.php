{{-- Step 1: Program Details --}}
@php $a = $app ?? null; @endphp

<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-mortarboard text-primary me-2"></i>Program Details</h6>
    </div>
    <div class="card-body">
        <div class="row g-3">

            {{--  {{ $roleName }}  --}}

            @if($roleName == 'super admin' || $roleName == 'agent')

            <div class="col-md-6">
    <label class="form-label fw-semibold">Select Student <span class="text-danger">*</span></label>
   @php
    $students = App\Models\User::where('user_type', 'student')->get();
@endphp

<select id="student_id" name="student_id" class="form-select @error('student_id') is-invalid @enderror">
    <option value="">— Select Student —</option>

    @forelse($students as $student)>
        {{--  <option value="{{ $student->id }}" {{ ($student->id == ($a?->student_id ?? null)) ? 'selected' : '' }}>  --}}
            {{ $student->name }}
        </option>
    @empty
        <option value="">No students found</option>
    @endforelse
</select>
</div>

            @endif

           <div class="col-md-6">
    <label class="form-label fw-semibold">Course <span class="text-danger">*</span></label>
    <select id="course_id" name="course_id" class="form-select @error('course_id') is-invalid @enderror">
        <option value="">— Select Course —</option>
        @foreach($courses as $course)
            <option value="{{ $course->id }}"
                {{ $courseId == $course->id ? 'selected' : '' }}>
                {{ $course->name }}
            </option>
        @endforeach
    </select>
</div>

            <div class="col-md-6">
    <label class="form-label fw-semibold">Batch <span class="text-danger">*</span></label>

    <select id="batch_id" name="batch_id" class="form-select @error('batch_id') is-invalid @enderror">

        <option value="">— Select Batch —</option>
        @if($batches)
            @foreach($batches as $batch)?
                {{--  <option value="{{ $batch->id }}" >{{ $batch->batch_name }}</option>  --}}
            @endforeach
        @endif
    </select>
    <span id="perBatchCount" style="color:red"></span>
</div>


            <div class="col-md-6">
                <label class="form-label fw-semibold">Duration <span class="text-danger">*</span></label>
                <input type="text" name="duration"
                       class="form-control @error('duration') is-invalid @enderror"
                       placeholder="e.g. 6 Months / 1 Year"
                       id="duration"
                       value="" readonly>
                @error('duration') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

        </div>
    </div>
</div>
