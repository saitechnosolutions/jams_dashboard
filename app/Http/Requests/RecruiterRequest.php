<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RecruiterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Logo required on create, optional on update (keeps existing)
        $logoRule = $this->isMethod('POST')
            ? 'required|image|mimes:jpg,jpeg,png,webp,svg|max:2048'
            : 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048';

        return [
            'company_name'        => 'required|string|max:200',
            'company_logo'        => $logoRule,
            'description'         => 'nullable|string|max:1000',
            'testimonial_content' => 'nullable|string|max:2000',
            'is_active'           => 'nullable|boolean',
            'sort_order'          => 'nullable|integer|min:0',
            'category'          => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'company_name.required'  => 'Company name is required.',
            'company_logo.required'  => 'Please upload the company logo.',
            'company_logo.image'     => 'Logo must be an image file.',
            'company_logo.mimes'     => 'Accepted formats: JPG, PNG, WEBP, SVG.',
            'company_logo.max'       => 'Logo size must not exceed 2 MB.',
        ];
    }
}