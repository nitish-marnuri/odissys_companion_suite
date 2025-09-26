<?php

namespace App\Policies;

use App\Models\ScwsQuestionnaire;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ScwsQuestionnairePolicy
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
    public function view(User $user, ScwsQuestionnaire $scwsQuestionnaire)
    {
        return $this->userCreatedOrIsAssignedToQuestionnaire($user, $scwsQuestionnaire);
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
    public function update(User $user, ScwsQuestionnaire $scwsQuestionnaire)
    {
        return $this->userCreatedOrIsAssignedToQuestionnaire($user, $scwsQuestionnaire);
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, ScwsQuestionnaire $scwsQuestionnaire)
    {
        return false;
    }

    private function userCreatedOrIsAssignedToQuestionnaire(User $user, ScwsQuestionnaire $questionnaire)
    {
        if ($questionnaire->submitted_by_user_id == $user->id) {
            return true;
        }

        return $user->schools()->where('schools.id', $questionnaire->participant->school->id)->exists();
    }
}
