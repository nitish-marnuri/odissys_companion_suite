<?php

namespace App\Policies;

use App\Models\ResilienceQuestionnaire;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ResilienceQuestionnairePolicy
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
    public function view(User $user, ResilienceQuestionnaire $questionnaire)
    {
        return $this->userCreatedOrIsAssignedToQuestionnaire($user, $questionnaire);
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
    public function update(User $user, ResilienceQuestionnaire $questionnaire)
    {
        return $this->userCreatedOrIsAssignedToQuestionnaire($user, $questionnaire);
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, ResilienceQuestionnaire $questionnaire)
    {
        return false;
    }

    private function userCreatedOrIsAssignedToQuestionnaire(User $user, ResilienceQuestionnaire $questionnaire)
    {
        if ($questionnaire->submitted_by_user_id == $user->id) {
            return true;
        }

        return $user->schools()->where('schools.id', $questionnaire->participant->school->id)->exists();
    }
}
