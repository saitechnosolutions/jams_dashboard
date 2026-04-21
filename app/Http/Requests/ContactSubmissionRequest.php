<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ContactSubmissionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'first_name'    => ['required', 'string', 'max:100'],
            'last_name'     => ['required', 'string', 'max:100'],
            'email'         => ['required', 'email:rfc,dns', 'max:255'],
            'mobile_number' => ['required', 'string', 'regex:/^[0-9+\-\s()]{7,15}$/'],
            'course_id'     => ['nullable', 'integer', 'exists:courses,id'],
            'message'       => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'first_name'    => 'First Name',
            'last_name'     => 'Last Name',
            'email'         => 'E-mail Address',
            'mobile_number' => 'Mobile Number',
            'course_id'     => 'Course',
            'message'       => 'Message',
        ];
    }

    public function messages(): array
    {
        return [
            'email.email'         => 'Please provide a valid e-mail address.',
            'mobile_number.regex' => 'Mobile number must be 7-15 digits and may include +, -, spaces, or parentheses.',
            'message.min'         => 'Your message must be at least 10 characters.',
            'course_id.exists'    => 'The selected course does not exist.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Validation failed. Please check the errors below.',
                'errors'  => $validator->errors(),
            ], 422)
        );
    }
}