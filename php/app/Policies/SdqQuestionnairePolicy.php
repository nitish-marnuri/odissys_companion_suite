<?php

namespace App\Policies;

use App\Models\SdqQuestionnaire;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SdqQuestionnairePolicy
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
    public function view(User $user, SdqQuestionnaire $sdqQuestionnaire)
    {
        return $this->userCreatedOrIsAssignedToQuestionnaire($user, $sdqQuestionnaire);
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
    public function update(User $user, SdqQuestionnaire $sdqQuestionnaire)
    {
        return $this->userCreatedOrIsAssignedToQuestionnaire($user, $sdqQuestionnaire);
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, SdqQuestionnaire $sdqQuestionnaire)
    {
        return false;
    }

    private function userCreatedOrIsAssignedToQuestionnaire(User $user, SdqQuestionnaire $sdqQuestionnaire)
    {
        if ($sdqQuestionnaire->submitted_by_user_id == $user->id) {
            return true;
        }

        return $user->schools()->where('schools.id', $sdqQuestionnaire->participant->school->id)->exists();
    }
}
