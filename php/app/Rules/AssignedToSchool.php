<?php

namespace App\Rules;

use App\Models\User;
use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Auth;

class AssignedToSchool implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $user = Auth::user();
        if (! $user instanceof User) {
            abort(500);
        }

        if ($user->is_admin) {
            return;
        }

        $schoolId = intval($value);

        if ($schoolId <= 0) {
            $fail('Invalid :attribute supplied.');
        }

        if (! $user->isAssignedToSchool($value)) {
            throw new AuthorizationException;
        }
    }
}
