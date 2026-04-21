<?php

namespace App\Http\Requests;

use App\Models\OrganizationStaff;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrganizationStaffRequest extends FormRequest
{
    public function authorize(): bool
    {
        // If using Spatie: return auth()->user()->can('create organization_staff');
        return true;
    }

    public function rules(): array
    {
        return [
            'category'    => ['required', 'in:' . implode(',', array_keys(OrganizationStaff::CATEGORIES))],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'experience'  => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'role_name'   => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'max:255'],
        ];
    }
}