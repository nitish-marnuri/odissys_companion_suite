<?php

namespace App\Http\Requests;

use App\Models\User\Status;
use App\Models\User\Type;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class UserRequest extends FormRequest
{
    public function rules(): array
    {
        $rules = [
            'email' => ['required', 'email',
                Rule::unique('users', 'email')
                    ->ignore($this->route('user.id'), 'id'),
            ],
            'forename' => ['required', 'string'],
            'surname' => ['required', 'string'],
            'status' => ['nullable', new Enum(Status::class)],
        ];

        if ($this->user()->can('update-user-type')) {
            $rules['type'] = ['required', new Enum(Type::class)];
        }

        return $rules;
    }
}
