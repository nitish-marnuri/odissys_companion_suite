<?php

namespace App\Http\Livewire;

use App\Models\Intervention;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class LinkedInterventions extends Component
{
    public int $interventionId = 0;

    public User $user;

    public Collection $interventions;

    public function mount(): void
    {
        $this->interventions = Intervention::query()->orderBy('name')->get(['id', 'name']);
    }

    public function add(): void
    {
        if ($this->interventionId === 0) {
            $this->addError('intervention', 'Please select an intervention.');

            return;
        }

        $this->user->interventions()->attach($this->interventionId);
        $this->interventionId = 0;
        $this->user->load('interventions');
    }

    public function remove($interventionId): void
    {
        $this->user->interventions()->detach($interventionId);
        $this->interventionId = 0;
        $this->user->load('interventions');
    }
}
