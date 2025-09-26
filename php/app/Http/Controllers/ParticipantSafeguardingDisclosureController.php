<?php

namespace App\Http\Controllers;

use App\Http\Requests\SafeguardingDisclosureRequest;
use App\Mail\SafeguardingDisclosureMail;
use App\Models\Participant;
use App\Models\SafeguardingDisclosure;
use App\Support\ScopedAuthoriser;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class ParticipantSafeguardingDisclosureController extends Controller
{
    use ScopedAuthoriser;

    public function show(Participant $participant, SafeguardingDisclosure $safeguardingDisclosure): View
    {
        $this->scopedAuthorise('view', $safeguardingDisclosure, $participant);

        return view('participants.safeguarding-disclosures.show', compact('participant', 'safeguardingDisclosure'));
    }

    public function index(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->is_admin) {
            $disclosures = SafeguardingDisclosure::query()
                ->orderBy('created_at', 'desc')
                ->paginate(config('portal.pagination.per_page'));
        } else {
            $disclosures = $user->schools->flatMap(function ($school) {
                // @phpstan-ignore-next-line
                return $school->participants->flatMap(function ($participant) {
                    return $participant->safeguardingDisclosures;
                });
            })->unique('id')->sortByDesc('created_at');
        }

        return view('disclosures.index', compact('disclosures'));
    }

    public function create(Participant $participant): View
    {
        $this->scopedAuthorise('create', SafeguardingDisclosure::class, $participant);

        $subscribed = $participant->school->subscribed;

        return view('participants.safeguarding-disclosures.edit', compact('participant', 'subscribed'));
    }

    public function store(Participant $participant, SafeguardingDisclosureRequest $request): RedirectResponse
    {
        $this->scopedAuthorise('create', SafeguardingDisclosure::class, $participant);

        $safeguardingDisclosure = $participant->safeguardingDisclosures()->create($request->validated());
        $dsls = $participant->school->dsls;

        // Send email to all users in the school's DSLs
        $dsls->each(function ($user) use ($safeguardingDisclosure) {
            /** @var \App\Models\User $user */
            Mail::to($user->email)->send(new SafeguardingDisclosureMail($safeguardingDisclosure));
        });

        return redirect()->route('participants.safeguarding-disclosures.show', [$participant, $safeguardingDisclosure])
            ->with('safeguarding-disclosures.created', true)
            ->with('dsls.notified', $dsls->isNotEmpty())
            ->withFragment('#disclosures');
    }

    public function edit(Participant $participant, SafeguardingDisclosure $safeguardingDisclosure): View
    {
        $this->scopedAuthorise('update', $safeguardingDisclosure, $participant);
        $subscribed = $participant->school->subscribed;

        return view('participants.safeguarding-disclosures.edit', compact('participant', 'safeguardingDisclosure', 'subscribed'));
    }

    public function update(Participant $participant, SafeguardingDisclosure $safeguardingDisclosure, SafeguardingDisclosureRequest $request): RedirectResponse
    {
        $this->scopedAuthorise('update', $safeguardingDisclosure, $participant);

        $safeguardingDisclosure->update($request->only([
            'tell_me_more',
            'when_happened',
            'where_happened',
            'involved_person',
            'witnessed',
            'feel_safe',
        ]));

        return redirect()->route('participants.safeguarding-disclosures.show', compact('participant', 'safeguardingDisclosure'))
            ->with('safeguarding-disclosures.updated', true);
    }
}
