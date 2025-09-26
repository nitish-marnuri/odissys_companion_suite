<?php

namespace App\Policies;

use App\Models\Pivots\SchoolUser;
use App\Models\User;

class SchoolUserPolicy
{
    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, SchoolUser $schoolUser): bool
    {
        return $user->is_admin;
    }
}
