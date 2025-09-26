<?php

namespace App\Policies;

use App\Models\Participant;
use App\Models\Report;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ReportPolicy
{
    use HandlesAuthorization;

    public function before(User $user)
    {
        if ($user->is_admin) {
            return true;
        }
    }

    public function viewAny(User $user)
    {
        return false;
    }

    public function view(User $user, Report $report, Participant $participant)
    {
        return $this->participantAssignedToUser($user, $participant);
    }

    public function create(User $user, Participant $participant)
    {
        return $this->participantAssignedToUser($user, $participant);
    }

    public function update(User $user, Report $report, Participant $participant)
    {
        return $this->participantAssignedToUser($user, $participant);
    }

    public function delete(User $user, Report $report, Participant $participant)
    {
        return false;
    }

    private function participantAssignedToUser(User $user, Participant $participant): bool
    {
        return $user->schools()->where('schools.id', $participant->school_id)->exists();
    }
}
