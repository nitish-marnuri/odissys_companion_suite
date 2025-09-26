<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class ReportRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge([
            'created_by_user_id' => $this->user()->id,
        ]);
    }

    public function rules(): array
    {
        $maxYear = intval(date('Y')) + 1;

        return [
            'period_from_month' => ['required', 'int', 'min:1', 'max:12'],
            'period_from_year' => ['required', 'int', 'min:2020', "max:{$maxYear}"],
            'period_to_month' => ['required', 'int', 'min:1', 'max:12'],
            'period_to_year' => ['required', 'int', 'min:2020', "max:{$maxYear}"],
            'comments' => ['required', 'string'],
            'created_by_user_id' => ['required', 'int'],
        ];
    }

    public function reportData(): array
    {
        $valid = $this->validated();

        return array_merge($this->only(['comments', 'created_by_user_id']), [
            'period_from' => Carbon::create($valid['period_from_year'], $valid['period_from_month']),
            'period_to' => Carbon::create($valid['period_to_year'], $valid['period_to_month']),
        ]);
    }
}
