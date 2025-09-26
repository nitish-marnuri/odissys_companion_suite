<?php

namespace App\Http\Livewire;

use App\Models\School;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class LinkedUsers extends Component
{
    public int $userId = 0;

    public School $school;

    public Collection $users;

    public function mount(): void
    {
        $this->users = User::query()->orderBy('forename')->orderBy('surname')->where('status', 'Active')->get(['id', 'forename', 'surname']);
    }

    public function add(): void
    {
        if ($this->userId === 0) {
            $this->addError('user', 'Please select a user.');

            return;
        }

        $this->school->users()->attach($this->userId);
        $this->userId = 0;
        $this->school->load('users');
    }

    public function remove($userId): void
    {
        $this->school->users()->detach($userId);
        $this->userId = 0;
        $this->school->load('users');
    }
}
