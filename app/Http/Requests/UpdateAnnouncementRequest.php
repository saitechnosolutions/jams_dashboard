<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'announcement_text' => ['required', 'string'],
            'date'              => ['required', 'date'],
            'time'              => ['required', 'date_format:H:i'],
            'status'            => ['required', 'in:Active,Inactive'],
        ];
    }
}
