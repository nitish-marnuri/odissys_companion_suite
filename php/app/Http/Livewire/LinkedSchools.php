<?php

namespace App\Http\Livewire;

use App\Models\School;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class LinkedSchools extends Component
{
    public int $schoolId = 0;

    public User $user;

    public Collection $schools;

    public function mount(): void
    {
        $this->schools = School::query()->where('status', School\Status::Active)->orderBy('name')->get(['id', 'name']);
    }

    public function add(): void
    {
        if ($this->schoolId === 0) {
            $this->addError('school', 'Please select a school.');

            return;
        }

        $this->user->schools()->attach($this->schoolId);
        $this->schoolId = 0;
        $this->user->load('schools');
    }

    public function remove($schoolId): void
    {
        $this->user->schools()->detach($schoolId);
        $this->schoolId = 0;
        $this->user->load('schools');
    }
}
