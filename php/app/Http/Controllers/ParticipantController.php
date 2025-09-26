<?php

namespace App\Http\Controllers;

use App\Http\Requests\ParticipantRequest;
use App\Models\Participant;
use App\Models\School;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Participant::class);
    }

    public function index(Request $request): View
    {
        if ($request->user()->is_admin) {
            $participants = Participant::sortable()
                ->orderBy('status')
                ->orderBy('name')
                ->with('school')
                ->paginate(config('portal.pagination.per_page'));
        } else {
            $participants = Participant::query()
                ->sortable()
                ->whereIn('school_id', $request->user()->schools->pluck('id')->all())
                ->orderBy('status')
                ->orderBy('name')
                ->with('school')
                ->paginate(config('portal.pagination.per_page'));
        }

        return view('participants.index', compact('participants'));
    }

    public function create(Request $request, School $school): View
    {
        $selectedSchool = $school->where('id', $request->integer('school'))->first();
        $selectedSchoolName = $selectedSchool?->name;
        $selectedSchoolId = $selectedSchool?->id;
        /** @var Collection<School>|null $schools */
        $schools = $selectedSchoolId > 0 ? null : ($request->user()->is_admin ? $this->schools() : $request->user()->schools);

        if ($schools?->count() === 1) {
            /** @var School $assignedSchool */
            $assignedSchool = $schools->first();
            $selectedSchoolId = $assignedSchool->id;
            $selectedSchoolName = $assignedSchool->name;
        }

        return view('participants.edit', compact('schools', 'selectedSchoolId', 'selectedSchoolName'));
    }

    public function store(ParticipantRequest $request): RedirectResponse
    {
        $participant = Participant::query()->create($request->validated());

        return redirect()->route('participants.show', $participant)
            ->with('participants.created', true);
    }

    public function show(Request $request, Participant $participant): View
    {
        $questionnaires = $participant->allQuestionnaires();
        $disclosures = $participant->safeguardingDisclosures()->latest()->paginate(config('portal.pagination.per_page'))->fragment('disclosures');
        $reports = $participant->reports()->latest()->paginate(config('portal.pagination.per_page'))->fragment('reports');

        if ($request->user()->is_staff) {
            $notes = $participant->notes()->staff()->latest()->paginate(config('portal.pagination.per_page'))->fragment('notes');
        } else {
            $notes = $participant->notes()->latest()->paginate(config('portal.pagination.per_page'))->fragment('notes');
        }

        $latestScws = $participant->latestScwsQuestionnaires();
        $latestSdq = $participant->latestSdqQuestionnaires();

        return view('participants.show', compact('participant', 'questionnaires', 'disclosures', 'reports', 'notes', 'latestScws', 'latestSdq'));
    }

    public function edit(Participant $participant): View
    {
        $schools = $this->schools();
        $selectedSchoolId = $participant->school->id;

        return view('participants.edit', compact('participant', 'schools', 'selectedSchoolId'));
    }

    public function update(ParticipantRequest $request, Participant $participant): RedirectResponse
    {
        $participant->update($request->validated());

        return redirect()->route('participants.show', $participant)
            ->with('participants.updated', true);
    }

    public function destroy(Participant $school)
    {
        //
    }

    private function schools(): Collection
    {
        return School::active()->orderBy('name')->get(['id', 'name']);
    }
}
