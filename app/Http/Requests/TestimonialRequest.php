<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // On update, photo is optional (keep existing if not replaced)
        $photoRule = $this->isMethod('POST')
            ? 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
            : 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048';

        return [
            'name'        => 'required|string|max:150',
            'batch'       => 'required|string|max:100',
            'department'  => 'required|string|max:150',
            'content'     => 'required|string|min:10|max:1000',
            'star_rating' => 'required|integer|min:1|max:5',
            'photo'       => $photoRule,
            'is_active'   => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'        => 'Please enter the person\'s name.',
            'batch.required'       => 'Please enter the batch.',
            'department.required'  => 'Please enter the department.',
            'content.required'     => 'Please enter the testimonial content.',
            'content.min'          => 'Testimonial must be at least 10 characters.',
            'star_rating.required' => 'Please select a star rating.',
            'star_rating.min'      => 'Rating must be at least 1 star.',
            'star_rating.max'      => 'Rating cannot exceed 5 stars.',
            'photo.required'       => 'Please upload a photo.',
            'photo.image'          => 'File must be an image.',
            'photo.mimes'          => 'Accepted formats: JPG, JPEG, PNG, WEBP.',
            'photo.max'            => 'Photo size must not exceed 2 MB.',
        ];
    }
}
