<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;

trait ScopedAuthoriser
{
    public function scopedAuthorise(string $ability, mixed $model, Model $scope): void
    {
        $this->authorize($ability, [$model, $scope]);
    }

    abstract public function authorize($ability, $arguments = []);
}
