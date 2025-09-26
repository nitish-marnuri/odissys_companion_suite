<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class NotePolicy
{
    use HandlesAuthorization;

    public function before(User $user)
    {
        if ($user->is_admin) {
            return true;
        }
    }

    public function viewAny(User $user, Participant $participant)
    {
        return $this->participantAssignedToUser($user, $participant);
    }

    public function view(User $user, Note $note, Participant $participant)
    {
        return $this->participantAssignedToUser($user, $participant);
    }

    public function create(User $user, Participant $participant)
    {
        return $this->participantAssignedToUser($user, $participant);
    }

    public function update(User $user, Note $note, Participant $participant)
    {
        return $this->participantAssignedToUser($user, $participant);
    }

    public function delete(User $user, Note $note, Participant $participant)
    {
        return false;
    }

    private function participantAssignedToUser(User $user, Participant $participant): bool
    {
        return $user->schools()->where('schools.id', $participant->school_id)->exists();
    }
}
