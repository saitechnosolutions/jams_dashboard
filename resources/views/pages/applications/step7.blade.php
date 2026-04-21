{{-- Step 7: Student Declaration + Parent Declaration --}}
@php $a = $app ?? null; @endphp

{{-- Student Declaration --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-pen text-primary me-2"></i>Student Declaration</h6>
    </div>
    <div class="card-body">

        <div class="bg-light rounded p-3 mb-4" style="font-size:14px; line-height:1.8;">
            <p class="fw-semibold mb-3">I hereby declare and confirm that:</p>
            <ol class="mb-0">
                <li class="mb-2">All the information provided in this application form is true, complete, and accurate to the best of my knowledge and belief.</li>
                <li class="mb-2">I have not concealed any material information that may affect my admission. In the event of any information being found false or incorrect, I understand my admission may be cancelled.</li>
                <li class="mb-2">I will abide by the rules, regulations, and code of conduct of the institution throughout the duration of the course.</li>
                <li class="mb-2">I understand that admission to the course is subject to fulfilling the eligibility criteria, availability of seats, and satisfactory medical fitness.</li>
                <li class="mb-2">I agree to pay the course fees as per the schedule provided by the institution and understand that fees once paid are non-refundable unless otherwise stated.</li>
                <li class="mb-2">I will not involve myself in any activities that are prejudicial to the interest of the institution or fellow students.</li>
                <li class="mb-0">I understand that the institution reserves the right to modify course content, schedule, and faculty as deemed necessary without prior notice.</li>
            </ol>
        </div>

        <div class="form-check @error('student_declaration') is-invalid @enderror">
            <input type="hidden" name="student_declaration" value="0">
            <input class="form-check-input @error('student_declaration') is-invalid @enderror"
                   type="checkbox" name="student_declaration" value="1"
                   id="student_declaration"
                   {{ old('student_declaration', $a?->student_declaration) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="student_declaration">
                I have read and agree to all the above declarations.
                <span class="text-danger">*</span>
            </label>
        </div>
        @error('student_declaration')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror

    </div>
</div>

{{-- Parent / Guardian Declaration --}}
<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-people text-primary me-2"></i>Declaration by Parents / Guardian</h6>
    </div>
    <div class="card-body">

        <div class="bg-light rounded p-3 mb-4" style="font-size:14px; line-height:1.8;">
            <p class="fw-semibold mb-3">We/I, the parent(s)/guardian of the applicant, hereby declare that:</p>
            <ol class="mb-0">
                <li class="mb-2">We have verified all the information provided in this application and confirm that it is true and accurate to the best of our knowledge.</li>
                <li class="mb-2">We take full responsibility for the conduct and behaviour of our ward during the course of study at the institution.</li>
                <li class="mb-2">We agree to pay all fees and dues as per the schedule set by the institution within the stipulated time frame.</li>
                <li class="mb-2">We understand and accept that the institution's decision regarding admission, course assessment, and disciplinary matters is final and binding.</li>
                <li class="mb-0">We acknowledge that we have been informed of all the rules, regulations, and policies of the institution and agree that our ward will comply with the same.</li>
            </ol>
        </div>

        <div class="form-check @error('parent_declaration') is-invalid @enderror">
            <input type="hidden" name="parent_declaration" value="0">
            <input class="form-check-input @error('parent_declaration') is-invalid @enderror"
                   type="checkbox" name="parent_declaration" value="1"
                   id="parent_declaration"
                   {{ old('parent_declaration', $a?->parent_declaration) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="parent_declaration">
                I/We have read and agree to all the above declarations as Parent/Guardian.
                <span class="text-danger">*</span>
            </label>
        </div>
        @error('parent_declaration')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror

         <div class="form-check @error('terms_and_confitions') is-invalid @enderror">
            <input type="hidden" name="terms_and_confitions" value="0">
            <input class="form-check-input @error('terms_and_confitions') is-invalid @enderror"
                   type="checkbox" name="terms_and_confitions" value="1"
                   id="terms_and_confitions"
                   {{ old('terms_and_confitions', $a?->terms_and_confitions) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="terms_and_confitions">
                I/We have read Terms and Conditions <a href="{{ env('WEB_URL') . '/terms-and-conditions' }}">Click</a>
                <span class="text-danger">*</span>
            </label>
        </div>
        @error('terms_and_confitions')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror

         <div class="form-check @error('privacy_policy') is-invalid @enderror">
            <input type="hidden" name="privacy_policy" value="0">
            <input class="form-check-input @error('privacy_policy') is-invalid @enderror"
                   type="checkbox" name="privacy_policy" value="1"
                   id="privacy_policy"
                   {{ old('privacy_policy', $a?->privacy_policy) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="privacy_policy">
                I/We have read Privacy Policy <a href="{{ env('WEB_URL') . '/privacy-policy' }}">Click</a>
                <span class="text-danger">*</span>
            </label>
        </div>
        @error('privacy_policy')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror

         <div class="form-check @error('return_policy') is-invalid @enderror">
            <input type="hidden" name="return_policy" value="0">
            <input class="form-check-input @error('return_policy') is-invalid @enderror"
                   type="checkbox" name="return_policy" value="1"
                   id="return_policy"
                   {{ old('return_policy', $a?->return_policy) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="return_policy">
                I/We have read Return Policy <a href="{{ env('WEB_URL') . '/return-policy' }}">Click</a>
                <span class="text-danger">*</span>
            </label>
        </div>
        @error('return_policy')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror

        <div class="form-check @error('rules_and_regulations') is-invalid @enderror">
            <input type="hidden" name="rules_and_regulations" value="0">
            <input class="form-check-input @error('rules_and_regulations') is-invalid @enderror"
                   type="checkbox" name="rules_and_regulations" value="1"
                   id="rules_and_regulations"
                   {{ old('rules_and_regulations', $a?->rules_and_regulations) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="rules_and_regulations">
                I/We have read Rules and Regulations <a href="{{ env('WEB_URL') . '/rules-and-regulations' }}">Click</a>
                <span class="text-danger">*</span>
            </label>
        </div>
        @error('rules_and_regulations')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror

        <div class="alert alert-info mt-4 mb-0 d-flex align-items-start gap-2">
            <i class="bi bi-info-circle-fill flex-shrink-0 mt-1"></i>
            <div>
                <strong>Ready to Submit!</strong> After clicking "Submit Application", your application will be sent for review.
                Your application number will be generated and you can track the status from your dashboard.
            </div>
        </div>

    </div>
</div>
