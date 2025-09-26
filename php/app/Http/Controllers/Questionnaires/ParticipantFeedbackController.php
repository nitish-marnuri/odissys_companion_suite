<?php

namespace App\Http\Controllers\Questionnaires;

use App\Http\Controllers\Controller;
use App\Http\Requests\Questionnaires\ParticipantFeedbackRequest;
use App\Models\Intervention;
use App\Models\Participant;
use App\Models\Participant\AgeGroup;
use App\Models\Participant\Gender;
use App\Models\ParticipantFeedback;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View as ViewFacade;

class ParticipantFeedbackController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(ParticipantFeedback::class, 'feedback');

        ViewFacade::share([
            'questions' => config('questionnaires.feedback.questions'),
            'outcomes' => config('questionnaires.feedback.outcomes'),
            'options' => config('questionnaires.feedback.options'),
        ]);
    }

    public function index(Request $request): View
    {
        if ($request->user()->is_admin) {
            $questionnaires = ParticipantFeedback::query()
                ->orderBy('created_at', 'desc')
                ->with(['participant.school', 'submittedBy'])
                ->paginate(config('portal.pagination.per_page'));
        } else {
            $questionnaires = $request->user()
                ->feedback()->paginate(config('portal.pagination.per_page'));
        }

        return view('questionnaires.feedback.index', compact('questionnaires'));
    }

    public function create(Request $request): View
    {
        $participant = Participant::query()->findOrFail($request['participant']);
        $interventions = $this->interventions($request);
        $feedback = new ParticipantFeedback;
        $subscribed = $participant->school->subscribed;
        $ageGroups = AgeGroup::labels();
        $genders = Gender::labels();
        $age = $this->calcAgeGroup($participant->age());

        return view('questionnaires.feedback.create',
            compact('feedback', 'participant', 'interventions', 'subscribed', 'age', 'ageGroups', 'genders')
        );
    }

    public function store(ParticipantFeedbackRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $feedback = ParticipantFeedback::create($data);

        return redirect()->route('participant-feedback.show', compact('feedback'))
            ->with('questionnaires.feedback.submitted', true);
    }

    public function destroy(ParticipantFeedback $feedback): RedirectResponse
    {
        $feedback->delete();

        return redirect()->route('participant-feedback.index')
            ->with('questionnaires.feedback.deleted', true);
    }

    public function show(ParticipantFeedback $feedback): View
    {
        return view('questionnaires.feedback.show', compact('feedback'));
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

    private function calcAgeGroup($age): ?string
    {
        if ($age == null) {
            return null;
        }

        if ($age < 8) {
            return 'Under 8';
        }

        if ($age < 11) {
            return '8-10';
        }

        if ($age < 14) {
            return '11-13';
        }

        if ($age < 17) {
            return '14-16';
        }

        return '17 and above';
    }
}
