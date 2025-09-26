<?php

namespace App\Http\Controllers;

use App\Http\Requests\TermReportRequest;
use App\Mail\TermReportMail;
use App\Models\Note;
use App\Models\School;
use App\Models\ScwsQuestionnaire;
use App\Models\TermReport;
use App\Models\TermReportParticipant;
use App\Support\ScopedAuthoriser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TermReportController extends Controller
{
    use ScopedAuthoriser;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request, School $school)
    {
        $request->validate([
            'period_from' => ['required', 'date'],
            'period_to' => ['required', 'date', 'after:period_from'],
        ]);

        $this->scopedAuthorise('create', TermReport::class, $school);

        $activeParticipants = $school->activeParticipantIds();
        // @phpstan-ignore-next-line
        $noteParticipants = Note::whereBetween('created_at', [$request->period_from, $request->period_to])
            ->select('participant_id')
            ->whereIn('participant_id', $activeParticipants)
            ->distinct('participant_id')
            ->get()
            ->pluck('participant_id');

        // @phpstan-ignore-next-line
        $scwbsParticipants = ScwsQuestionnaire::whereBetween('created_at', [$request->period_from, $request->period_to])
            ->select('participant_id')
            ->whereIn('participant_id', $activeParticipants)
            ->distinct('participant_id')
            ->get()
            ->pluck('participant_id');

        $participantIds = $noteParticipants->merge($scwbsParticipants)->unique();
        $participants = $school->activeParticipants->whereIn('id', $participantIds);

        if ($participants->isEmpty()) {
            return redirect()->route('schools.show', $school)
                ->with('schools.reports.no_participants', true)->withFragment('reports');
        }

        $report = TermReport::create([
            'school_id' => $school->id,
            'period_from' => $request->period_from,
            'period_to' => $request->period_to,
            'participant_count' => $participants->count(),
            'submitted_by_user_id' => $request->user()->id,
            'completed' => false,
        ]);

        foreach ($participants as $participant) {
            TermReportParticipant::create([
                'term_report_id' => $report->id,
                'participant_id' => $participant->id,
                'session_count' => $participant->sessions($request->period_from, $request->period_to)->count(),
                'focus' => collect($participant->outcomes())->map(fn ($x) => ucfirst(str_replace('Improvement in ', '', $x)))->join(', '),
            ]);
        }

        return redirect()->route('schools.reports.edit', [$school, $report]);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $schoolId, TermReport $report, Request $request)
    {
        $this->scopedAuthorise('view', $request->user(), $report);

        return view('schools.reports.show', compact('report'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(School $school, TermReport $report)
    {
        return view('schools.reports.edit', compact('report', 'school'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TermReportRequest $request, School $school, TermReport $report)
    {
        $this->scopedAuthorise('update', $request->user(), $report);

        foreach ($request->validated()['participants'] as $participant) {
            TermReportParticipant::where('id', $participant['id'])->update([
                'focus' => $participant['focus'] ?? null,
                'summary' => $participant['summary'] ?? null,
                'recommendation' => $participant['recommendation'] ?? null,
                'engagement_rating' => $participant['engagement_rating'] ?? null,
                'impact_rating' => $participant['impact_rating'] ?? null,
            ]);
        }

        if ($request->validated()['completed'] ?? false) {

            $request->validate([
                'participants.*.summary' => ['required', 'string'],
                'participants.*.recommendation' => ['required', 'string'],
                'participants.*.engagement_rating' => ['required', 'string'],
                'participants.*.impact_rating' => ['required', 'string'],
            ]);

            $report->update(['completed' => true]);

            $staff = $school->staff()->get();

            // Send email to all staff linked to the school
            $staff->each(function ($user) use ($report) {
                /** @var \App\Models\User $user */
                Mail::to($user->email)->send(new TermReportMail($report));
            });

            return redirect()->route('schools.reports.show', [$report->school_id, $report])
                ->with('schools.reports.sent', true);
        }

        return redirect()->route('schools.reports.edit', [$report->school_id, $report])
            ->with('schools.reports.updated', true);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(School $school, TermReport $report)
    {
        $report->participants()->delete();
        $report->delete();

        return redirect()->route('schools.show', $school)
            ->with('schools.reports.deleted', true)->withFragment('reports');
    }
}
