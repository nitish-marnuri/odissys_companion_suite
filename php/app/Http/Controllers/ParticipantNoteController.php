<?php

namespace App\Http\Controllers;

use App\Http\Requests\NoteRequest;
use App\Models\Note;
use App\Models\Participant;
use App\Support\ScopedAuthoriser;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ParticipantNoteController extends Controller
{
    use ScopedAuthoriser;

    public function create(Participant $participant): View
    {
        $this->scopedAuthorise('create', Note::class, $participant);

        return view('participants.notes.edit', compact('participant'));
    }

    public function store(Participant $participant, NoteRequest $request): RedirectResponse
    {
        $this->scopedAuthorise('create', Note::class, $participant);

        $note = $participant->notes()->create($data = $request->validated());
        unset($data['staff']);
        $note->history()->create($data);

        return redirect()->route('participants.show', $participant)
            ->with('notes.created', true)->withFragment('#notes');
    }

    public function edit(Participant $participant, Note $note): View
    {
        $this->scopedAuthorise('update', $note, $participant);

        return view('participants.notes.edit', compact('participant', 'note'));
    }

    public function update(Participant $participant, Note $note, NoteRequest $request): RedirectResponse
    {
        $this->scopedAuthorise('update', $note, $participant);

        $note->update($request->only('text'));
        $note->history()->create($request->validated());

        return redirect()->route('participants.show', $participant)
            ->with('notes.updated', true)->withFragment('#notes');
    }

    public function history(Participant $participant, Note $note): View
    {
        $this->authorize('view-note-history');

        return view('participants.notes.history', compact('participant', 'note'));
    }
}
