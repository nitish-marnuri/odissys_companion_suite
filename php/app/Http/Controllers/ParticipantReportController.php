<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReportRequest;
use App\Models\Participant;
use App\Models\Report;
use App\Support\ScopedAuthoriser;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class ParticipantReportController extends Controller
{
    use ScopedAuthoriser;

    public function show(Participant $participant, Report $report): View
    {
        $this->scopedAuthorise('view', $report, $participant);

        return view('participants.reports.show', compact('participant', 'report'));
    }

    public function index(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->is_admin) {
            $reports = Report::query()
                ->orderBy('created_at', 'desc')
                ->paginate(config('portal.pagination.per_page'));
        } else {
            $reports = $user->schools->flatMap(function ($school) {
                // @phpstan-ignore-next-line
                return $school->participants->flatMap(function ($participant) {
                    return $participant->reports;
                });
            })->unique('id')->sortByDesc('created_at');
        }

        return view('reports.index', compact('reports'));
    }

    public function create(Participant $participant): View
    {
        $this->scopedAuthorise('create', Report::class, $participant);

        [$months, $years] = $this->getDates();

        $subscribed = $participant->school->subscribed;

        return view('participants.reports.edit', compact('participant', 'subscribed', 'months', 'years'));
    }

    public function store(Participant $participant, ReportRequest $request): RedirectResponse
    {
        $this->scopedAuthorise('create', Report::class, $participant);

        $report = $participant->reports()->create($request->reportData());

        return redirect()->route('participants.reports.show', compact('participant', 'report'))
            ->with('reports.created', true);
    }

    public function edit(Participant $participant, Report $report): View
    {
        $this->scopedAuthorise('update', $report, $participant);
        $subscribed = $participant->school->subscribed;

        [$months, $years] = $this->getDates();

        return view(
            'participants.reports.edit',
            compact('participant', 'report', 'months', 'years', 'subscribed'),
        );
    }

    public function update(Participant $participant, Report $report, ReportRequest $request): RedirectResponse
    {
        $this->scopedAuthorise('update', $report, $participant);

        $report->update($request->reportData());

        return redirect()->route('participants.reports.show', compact('participant', 'report'))
            ->with('reports.updated', true);
    }

    private function getDates(): array
    {
        $months = [
            1 => 'January',
            2 => 'February',
            3 => 'March',
            4 => 'April',
            5 => 'May',
            6 => 'June',
            7 => 'July',
            8 => 'August',
            9 => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December',
        ];

        $years = range(2020, intval(date('Y')) + 1);

        return [$months, array_combine($years, $years)];
    }
}
