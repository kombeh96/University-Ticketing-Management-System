<?php

namespace Modules\SLA\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SLARuleUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->hasPermission('manage-sla');
    }

    public function rules(): array
    {
        $ruleId = $this->rule->id;
        
        return [
            'name' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'category_id' => 'nullable|exists:ticket_categories,id',
            'priority' => 'required|in:low,medium,high,urgent',
            'response_time_minutes' => 'required|integer|min:5|max:10080',
            'resolution_time_minutes' => 'required|integer|min:15|max:43200',
            'escalation_level' => 'required|in:level_1,level_2,level_3',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Rule name is required',
            'department_id.required' => 'Department is required',
            'department_id.exists' => 'Selected department does not exist',
            'category_id.exists' => 'Selected category does not exist',
            'priority.required' => 'Priority level is required',
            'priority.in' => 'Invalid priority level selected',
            'response_time_minutes.required' => 'Response time is required',
            'response_time_minutes.min' => 'Response time must be at least 5 minutes',
            'response_time_minutes.max' => 'Response time must not exceed 7 days',
            'resolution_time_minutes.required' => 'Resolution time is required',
            'resolution_time_minutes.min' => 'Resolution time must be at least 15 minutes',
            'resolution_time_minutes.max' => 'Resolution time must not exceed 30 days',
            'escalation_level.required' => 'Escalation level is required',
            'escalation_level.in' => 'Invalid escalation level selected',
        ];
    }
}
