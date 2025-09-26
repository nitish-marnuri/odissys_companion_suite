<?php

namespace App\Http\Livewire;

use App\Models\School;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class Gatekeepers extends Component
{
    public int $userId = 0;

    public School $school;

    public Collection $users;

    public function mount(): void
    {
        $this->users = $this->school->users;
    }

    public function add(): void
    {
        if ($this->userId === 0) {
            $this->addError('user', 'Please select a user.');

            return;
        }

        $user = $this->school->users->where('id', $this->userId)->first();
        $user->pivot->update(['is_gatekeeper' => true]); // @phpstan-ignore-line
        $this->userId = 0;
        $this->school->load('gatekeeper');
    }

    public function remove($userId): void
    {
        $user = $this->school->users->where('id', $userId)->first();
        $user->pivot->update(['is_gatekeeper' => false]); // @phpstan-ignore-line
        $this->userId = 0;
        $this->school->load('gatekeeper');
    }
}
