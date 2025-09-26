<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NoteRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge([
            'created_by_user_id' => $this->user()->id,
        ]);
    }

    public function rules(): array
    {
        return [
            'text' => ['required', 'string'],
            'created_by_user_id' => ['required', 'int'],
            'staff' => ['required', 'boolean'],
        ];
    }
}
