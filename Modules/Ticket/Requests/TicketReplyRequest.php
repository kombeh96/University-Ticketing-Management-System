<?php

namespace Modules\Ticket\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TicketReplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'message' => 'required|string|max:2000',
            'reply_type' => 'required|in:public,internal',
            'attachments' => 'array|max:5',
            'attachments.*' => 'file|max:10240', // 10MB per file, max 5 files
        ];
    }

    public function messages(): array
    {
        return [
            'message.required' => 'Reply message is required',
            'message.max' => 'Reply message must not exceed 2000 characters',
            'reply_type.required' => 'Reply type is required',
            'reply_type.in' => 'Reply type must be either public or internal',
            'attachments.max' => 'You can upload maximum 5 files',
            'attachments.*.max' => 'Each file must not exceed 10MB',
        ];
    }
}
