<?php

namespace App\Policies;

use App\Models\Participant;
use App\Models\SafeguardingDisclosure;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SafeguardingDisclosurePolicy
{
    use HandlesAuthorization;

    public function before(User $user)
    {
        if ($user->is_admin) {
            return true;
        }
    }

    public function view(User $user, SafeguardingDisclosure $_, Participant $participant): bool
    {
        return $this->participantAssignedToUser($user, $participant);
    }

    public function viewAny(User $user, Participant $participant): bool
    {
        return $this->participantAssignedToUser($user, $participant);
    }

    public function create(User $user, Participant $participant)
    {
        return $this->participantAssignedToUser($user, $participant);
    }

    public function update(User $user, SafeguardingDisclosure $_, Participant $participant)
    {
        return $this->participantAssignedToUser($user, $participant);
    }

    private function participantAssignedToUser(User $user, Participant $participant): bool
    {
        return $user->schools()->where('schools.id', $participant->school_id)->exists();
    }
}
