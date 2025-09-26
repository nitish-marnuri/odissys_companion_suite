<?php

namespace App\Http\Controllers\Questionnaires;

use App\Http\Controllers\Controller;
use App\Http\Requests\Questionnaires\ResilienceRequest;
use App\Models\Intervention;
use App\Models\Participant;
use App\Models\ResilienceQuestionnaire;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View as ViewFacade;

class ResilienceController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(ResilienceQuestionnaire::class, 'questionnaire');

        ViewFacade::share([
            'questions' => config('questionnaires.resilience.questions'),
            'options' => config('questionnaires.resilience.options'),
        ]);
    }

    public function index(Request $request): View
    {

        if ($request->user()->is_admin) {
            $questionnaires = ResilienceQuestionnaire::query()
                ->orderBy('created_at', 'desc')
                ->with(['participant.school', 'submittedBy'])
                ->paginate(config('portal.pagination.per_page'));
        } else {
            $questionnaires = $request->user()
                ->resilienceQuestionnaires()->paginate(config('portal.pagination.per_page'));
        }

        return view('questionnaires.resilience.index', compact('questionnaires'));
    }

    public function create(Request $request): View
    {
        $participant = Participant::query()->findOrFail($request['participant']);
        $interventions = $this->interventions($request);
        $questionnaire = new ResilienceQuestionnaire;
        $subscribed = $participant->school->subscribed;

        return view('questionnaires.resilience.create', compact('questionnaire', 'participant', 'interventions', 'subscribed'));
    }

    public function store(ResilienceRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $total = 0;

        foreach ($request->all() as $key => $value) {
            if (strpos($key, 'answer_') === 0) {
                $total += (int) $value;
            }
        }

        $data['score'] = $total;
        $questionnaire = ResilienceQuestionnaire::query()->create($data);

        return redirect()->route('resilience-questionnaires.show', $questionnaire)
            ->with('questionnaires.resilience.submitted', true);
    }

    public function destroy(ResilienceQuestionnaire $questionnaire): RedirectResponse
    {
        $questionnaire->delete();

        return redirect()->route('resilience-questionnaires.index')
            ->with('questionnaires.resilience.deleted', true);
    }

    public function show(ResilienceQuestionnaire $questionnaire): View
    {
        return view('questionnaires.resilience.show', compact('questionnaire'));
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
