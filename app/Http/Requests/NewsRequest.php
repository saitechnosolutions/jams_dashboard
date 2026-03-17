<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\News;

class NewsRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $isEdit  = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $newsId  = $this->route('news')?->id;

        return [
            // Content
            'title'             => 'required|string|max:255',
            'slug'              => 'nullable|string|max:255|unique:news,slug' . ($newsId ? ",{$newsId}" : ''),
            'short_description' => 'nullable|string|max:500',
            'long_description'  => 'nullable|string',

            // Details
            'date'              => 'nullable|date',
            'location'          => 'nullable|string|max:200',
            'category'          => 'nullable|string|max:100',

            // Images
            'featured_image'    => ($isEdit ? 'nullable' : 'nullable') . '|image|mimes:jpeg,jpg,png,gif,webp|max:4096',
            'images'            => 'nullable|array',
            'images.*'          => 'image|mimes:jpeg,jpg,png,gif,webp|max:4096',

            // SEO
            'meta_title'        => 'nullable|string|max:160',
            'meta_description'  => 'nullable|string|max:320',

            // Status
            'status'            => 'required|in:active,inactive',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'          => 'News title is required.',
            'slug.unique'             => 'This slug is already in use. Please choose another.',
            'meta_title.max'          => 'Meta title should not exceed 160 characters.',
            'meta_description.max'    => 'Meta description should not exceed 320 characters.',
            'featured_image.image'    => 'Cover must be a valid image file.',
            'featured_image.max'      => 'Cover image must not exceed 4 MB.',
            'images.*.image'          => 'Each gallery file must be an image.',
            'images.*.max'            => 'Each gallery image must not exceed 4 MB.',
            'status.required'         => 'Please select a status.',
            'status.in'               => 'Status must be Active or Inactive.',
        ];
    }
}