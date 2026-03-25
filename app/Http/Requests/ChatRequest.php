<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'message'         => 'required|string|max:5000',
            'conversation_id' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'message.required' => 'Message is required.',
        ];
    }
}
