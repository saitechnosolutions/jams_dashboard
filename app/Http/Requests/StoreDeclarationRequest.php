<?php
// ============================================================
// FILE: app/Http/Requests/StoreContactRequest.php
// ============================================================
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class StoreDeclarationRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'application_id'   => ['required', 'integer', 'exists:applications,id'],
            'declaration_date'  => ['required', 'date', 'before_or_equal:today'],
            'declaration_place' => ['required', 'string', 'max:100'],
            'agreed_to_terms'   => ['required', 'accepted'],  // must be true/1/"on"
        ];
    }

    public function messages(): array
    {
        return [
            'declaration_date.required'   => 'Declaration date is required.',
            'declaration_date.before_or_equal' => 'Declaration date cannot be in the future.',
            'declaration_place.required'  => 'Declaration place is required.',
            'agreed_to_terms.required'    => 'You must agree to the declaration to proceed.',
            'agreed_to_terms.accepted'    => 'You must accept the terms and conditions.',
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
