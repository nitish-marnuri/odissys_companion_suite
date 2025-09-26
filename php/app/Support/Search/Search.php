<?php

namespace App\Support\Search;

use App\Models\Participant;
use App\Models\School;
use App\Models\User;
use App\Models\User\Type;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Support\Facades\Auth;

class Search
{
    private User $user;

    public function __construct()
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            throw new \Exception('Invalid user');
        }

        $this->user = $user;
    }

    /**
     * @return array<Result>
     */
    public function search(string $query): array
    {
        $schools = $this->schoolQuery()
            ->where('name', 'like', '%'.$query.'%')
            ->limit(10)
            ->get()
            ->map(function ($school) {
                return new Result(
                    $school->name,
                    'School',
                    'heroicon-o-academic-cap',
                    route('schools.show', $school),
                );
            })
            ->toArray();

        $participants = $this->participantQuery()
            ->where('name', 'like', '%'.$query.'%')
            ->limit(10)
            ->get()
            ->map(function ($participant) {
                return new Result(
                    $participant->name,
                    'Participant',
                    'heroicon-o-user-circle',
                    route('participants.show', $participant),
                );
            })
            ->toArray();

        if ($this->user->type !== Type::Admin) {
            return array_merge($schools, $participants);
        }

        $users = User::query()
            ->whereRaw("CONCAT(forename, ' ', surname) like ?", ['%'.$query.'%'])
            ->limit(10)
            ->get()
            ->map(function ($user) {
                return new Result(
                    $user->name,
                    'User',
                    'heroicon-o-user-group',
                    route('users.show', $user),
                );
            })
            ->toArray();

        return array_merge($users, $schools, $participants);
    }

    public function schoolQuery(): Builder
    {
        return match ($this->user->type) {
            Type::Admin => School::query(),
            default => $this->user->schools(),
        };
    }

    public function participantQuery(): Builder
    {
        return match ($this->user->type) {
            Type::Admin => Participant::query(),
            default => Participant::query()
                ->whereIn('school_id', $this->user->schools->pluck('id')),
        };
    }
}
