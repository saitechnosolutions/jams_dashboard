<?php
// ============================================================
// FILE: app/Http/Requests/StoreContactRequest.php
// ============================================================
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class StorePersonalRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'application_id'           => ['required', 'integer', 'exists:applications,id'],

            // Identity
            'full_name'                => ['required', 'string', 'max:200', 'regex:/^[A-Z\s]+$/'],
            'date_of_birth'            => ['required', 'date', 'before:-15 years', 'after:-50 years'],
            'gender'                   => ['required', 'in:male,female'],
            'blood_group'              => ['nullable', 'in:A+,A-,B+,B-,O+,O-,AB+,AB-'],
            'mother_tongue'            => ['required', 'string', 'max:80'],
            'place_of_birth'           => ['required', 'string', 'max:100'],
            'religion'                 => ['nullable', 'string', 'max:80'],

            // Community
            'community'                => ['required', 'in:OC,BC,MBC,SC,ST,Others'],
            'caste'                    => ['nullable', 'string', 'max:100'],

            // Family
            'father_guardian_name'     => ['required', 'string', 'max:200'],
            'father_occupation'        => ['nullable', 'string', 'max:100'],
            'mother_name'              => ['required', 'string', 'max:200'],
            'mother_occupation'        => ['nullable', 'string', 'max:100'],

            // Citizenship
            'is_indian_citizen'        => ['required', 'boolean'],
            'family_income_per_annum'  => ['nullable', 'numeric', 'min:0', 'max:99999999'],

            // Contact
            'permanent_address'        => ['required', 'string', 'max:500'],
            'pin_code'                 => ['required', 'digits:6'],
            'phone'                    => ['nullable', 'string', 'max:20'],
            'father_mobile'            => ['nullable', 'digits:10'],
            'mother_mobile'            => ['nullable', 'digits:10'],
            'home_mobile'              => ['nullable', 'digits:10'],
            'candidate_mobile'         => ['required', 'digits:10'],
            'candidate_email'          => ['required', 'email:rfc,dns', 'max:150'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.regex'          => 'Full name must be in CAPITAL LETTERS only.',
            'date_of_birth.before'     => 'Candidate must be at least 15 years old.',
            'date_of_birth.after'      => 'Please enter a valid date of birth.',
            'gender.required'          => 'Please select gender.',
            'community.required'       => 'Please select community.',
            'is_indian_citizen.required' => 'Please indicate citizenship status.',
            'pin_code.digits'          => 'Pin code must be exactly 6 digits.',
            'candidate_mobile.digits'  => 'Candidate mobile must be 10 digits.',
            'candidate_email.email'    => 'Please enter a valid candidate email.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'errors'  => $validator->errors(),
        ], 422));
    }
}