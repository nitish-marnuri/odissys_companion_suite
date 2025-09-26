<?php

namespace App\Traits;

use Illuminate\Support\Collection;

trait LabelledEnum
{
    public function label(): string
    {
        if ($this->value == '') {
            return 'Not set';
        }

        return ucwords(str_replace('_', ' ', $this->value));
    }

    public static function labels(): Collection
    {
        return collect(static::cases())->mapWithKeys(function ($case, $_) {
            return [$case->value => $case->value == '' ? 'Not set' : $case->label()];
        });
    }
}
