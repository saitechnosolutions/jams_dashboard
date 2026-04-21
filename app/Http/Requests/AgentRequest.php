<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AgentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $agentId = $this->route('agent')?->id;
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'name'          => ['required', 'string', 'max:255'],
            'email' =>  'required|email|unique:users,email,' . $this->user?->id,
            'mobile_number' => ['required', 'string', 'max:20', 'regex:/^[0-9\+\-\(\)\s]+$/'],
            'address'       => ['required', 'string', 'max:1000'],
            'status'        => ['required', 'in:active,inactive'],
            'password'      => $isUpdate
                ? ['nullable', 'string', Password::min(8)->mixedCase()->numbers()]
                : ['required', 'string', Password::min(8)->mixedCase()->numbers(), 'confirmed'],
            'password_confirmation' => $isUpdate ? ['nullable'] : ['required'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'                   => 'Agent name is required.',
            'email.required'                  => 'Email address is required.',
            'email.unique'                    => 'This email is already registered to another agent.',
            'mobile_number.required'          => 'Mobile number is required.',
            'mobile_number.regex'             => 'Mobile number contains invalid characters.',
            'address.required'                => 'Address is required.',
            'status.required'                 => 'Status is required.',
            'password.required'               => 'Password is required.',
            'password.confirmed'              => 'Password confirmation does not match.',
            'password_confirmation.required'  => 'Please confirm the password.',
        ];
    }

    /**
     * Only hash password if provided (for update).
     */
    protected function passedValidation(): void
    {
        if ($this->filled('password')) {
            // Hashing handled by model cast
        } else {
            $this->request->remove('password');
        }
    }
}
