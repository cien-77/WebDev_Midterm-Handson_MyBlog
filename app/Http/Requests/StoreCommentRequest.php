<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        // TODO Release 2: replace with authenticated user authorization
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->whereNull('deleted_at'),
            ],
            'body' => [
                'required',
                'string',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Please select a user to comment as.',
            'user_id.exists' => 'The selected user is invalid or currently in Trash.',
            'body.required' => 'Please enter a comment before posting.',
            'body.max' => 'Comments may not exceed 1,000 characters.',
        ];
    }

    protected function getRedirectUrl(): string
    {
        return route('blogs.show', $this->route('blog')) . '#comments';
    }
}