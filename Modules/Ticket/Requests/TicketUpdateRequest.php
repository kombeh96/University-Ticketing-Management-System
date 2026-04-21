<?php

namespace Modules\Ticket\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TicketUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'category_id' => 'required|exists:ticket_categories,id',
            'priority' => 'required|in:low,medium,high,urgent',
            'assigned_to' => 'nullable|exists:users,id',
            'status' => 'required|in:open,assigned,in_progress,pending,resolved,closed',
            'resolution_notes' => 'required_if:status,resolved|string|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Ticket title is required',
            'description.required' => 'Ticket description is required',
            'category_id.required' => 'Please select a category',
            'category_id.exists' => 'Selected category does not exist',
            'priority.required' => 'Please select a priority level',
            'priority.in' => 'Invalid priority level selected',
            'status.required' => 'Please select a status',
            'status.in' => 'Invalid status selected',
            'assigned_to.exists' => 'Selected assignee does not exist',
            'resolution_notes.required_if' => 'Resolution notes are required when marking ticket as resolved',
        ];
    }
}
