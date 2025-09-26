<?php

namespace App\Http\Requests;

use App\Models\Participant\AceOption;
use App\Models\Participant\Status;
use App\Rules\AssignedToSchool;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class ParticipantRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $defaults = [];

        foreach ($this->boolInputs() as $name) {
            $defaults[$name] = '0';
        }

        $this->mergeIfMissing($defaults);
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string'],
            'school_id' => ['required', 'exists:schools,id', new AssignedToSchool],
            'dob' => ['nullable', 'date'],
            'ace_notes' => ['nullable', 'string'],
            'behaviour_notes' => ['nullable', 'string'],
            'vuln_notes' => ['nullable', 'string'],
            'outcome_notes' => ['nullable', 'string'],
            'sensitive_areas' => ['nullable', 'string'],
            'photo_consent' => ['nullable', 'boolean'],
        ];

        foreach (config('portal.participants.ace') as $name => $_) {
            $rules[$name] = ['nullable', new Enum(AceOption::class)];
        }

        foreach ($this->boolInputs() as $name) {
            $rules[$name] = ['nullable', 'boolean'];
        }

        if ($this->user()->can('update-participant-status')) {
            $rules['status'] = ['required', new Enum(Status::class)];
        }

        return $rules;
    }

    private function boolInputs(): array
    {
        return array_keys(array_merge(
            config('portal.participants.behaviours'),
            config('portal.participants.vulnerabilities'),
            config('portal.participants.outcomes'),
        ));
    }
}
