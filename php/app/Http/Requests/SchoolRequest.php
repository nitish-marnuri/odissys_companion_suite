<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class SchoolRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'emails' => ['required'],
            'address' => ['required', 'string'],
            'postcode' => ['required', 'string'],
            'school_number' => ['nullable', 'string'],
            'type' => ['nullable', new Enum(\App\Models\School\Type::class)],
            'sector' => ['nullable', new Enum(\App\Models\School\Sector::class)],
            'medium' => ['nullable', new Enum(\App\Models\School\Medium::class)],
            'status' => ['nullable', new Enum(\App\Models\School\Status::class)],
            'aln' => ['nullable', 'boolean'],
            'subscribed' => ['nullable', 'boolean'],
            'local_authority' => ['nullable', 'string'],
            'website' => ['nullable', 'string'],
            'telephone' => ['nullable', 'string'],
            'religious_charter' => ['nullable', 'string'],
        ];
    }
}
