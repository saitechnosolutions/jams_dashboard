<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class StoreEducationRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'application_id'          => ['required', 'integer', 'exists:applications,id'],
            'education_qualification' => ['required', 'string', 'max:150'],
            'school_college_name'     => ['required', 'string', 'max:200'],
            'board_university_name'   => ['required', 'string', 'max:200'],

            // Marks – nullable but must be 0–100 if provided
            'marks.10th.english_percentage'  => ['nullable', 'numeric', 'min:0', 'max:100'],
            'marks.10th.total_percentage'    => ['nullable', 'numeric', 'min:0', 'max:100'],
            'marks.10th.ems_percentage'      => ['nullable', 'numeric', 'min:0', 'max:100'],
            'marks.12th.english_percentage'  => ['nullable', 'numeric', 'min:0', 'max:100'],
            'marks.12th.total_percentage'    => ['nullable', 'numeric', 'min:0', 'max:100'],
            'marks.12th.pcm_percentage'      => ['nullable', 'numeric', 'min:0', 'max:100'],
            'marks.iti_ncvt.english_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'marks.iti_ncvt.total_percentage'   => ['nullable', 'numeric', 'min:0', 'max:100'],
            'marks.degree.english_percentage'   => ['nullable', 'numeric', 'min:0', 'max:100'],
            'marks.degree.total_percentage'     => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'marks.*.*.numeric' => 'Marks must be a number.',
            'marks.*.*.min'     => 'Marks cannot be negative.',
            'marks.*.*.max'     => 'Marks cannot exceed 100.',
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
