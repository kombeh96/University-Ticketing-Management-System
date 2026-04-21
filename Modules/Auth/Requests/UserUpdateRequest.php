<?php

namespace Modules\Auth\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->hasPermission('manage-users') || $this->user->id === auth()->id();
    }

    public function rules(): array
    {
        $userId = $this->user->id;
        
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email,' . $userId,
                function ($attribute, $value, $fail) {
                    // Check if email ends with @utg.edu.gm
                    if (!str_ends_with(strtolower($value), '@utg.edu.gm')) {
                        $fail('Only UTG email addresses (@utg.edu.gm) are allowed.');
                    }
                },
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'department_id' => 'nullable|exists:departments,id',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'boolean',
            'roles' => 'array',
            'roles.*' => 'string|exists:roles,name',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Full name is required',
            'email.required' => 'Email address is required',
            'email.email' => 'Please provide a valid email address',
            'email.unique' => 'This email address is already registered',
            'password.min' => 'Password must be at least 8 characters',
            'password.confirmed' => 'Password confirmation does not match',
            'department_id.exists' => 'Selected department does not exist',
            'roles.array' => 'Roles must be an array',
            'roles.*.exists' => 'One or more selected roles do not exist',
            'email.utg_domain' => 'Only UTG email addresses (@utg.edu.gm) are allowed.',
        ];
    }
}
