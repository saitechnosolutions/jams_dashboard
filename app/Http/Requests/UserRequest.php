<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $isEdit = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $userId = $this->route('user')?->id;

        return [
            'name'          => 'required|string|max:100',
            'email'         => 'required|email|max:180|unique:users,email' . ($userId ? ",{$userId}" : ''),
            'mobile_number' => 'nullable|string|max:15',
            'date_of_birth' => 'nullable|date|before:today',
            'password'      => $isEdit
                                ? 'nullable|string|min:8|confirmed'
                                : 'nullable|string|min:8|confirmed',
            'role'          => 'nullable|string|exists:roles,name',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'           => 'Full name is required.',
            'email.required'          => 'Email address is required.',
            'email.unique'            => 'This email is already registered.',
            'mobile_number.max'       => 'Mobile number should not exceed 15 digits.',
            'date_of_birth.before'    => 'Date of birth must be in the past.',
            'password.required'       => 'Password is required.',
            'password.min'            => 'Password must be at least 8 characters.',
            'password.confirmed'      => 'Password confirmation does not match.',
            'role.exists'             => 'Selected role does not exist.',
        ];
    }
}
