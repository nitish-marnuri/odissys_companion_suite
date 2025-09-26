<?php

namespace App\Http\Requests\Questionnaires;

use Illuminate\Foundation\Http\FormRequest;

class ResilienceRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge([
            'submitted_by_user_id' => $this->user()->id,
        ]);
    }

    public function rules(): array
    {
        $rules = [
            'participant_id' => ['required', 'exists:participants,id'],
            'submitted_by_user_id' => ['required', 'int'],
            'intervention_id' => ['required', 'exists:interventions,id'],
        ];

        for ($i = 1; $i <= 12; $i++) {
            $rules["answer_{$i}"] = [
                'required',
                'int',
                'min:1',
                'max:5',
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'participant_id.required' => 'Please select a participant.',
        ];
    }
}
