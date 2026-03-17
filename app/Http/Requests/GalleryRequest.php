<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GalleryRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $isEdit = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'title'             => 'required|string|max:200',
            'category'          => 'nullable|string|max:100',
            'short_description' => 'nullable|string|max:500',
            'image_path'        => ($isEdit ? 'nullable' : 'required') . '|image|mimes:jpeg,jpg,png,gif,webp|max:4096',
            'is_active'         => 'nullable|boolean',
            'sort_order'        => 'nullable|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'      => 'Gallery title is required.',
            'image_path.required' => 'Please upload an image.',
            'image_path.image'    => 'The uploaded file must be an image.',
            'image_path.mimes'    => 'Accepted formats: JPG, PNG, GIF, WEBP.',
            'image_path.max'      => 'Image size must not exceed 4 MB.',
        ];
    }
}
