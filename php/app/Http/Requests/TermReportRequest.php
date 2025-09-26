<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TermReportRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'completed' => ['sometimes', 'boolean'],
            'participants' => ['required', 'array'],
            'participants.*.id' => ['required', 'integer'],
            'participants.*.focus' => ['nullable', 'string'],
            'participants.*.summary' => ['nullable', 'string'],
            'participants.*.recommendation' => ['nullable', 'string'],
            'participants.*.engagement_rating' => ['sometimes', 'string'],
            'participants.*.impact_rating' => ['sometimes', 'string'],
        ];
    }
}
