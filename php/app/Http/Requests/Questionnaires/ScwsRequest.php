<?php

namespace App\Http\Requests\Questionnaires;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ScwsRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge([
            'completed' => ! $this->cantComplete(),
            'submitted_by_user_id' => $this->user()->id,
        ]);

        $this->session()->put('questionnaires.scws.cant_complete', $this->cantComplete());
    }

    private function cantComplete(): bool
    {
        return $this->boolean('cant_complete');
    }

    public function rules(): array
    {
        $rules = [
            'participant_id' => ['required', 'exists:participants,id'],
            'completed' => ['required', 'boolean'],
            'comments' => [Rule::requiredIf($this->cantComplete(...)), 'string', 'nullable'],
            'submitted_by_user_id' => ['required', 'int'],
            'intervention_id' => ['required', 'exists:interventions,id'],
        ];

        for ($i = 1; $i <= 15; $i++) {
            $rules["answer_{$i}"] = [
                Rule::excludeIf($this->cantComplete(...)),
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
