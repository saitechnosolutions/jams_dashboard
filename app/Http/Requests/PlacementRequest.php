<?php

namespace App\Http\Requests;

use App\Models\Placement;
use Illuminate\Foundation\Http\FormRequest;

class PlacementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $photoRule = $this->isMethod('POST')
            ? 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
            : 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048';

        return [
            'category'    => 'required|in:' . implode(',', array_keys(Placement::categories())),
            'name'        => 'required|string|max:150',
            'batch_year'  => 'required|string|max:10',
            'course_name' => 'required|string|max:200',
            'rank' => 'required|integer',
            'photo'       => $photoRule,
            'is_active'   => 'nullable|boolean',
            'sort_order'  => 'nullable|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'category.required'    => 'Please select a category.',
            'category.in'          => 'Invalid category selected.',
            'name.required'        => 'Please enter the name.',
            'batch_year.required'  => 'Please enter the batch year.',
            'course_name.required' => 'Please enter the course name.',
            'photo.required'       => 'Please upload a photo.',
            'photo.image'          => 'File must be an image.',
            'photo.mimes'          => 'Accepted formats: JPG, JPEG, PNG, WEBP.',
            'photo.max'            => 'Photo size must not exceed 2 MB.',
        ];
    }
}
