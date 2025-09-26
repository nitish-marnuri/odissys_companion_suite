<?php

namespace App\Policies;

use App\Models\ParticipantFeedback;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ParticipantFeedbackPolicy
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
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, ParticipantFeedback $feedback)
    {
        return $this->userCreatedOrIsAssignedToFeedback($user, $feedback);
    }

    /**
     * Determine whether the user can create models.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, ParticipantFeedback $feedback)
    {
        return $this->userCreatedOrIsAssignedToFeedback($user, $feedback);
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, ParticipantFeedback $feedback)
    {
        return false;
    }

    private function userCreatedOrIsAssignedToFeedback(User $user, ParticipantFeedback $feedback)
    {
        if ($feedback->submitted_by_user_id == $user->id) {
            return true;
        }

        return $user->schools()->where('schools.id', $feedback->school_id)->exists();
    }
}
