<?php

namespace App\Http\Controllers\Questionnaires;

use App\Http\Controllers\Controller;
use App\Http\Requests\Questionnaires\ScwsRequest;
use App\Models\Intervention;
use App\Models\Participant;
use App\Models\ScwsQuestionnaire;
use App\Support\Data\ScwsStats;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View as ViewFacade;

class ScwsController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(ScwsQuestionnaire::class, 'questionnaire');

        ViewFacade::share([
            'questions' => config('questionnaires.scws.questions'),
            'options' => config('questionnaires.scws.options'),
        ]);
    }

    public function index(Request $request): View
    {
        if ($request->user()->is_admin) {
            $questionnaires = ScwsQuestionnaire::query()
                ->orderBy('created_at', 'desc')
                ->with(['participant.school', 'submittedBy'])
                ->paginate(config('portal.pagination.per_page'));
        } else {
            $questionnaires = $request->user()
                ->ScwsQuestionnaires()->paginate(config('portal.pagination.per_page'));
        }

        return view('questionnaires.scws.index', compact('questionnaires'));
    }

    public function create(Request $request): View
    {
        $participant = Participant::query()->findOrFail($request['participant']);
        $questionnaire = new ScwsQuestionnaire;
        $interventions = $this->interventions($request);
        $subscribed = $participant->school->subscribed;

        return view('questionnaires.scws.edit', compact('questionnaire', 'participant', 'interventions', 'subscribed'));
    }

    public function store(ScwsRequest $request): RedirectResponse
    {
        $questionnaire = ScwsQuestionnaire::query()->create($request->validated());

        return redirect()->route('scws-questionnaires.show', $questionnaire)
            ->with('questionnaires.scws.submitted', true);
    }

    public function edit(Request $request, ScwsQuestionnaire $questionnaire): View
    {
        $interventions = $this->interventions($request);
        $participant = $questionnaire->participant;
        $subscribed = $participant->school->subscribed;

        return view('questionnaires.scws.edit', compact('questionnaire', 'interventions', 'subscribed', 'participant'));
    }

    public function update(ScwsQuestionnaire $questionnaire, ScwsRequest $request): RedirectResponse
    {
        $questionnaire->update($request->validated());

        return redirect()->route('scws-questionnaires.show', $questionnaire)
            ->with('questionnaires.scws.updated', true);
    }

    public function destroy(ScwsQuestionnaire $questionnaire): RedirectResponse
    {
        $questionnaire->delete();

        return redirect()->route('scws-questionnaires.index')
            ->with('questionnaires.scws.deleted', true);
    }

    public function show(ScwsQuestionnaire $questionnaire, ScwsStats $stats): View
    {
        $score = $stats->score($questionnaire);

        return view('questionnaires.scws.show', compact('questionnaire', 'score'));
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
