<?php

namespace Modules\Ticket\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TicketStoreRequest extends FormRequest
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
            'attachments' => 'array',
            'attachments.*' => 'file|max:10240|mimes:jpeg,jpg,png,gif,pdf,doc,docx,xls,xlsx,ppt,pptx',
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
            'attachments.*.max' => 'Attachment size must not exceed 10MB',
            'attachments.*.mimes' => 'Attachment must be a valid file type (image, PDF, or document)',
        ];
    }
}
