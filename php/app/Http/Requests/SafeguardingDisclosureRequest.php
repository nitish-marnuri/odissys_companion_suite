<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SafeguardingDisclosureRequest extends FormRequest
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
            'tell_me_more' => ['required', 'string'],
            'when_happened' => ['required', 'string'],
            'where_happened' => ['required', 'string'],
            'involved_person' => ['required', 'string'],
            'witnessed' => ['required', 'string'],
            'feel_safe' => ['required', 'string'],
            'created_by_user_id' => ['required', 'int'],
        ];
    }
}
