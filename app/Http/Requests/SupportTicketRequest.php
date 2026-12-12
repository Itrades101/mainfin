<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SupportTicketRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'subject' => ['required', 'string', 'max:255'],
            'selectPriority' => ['required', 'in:low,medium,high'],
            'message' => ['required', 'string'],
            'alternative_email' => ['required', 'email:rfc,dns', 'max:255'],
        ];
    }

    public function attributes()
    {
        return [
            'subject' => 'ticket title',
            'selectPriority' => 'priority level',
            'message' => 'issue description',
            'alternative_email' => 'alternative email',
        ];
    }
}
