<?php

// app/Http/Requests/LeadCaptureRequest.php

namespace App\Http\Requests;

use App\Models\LeadCapture;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class LeadCaptureRequest extends FormRequest
{
    /**
     * Anyone can submit the lead form (no auth required).
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'          => ['required', 'string', 'min:2', 'max:100'],
            'mobile_number' => ['required', 'string', 'regex:/^[6-9]\d{9}$/'],   // Indian 10-digit mobile
            'email'         => ['required', 'email:rfc,dns', 'max:150'],
            'location'      => ['required', 'string', 'min:2', 'max:500'],
            'course'        => ['required', 'string', 'in:' . implode(',', LeadCapture::COURSES)],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'          => 'Please enter your full name.',
            'name.min'               => 'Name must be at least 2 characters.',
            'mobile_number.required' => 'Mobile number is required.',
            'mobile_number.regex'    => 'Please enter a valid 10-digit Indian mobile number.',
            'email.required'         => 'Email address is required.',
            'email.email'            => 'Please enter a valid email address.',
            'location.required'      => 'Location is required.',
            'course.required'        => 'Please select a course.',
            'course.in'              => 'The selected course is not valid.',
        ];
    }

    /**
     * Override the default failed-validation behavior so the API always
     * returns JSON (even if the request's Accept header isn't set to JSON).
     */
    protected function failedValidation(Validator $validator): never
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422)
        );
    }
}
