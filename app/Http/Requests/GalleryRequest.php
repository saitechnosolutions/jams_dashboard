<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GalleryRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'title'             => 'required|string|max:255',
            'category'          => 'required|string|in:Presea Campus,JAMS Celebration,Dignitaries Visit,Events & Achievements,Trainings',
            'short_description' => 'nullable|string|max:500',
            'sort_order'        => 'nullable|integer|min:0',
            'is_active'         => 'nullable|boolean',

            // Cover image: required on create, optional on update
            'image_path'        => $isUpdate
                                    ? 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:4096'
                                    : 'required|image|mimes:jpeg,jpg,png,gif,webp|max:4096',

            // Multiple photos: only for non-Presea categories, optional
            'extra_photos'            => [
                                    'nullable',
                                    'array',
                                    'max:20',           // max 20 photos at once
                                    function ($attr, $value, $fail) {
                                        if ($this->category === 'Presea Campus' && !empty($value)) {
                                            $fail('Presea Campus allows only a single cover image.');
                                        }
                                    },
                                ],
            'extra_photos.*'          => 'image|mimes:jpeg,jpg,png,gif,webp|max:4096',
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