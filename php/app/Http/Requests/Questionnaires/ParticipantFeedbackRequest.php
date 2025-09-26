<?php

namespace App\Http\Requests\Questionnaires;

use App\Models\Participant\AgeGroup;
use App\Models\Participant\Gender;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class ParticipantFeedbackRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge([
            'submitted_by_user_id' => $this->user()->id,
        ]);
    }

    public function rules(): array
    {
        return [
            'school_id' => ['required', 'exists:schools,id'],
            'intervention_id' => ['required', 'exists:interventions,id'],
            'participant_id' => ['required', 'exists:participants,id'],
            'submitted_by_user_id' => ['required', 'int'],
            'age_group' => ['required', new Enum(AgeGroup::class)],
            'gender' => ['required', new Enum(Gender::class)],
            'answer_1' => ['required', 'integer', 'min:1', 'max:5'],
            'answer_2' => ['required', 'integer', 'min:1', 'max:5'],
            'answer_3' => ['nullable', 'integer', 'min:1', 'max:5'],
            'answer_4' => ['nullable', 'integer', 'min:1', 'max:5'],
            'answer_5' => ['nullable', 'integer', 'min:1', 'max:5'],
            'answer_6' => ['nullable', 'integer', 'min:1', 'max:5'],
            'answer_7' => ['nullable', 'integer', 'min:1', 'max:5'],
            'answer_8' => ['nullable', 'integer', 'min:1', 'max:5'],
            'like_most' => ['required', 'string'],
            'like_least' => ['required', 'string'],
            'recommendation_rating' => ['required', 'integer', 'min:1', 'max:10'],
            'intervention_rating' => ['required', 'integer', 'min:1', 'max:5'],
        ];
    }

    public function messages(): array
    {
        return [
            'participant_id.required' => 'Please select a participant.',
        ];
    }
}
