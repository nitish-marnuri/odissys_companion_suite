<?php

namespace App\Http\Controllers\Questionnaires;

use App\Http\Controllers\Controller;
use App\Http\Requests\Questionnaires\SdqRequest;
use App\Models\Intervention;
use App\Models\Participant;
use App\Models\SdqQuestionnaire;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View as ViewFacade;

class SdqController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(SdqQuestionnaire::class, 'questionnaire');

        ViewFacade::share([
            'sections' => config('questionnaires.sdq.sections'),
        ]);
    }

    public function index(Request $request): View
    {
        if ($request->user()->is_admin) {
            $questionnaires = SdqQuestionnaire::query()
                ->orderBy('created_at', 'desc')
                ->with(['participant.school', 'submittedBy'])
                ->paginate(config('portal.pagination.per_page'));
        } else {
            $questionnaires = $request->user()
                ->SdqQuestionnaires()->paginate(config('portal.pagination.per_page'));
        }

        return view('questionnaires.sdq.index', compact('questionnaires'));
    }

    public function create(Request $request): View
    {
        $participant = Participant::query()->findOrFail($request['participant']);
        $questionnaire = new SdqQuestionnaire;
        $interventions = $this->interventions($request);
        $subscribed = $participant->school->subscribed;

        return view('questionnaires.sdq.edit', compact('questionnaire', 'participant', 'interventions', 'subscribed'));
    }

    public function store(SdqRequest $request): RedirectResponse
    {
        $questionnaire = SdqQuestionnaire::query()->create($request->validated());

        return redirect()->route('sdq-questionnaires.show', $questionnaire)
            ->with('questionnaires.sdq.submitted', true);
    }

    public function edit(SdqQuestionnaire $questionnaire): View
    {
        $interventions = $this->interventions(request());
        $participant = $questionnaire->participant;
        $subscribed = $participant->school->subscribed;

        return view('questionnaires.sdq.edit', compact('questionnaire', 'interventions', 'subscribed', 'participant'));
    }

    public function update(SdqQuestionnaire $questionnaire, SdqRequest $request): RedirectResponse
    {
        $questionnaire->update($request->validated());

        return redirect()->route('sdq-questionnaires.show', $questionnaire)
            ->with('questionnaires.sdq.updated', true);
    }

    public function destroy(SdqQuestionnaire $questionnaire): RedirectResponse
    {
        $questionnaire->delete();

        return redirect()->route('sdq-questionnaires.index')
            ->with('questionnaires.sdq.deleted', true);
    }

    public function show(SdqQuestionnaire $questionnaire): View
    {
        return view('questionnaires.sdq.show', compact('questionnaire'));
    }

    private function interventions(Request $request): \Illuminate\Database\Eloquent\Collection
    {
        $intervention = new Intervention;

        if ($request->user()->is_staff) {
            return $intervention->all();
        }

        if ($request->user()->interventions->isEmpty()) {
            return $intervention->where('id', 1)->get();
        }

        return $request->user()->interventions;
    }
}
