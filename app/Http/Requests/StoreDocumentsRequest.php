<?php
// ============================================================
// FILE: app/Http/Requests/StoreContactRequest.php
// ============================================================
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class StoreDocumentsRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'application_id' => ['required', 'integer', 'exists:applications,id'],

            // Required documents
            'doc_10th_marksheet'              => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'doc_12th_marksheet'              => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'doc_transfer_certificate'         => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'doc_passport'                     => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'doc_community_certificate'        => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'doc_birth_certificate'            => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'doc_medical_fitness_certificate'  => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'doc_passport_size_photo'          => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],

            // Optional documents
            'doc_diploma_marksheet'            => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'doc_degree_marksheet'             => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'doc_provisional_degree_certificate' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'doc_stamp_size_photo'             => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'doc_10th_marksheet.required'             => '10th Mark Sheet is required.',
            'doc_12th_marksheet.required'             => '12th Mark Sheet is required.',
            'doc_transfer_certificate.required'        => 'Transfer Certificate is required.',
            'doc_passport.required'                    => 'Passport is required.',
            'doc_community_certificate.required'       => 'Community Certificate is required.',
            'doc_birth_certificate.required'           => 'Birth Certificate is required.',
            'doc_medical_fitness_certificate.required' => 'Medical Fitness Certificate is required.',
            'doc_passport_size_photo.required'         => 'Passport size photo is required.',
            '*.mimes'                                  => 'Only PDF, JPG, and PNG files are accepted.',
            '*.max'                                    => 'File size must not exceed 5MB.',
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
