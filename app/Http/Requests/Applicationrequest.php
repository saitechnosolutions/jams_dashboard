<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApplicationRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $step = (int) $this->input('current_step', 1);

        return match (true) {
            $step === 1 => $this->step1Rules(),
            $step === 2 => $this->step2Rules(),
            $step === 3 => $this->step3Rules(),
            $step === 4 => $this->step4Rules(),
            $step === 5 => $this->step5Rules(),
            $step === 6 => $this->step6Rules(),
            $step === 7 => $this->step7Rules(),
            $step === 8 => $this->step8Rules(),
            default     => $this->allRules(),
        };
    }

    // Step 1 — Program Details
    private function step1Rules(): array
    {
        return [
            'course_id'      => 'required|integer',
            'batch_id'       => 'required|integer',
            'duration'       => 'required|string|max:100',
        ];
    }

    // Step 2 — Personal + Contact + Identity
    private function step2Rules(): array
    {
        return [
            'first_name'     => 'required|string|max:100',
            'last_name'      => 'required|string|max:100',
            'date_of_birth' => 'required|date|before_or_equal:' . now()->subYears(18)->format('Y-m-d'),
            'gender'         => 'required|in:male,female,other',
            'region'         => 'nullable|string|max:100',
            'place_of_birth' => 'nullable|string|max:100',
            'community'      => 'nullable|string|max:100',
            'caste'          => 'nullable|string|max:100',
            'whatsapp_number'=> 'required|string|max:15',
            'phone_number'   => 'nullable|string|max:15',
            'email'          => 'required|email|max:180',
            'is_indian_citizen' => 'required|boolean',
            'aadhar_number'  => 'nullable|string|size:12',
            'passport_number'=> 'nullable|string|max:20',
            'has_indos_number'=> 'required|boolean',
            'indos_number'   => 'nullable|string|max:50',
            'medical_standard_med'   => 'required',

        ];
    }

    // Step 3 — Family & Address
    private function step3Rules(): array
    {
        return [
            'father_first_name' => 'required|string|max:100',
            'father_mobile'     => 'required|string|max:15',
            'mother_name'       => 'nullable|string|max:100',
            'mother_mobile'     => 'nullable|string|max:15',
            'annual_income'     => 'nullable|numeric|min:0',
            'present_address'   => 'required|string|max:500',
            'referred_through'  => 'nullable|string|max:200',
        ];
    }

    // Step 4 — 10th Details
    private function step4Rules(): array
    {
        return [
            'tenth_school_name'        => 'required|string|max:200',
            'tenth_board'              => 'required|string|max:100',
            'tenth_year_of_passing'    => 'required|digits:4|integer|min:1990|max:' . date('Y'),
            'tenth_total_mark'         => 'required|numeric|min:0',
            'tenth_obtained_mark'      => 'required|numeric|min:0|lte:tenth_total_mark',
            'tenth_percentage'         => 'required|numeric|min:0|max:100',
            'tenth_english_total'      => 'required|numeric|min:0',
            'tenth_english_obtained'   => 'required|numeric|min:0|lte:tenth_english_total',
            'tenth_english_percentage' => 'required|numeric|min:0|max:100',
            // 12th
            'has_passed_12th'               => 'required|boolean',
            'twelfth_school_name'           => 'nullable|required_if:has_passed_12th,1|string|max:200',
            'twelfth_board'                 => 'nullable|required_if:has_passed_12th,1|string|max:100',
            'twelfth_year_of_passing'       => 'nullable|required_if:has_passed_12th,1|digits:4|integer|min:1990|max:' . date('Y'),
            'twelfth_total_mark'            => 'nullable|required_if:has_passed_12th,1|numeric|min:0',
            'twelfth_physics'               => 'nullable|numeric|min:0',
            'twelfth_chemistry'             => 'nullable|numeric|min:0',
            'twelfth_maths'                 => 'nullable|numeric|min:0',
            'twelfth_percentage'            => 'nullable|required_if:has_passed_12th,1|numeric|min:0|max:100',
            'twelfth_english_total'         => 'nullable|numeric|min:0',
            'twelfth_english_obtained'      => 'nullable|numeric|min:0',
            'twelfth_english_percentage'    => 'nullable|numeric|min:0|max:100',
            'imect_rank'    => 'nullable',
        ];
    }

    // Step 5 — Degree / Diploma + College
    private function step5Rules(): array
    {
        return [
            'diploma_qualification'    => 'nullable|string|max:100',
            'diploma_institution'      => 'nullable|string|max:200',
            'diploma_board'            => 'nullable|string|max:100',
            'diploma_year_of_passing'  => 'nullable|digits:4|integer|min:1990|max:' . date('Y'),
            'diploma_english_obtained' => 'nullable|numeric|min:0',
            'diploma_percentage'       => 'nullable|numeric|min:0|max:100',
            'college_qualification'    => 'nullable|string|max:100',
            'college_institution'      => 'nullable|string|max:200',
            'college_board'            => 'nullable|string|max:100',
            'college_year_of_passing'  => 'nullable|digits:4|integer|min:1990|max:' . date('Y'),
            'college_course_name'      => 'nullable|string|max:200',
            'department'   => 'nullable',
        ];
    }

    // Step 6 — Documents
    private function step6Rules(): array
    {
        $maxKb   = 2048;
        $mimes   = 'jpeg,jpg,png,pdf';

        return [
            'doc_passport_photo'       => 'required|file|mimes:jpeg,jpg,png|max:' . $maxKb,
            'doc_tenth_marksheet'      => 'required|file|mimes:' . $mimes . '|max:' . $maxKb,
            'doc_twelfth_marksheet'    => 'nullable|file|mimes:' . $mimes . '|max:' . $maxKb,
            'doc_degree_certificate'   => 'nullable|file|mimes:' . $mimes . '|max:' . $maxKb,
            'doc_tc_migration'         => 'nullable|file|mimes:' . $mimes . '|max:' . $maxKb,
            'doc_community_certificate'=> 'nullable|file|mimes:' . $mimes . '|max:' . $maxKb,
            'doc_birth_certificate'    => 'nullable|file|mimes:' . $mimes . '|max:' . $maxKb,
            'doc_medical_fitness'      => 'nullable|file|mimes:' . $mimes . '|max:' . $maxKb,
            'doc_passport'      => 'nullable|file|mimes:' . $mimes . '|max:' . $maxKb,
            'doc_signature'      => 'nullable|file|mimes:' . $mimes . '|max:' . $maxKb,
            'doc_imect_rank_card'      => 'nullable|file|mimes:' . $mimes . '|max:' . $maxKb,
            'doc_degree_overall_marksheet_and_certificate'      => 'nullable|file|mimes:' . $mimes . '|max:' . $maxKb,
            'doc_iti_overall_marksheet_and_certificate'      => 'nullable|file|mimes:' . $mimes . '|max:' . $maxKb,
        ];
    }

    // Step 7 — Declarations
    private function step7Rules(): array
    {
        return [
            'student_declaration' => 'required|accepted',
            'parent_declaration'  => 'required|accepted',
            'terms_and_confitions'  => 'required|accepted',
            'privacy_policy'  => 'required|accepted',
            'return_policy'  => 'required|accepted',
        ];
    }

    // Step 8 — Final submit (re-validate critical fields)
    private function step8Rules(): array
    {
        return array_merge(
            $this->step1Rules(),
            $this->step2Rules(),
            $this->step3Rules()
        );
    }

    // Full rules for store/update
    private function allRules(): array
    {
        return [
            'course_id'      => 'required|integer',
            'batch_id'       => 'required|integer',
            'first_name'     => 'required|string|max:100',
            'last_name'      => 'required|string|max:100',
            'date_of_birth'  => 'required|date',
            'gender'         => 'required|in:male,female,other',
            'whatsapp_number'=> 'required|string|max:15',
            'email'          => 'required|email',
            'tenth_school_name' => 'required|string|max:200',
            'student_declaration' => 'required|accepted',
            'parent_declaration'  => 'required|accepted',
        ];
    }

    public function messages(): array
    {
        return [
            'course_id.required'           => 'Please select a course.',
            'batch_id.required'            => 'Please select a batch.',
            'first_name.required'          => 'First name is required.',
            'last_name.required'           => 'Last name is required.',
            'date_of_birth.required'       => 'Date of birth is required.',
            'date_of_birth.before'         => 'Date of birth must be in the past.',
            'gender.required'              => 'Please select a gender.',
            'whatsapp_number.required'     => 'WhatsApp number is required.',
            'email.required'               => 'Email address is required.',
            'email.email'                  => 'Please enter a valid email address.',
            'aadhar_number.size'           => 'Aadhar number must be exactly 12 digits.',
            'father_first_name.required'   => "Father's first name is required.",
            'father_mobile.required'       => "Father's mobile number is required.",
            'present_address.required'     => 'Present address is required.',
            'tenth_school_name.required'   => 'School name is required.',
            'tenth_board.required'         => 'Board name is required.',
            'tenth_year_of_passing.required' => 'Year of passing is required.',
            'student_declaration.accepted' => 'You must agree to the student declaration.',
            'parent_declaration.accepted'  => 'Parent/Guardian must agree to the declaration.',
            'doc_passport_photo.required'  => 'Passport size photo is required.',
            'doc_tenth_marksheet.required' => '10th mark sheet is required.',
        ];
    }
}
