<?php

namespace App\Http\Livewire;

use App\Models\Participant;
use App\Models\School;
use App\Models\School\Status;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ParticipantSelector extends Component
{
    public ?Collection $schools = null;

    public $schoolId;

    public ?Participant $selectedParticipant;

    public Collection $participants;

    public function mount(): void
    {
        $this->schools = Auth::user()->is_admin
            ? School::query()->where('status', Status::Active)->orderBy('name')->get(['id', 'name'])
            : Auth::user()->schools()->orderBy('name')->get(['schools.id', 'name']);

        if ($oldParticipantId = old('participant_id')) {
            $this->selectedParticipant = Participant::query()->find($oldParticipantId);
        }

        if ($this->selectedParticipant) {
            if ($this->schools->where('id', $this->selectedParticipant->school_id)->isNotEmpty()) {
                $this->schoolId = $this->selectedParticipant->school_id;
            } else {
                $this->selectedParticipant = null;
            }
        }

        $this->fetchParticipants();
    }

    public function fetchParticipants(): void
    {
        if ($this->schoolId) {
            $this->participants = Participant::query()
                ->where('school_id', $this->schoolId)
                ->orderBy('name')
                ->get();
        }
    }
}
