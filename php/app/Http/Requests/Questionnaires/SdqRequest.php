<?php

namespace App\Http\Requests\Questionnaires;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SdqRequest extends FormRequest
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
            'comments' => ['string', 'nullable'],
            'submitted_by_user_id' => ['required', 'int'],
            'intervention_id' => ['required', 'exists:interventions,id'],
        ];

        for ($i = 1; $i <= 25; $i++) {
            $rules["answer_{$i}"] = [
                'required',
                'int',
                'min:1',
                'max:3',
            ];
        }

        $rules['answer_26'] = [
            'required',
            'int',
            'min:1',
            'max:4',
        ];

        for ($i = 27; $i <= 32; $i++) {
            $rules["answer_{$i}"] = [
                Rule::excludeIf($this->answeredNoToQ26(...)),
                'int',
                'min:0',
                'max:4',
            ];
        }

        return $rules;
    }

    private function answeredNoToQ26(): bool
    {
        return intval($this->get('answer_26')) === 1;
    }

    public function messages(): array
    {
        return [
            'participant_id.required' => 'Please select a participant.',
        ];
    }
}
