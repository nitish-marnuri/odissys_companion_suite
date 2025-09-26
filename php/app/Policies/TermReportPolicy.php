<?php

namespace App\Policies;

use App\Models\TermReport;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TermReportPolicy
{
    use HandlesAuthorization;

    public function before(User $user)
    {
        if ($user->is_admin) {
            return true;
        }
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, TermReport $termReport): bool
    {
        return $user->isAssignedToSchool($termReport->school_id);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        if ($user->is_staff) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, TermReport $termReport): bool
    {
        if ($user->is_staff) {
            return false;
        }

        return $user->isAssignedToSchool($termReport->school_id);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, TermReport $termReport): bool
    {
        return false;
    }
}
