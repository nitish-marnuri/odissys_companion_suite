<?php

namespace App\Policies;

use App\Models\User;

class InterventionPolicy
{
    public function viewAny(User $user)
    {
        return true;
    }

    public function view()
    {
        return true;
    }

    public function create(User $user)
    {
        if ($user->is_admin) {
            return true;
        }

        return false;
    }

    public function update(User $user)
    {
        if ($user->is_admin) {
            return true;
        }

        return false;
    }

    public function delete(User $user)
    {
        if ($user->is_admin) {
            return true;
        }

        return false;
    }
}
