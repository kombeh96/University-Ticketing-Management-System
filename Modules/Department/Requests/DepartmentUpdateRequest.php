<?php

namespace Modules\Department\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DepartmentUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->hasPermission('manage-departments');
    }

    public function rules(): array
    {
        $departmentId = $this->department->id;
        
        return [
            'name' => 'required|string|max:255|unique:departments,name,' . $departmentId,
            'code' => 'required|string|max:10|unique:departments,code,' . $departmentId,
            'description' => 'nullable|string|max:1000',
            'manager_id' => 'nullable|exists:users,id',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'location' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Department name is required',
            'name.unique' => 'Department name already exists',
            'code.required' => 'Department code is required',
            'code.unique' => 'Department code already exists',
            'manager_id.exists' => 'Selected manager does not exist',
            'email.email' => 'Please provide a valid email address',
        ];
    }
}
