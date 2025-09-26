<?php

namespace App\Policies;

use App\Models\Participant;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Http\Request;

class ParticipantPolicy
{
    use HandlesAuthorization;

    public function __construct(private readonly Request $request) {}

    public function before(User $user): ?bool
    {
        if ($user->is_admin) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Participant $participant): bool
    {
        return $user->isAssignedToParticipant($participant);
    }

    public function create(User $user): bool
    {
        if ($user->is_staff) {
            return true;
        }

        $schoolId = $this->request->integer('school_id') ?: $this->request->integer('school');

        if ($schoolId > 0 && $user->isAssignedToSchool($schoolId)) {
            return true;
        }

        return false;
    }

    public function update(User $user, Participant $participant): bool
    {
        if ($user->is_staff) {
            return true;
        }

        return $user->isAssignedToParticipant($participant);
    }

    public function delete(User $user, Participant $participant): bool
    {
        return false;
    }
}
