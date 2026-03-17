<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'             => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'image_path'        => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'event_images'      => 'nullable|array',
            'event_images.*'    => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'long_description'  => 'nullable|string',
            'event_date'        => 'nullable|date',
            'tag'               => 'nullable|string|max:100',
            'timing'            => 'nullable|string|max:100',
            'location'          => 'nullable|string|max:255',
            'url'               => 'nullable|url|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'      => 'Event title is required.',
            'image_path.image'    => 'Cover image must be an image file.',
            'event_images.*.image'=> 'Each gallery file must be an image.',
            'url.url'             => 'Please enter a valid URL.',
        ];
    }
}
