<?php
// ============================================================
// FILE: app/Http/Requests/StoreContactRequest.php
// ============================================================
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            // Candidate name
            'full_name'         => ['required', 'string', 'max:200', 'regex:/^[A-Z\s]+$/'],

            // Address
            'address'           => ['required', 'string', 'max:500'],
            'pincode'           => ['required', 'digits:6'],
            'phone'             => ['nullable', 'string', 'max:20'],
            'mobile'            => ['required', 'digits:10'],
            'email'             => ['required', 'email:rfc,dns', 'max:150'],

            // Course selection – at least one must be true
            'course_bsc_nautical' => ['required_without_all:course_gp_rating,course_other', 'boolean'],
            'course_gp_rating'    => ['required_without_all:course_bsc_nautical,course_other', 'boolean'],
            'course_other'        => ['required_without_all:course_bsc_nautical,course_gp_rating', 'boolean'],
            'course_other_name'   => ['required_if:course_other,true', 'nullable', 'string', 'max:200'],

            // Referral
            'referral_source'   => ['nullable', 'in:friend,newspaper,internet,notice_board,other'],

            // Passport photo
            'passport_photo'    => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.regex'              => 'Full name must be in CAPITAL LETTERS only.',
            'full_name.required'           => 'Candidate full name is required.',
            'pincode.digits'               => 'Pincode must be exactly 6 digits.',
            'mobile.digits'                => 'Mobile number must be exactly 10 digits.',
            'email.email'                  => 'Please enter a valid email address.',
            'course_bsc_nautical.required_without_all' => 'Please select at least one course.',
            'course_other_name.required_if' => 'Please specify the other course name.',
            'passport_photo.required'      => 'Passport size photo is required.',
            'passport_photo.image'         => 'Photo must be an image file.',
            'passport_photo.max'           => 'Photo must not exceed 2MB.',
        ];
    }

    // Return JSON error for AJAX requests
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'errors'  => $validator->errors(),
        ], 422));
    }
}