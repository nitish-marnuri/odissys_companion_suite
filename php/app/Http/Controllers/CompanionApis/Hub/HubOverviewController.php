<?php

namespace App\Http\Controllers\CompanionApis\Hub;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Participant;
use App\Models\SdqQuestionnaire;
use App\Models\ScwsQuestionnaire;
use App\Models\ResilienceQuestionnaire;
use App\Models\ParticipantFeedback;
use App\Models\Intervention;
use Illuminate\Support\Carbon;

/**
 * Staff Hub Overview endpoint.
 * Returns lightweight KPIs for the user's school context.
 */
class HubOverviewController extends Controller
{
    /**
     * Returns a quick list of participants for the given school (id, name, status).
     */
    public function participantsQuickList(Request $request, $schoolId)
    {
        $user = $request->user()->loadMissing('schoolsWithPivot', 'schools');
        // Check school assignment
        $schoolIds = $user->schoolsWithPivot->pluck('id');
        if (!$schoolIds->contains((int) $schoolId)) {
            return response()->json([
                'message' => 'Not assigned to this school',
                'error_code' => 'SCHOOL_UNASSIGNED',
            ], 403);
        }

    $participants = Participant::where('school_id', $schoolId)
            ->select(['id', 'name', 'status'])
            ->orderBy('name')
            ->get();

        // Only allow status values 'active' or 'dormant'; normalize enums/strings
        $result = $participants->map(function ($p) {
            $raw = $p->status;
            $status = 'dormant';
            if (is_string($raw)) {
                $status = strtolower($raw);
            } elseif (is_object($raw)) {
                // Handle PHP 8.1 Enums or cast objects exposing ->value/name
                if (interface_exists(\BackedEnum::class) && $raw instanceof \BackedEnum) {
                    $status = strtolower((string) $raw->value);
                } elseif (property_exists($raw, 'value')) {
                    $status = strtolower((string) $raw->value);
                } elseif (method_exists($raw, 'value')) {
                    $status = strtolower((string) $raw->value());
                } elseif (method_exists($raw, 'name')) {
                    $status = strtolower((string) $raw->name());
                }
            }
            if (!in_array($status, ['active', 'dormant'], true)) {
                $status = 'dormant';
            }
            return [
                'id' => $p->id,
                'name' => $p->name,
                'status' => $status,
            ];
        });

        // CSV download if requested
        $format = strtolower((string) $request->query('format', 'json'));
        if ($format === 'csv') {
            $filename = 'participants_quick_list_school_'.$schoolId.'_'.now()->format('Ymd_His').'.csv';
            return response()->streamDownload(function () use ($result) {
                $out = fopen('php://output', 'w');
                fputcsv($out, ['id', 'name', 'status']);
                foreach ($result as $row) {
                    fputcsv($out, [$row['id'], $row['name'], $row['status']]);
                }
                fclose($out);
            }, $filename, [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]);
        }

        return response()->json($result);
    }

    public function overview(Request $request)
    {
        // Align with HubPingController which uses 'schoolsWithPivot'
        $user = $request->user()->loadMissing('schoolsWithPivot', 'schools');

        // Prefer the loaded schoolsWithPivot collection; else query the relation directly
        $schoolIds = collect();
        if ($user->relationLoaded('schoolsWithPivot') && $user->schoolsWithPivot instanceof \Illuminate\Support\Collection) {
            $schoolIds = $user->schoolsWithPivot->pluck('id');
        }
        if ($schoolIds->isEmpty()) {
            // Fall back to the base relation to ensure IDs are retrieved even if not preloaded
            try {
                $schoolIds = $user->schools()->pluck('id');
            } catch (\Throwable $e) {
                $schoolIds = collect();
            }
        }

        // Early out with empty payload if no schools
        if ($schoolIds->isEmpty()) {
            return response()->json([
                'participants_count' => 0,
                'questionnaires_last_30_days' => [
                    'sdq' => 0,
                    'scws' => 0,
                    'resilience' => 0,
                    'feedback' => 0,
                    'total' => 0,
                ],
                'top_interventions' => [],
                'last_activity_at' => null,
                'school_ids' => [],
            ]);
        }

        $since = now()->subDays(30);

        // Participants in user's schools
        $participantsQuery = Participant::query()->whereIn('school_id', $schoolIds);
        $participantsCount = (clone $participantsQuery)->count();
        $participantIds = (clone $participantsQuery)->pluck('id');

        // Questionnaire counts in last 30 days (scoped by participants in these schools)
        $sdqCount = SdqQuestionnaire::whereIn('participant_id', $participantIds)
            ->where('created_at', '>=', $since)->count();
        $scwsCount = ScwsQuestionnaire::whereIn('participant_id', $participantIds)
            ->where('created_at', '>=', $since)->count();
        $resilienceCount = ResilienceQuestionnaire::whereIn('participant_id', $participantIds)
            ->where('created_at', '>=', $since)->count();
        $feedbackCount = ParticipantFeedback::whereIn('participant_id', $participantIds)
            ->where('created_at', '>=', $since)->count();

        // Last activity: latest among participant updates and questionnaire creations
        $lasts = [
            Participant::whereIn('id', $participantIds)->max('updated_at'),
            SdqQuestionnaire::whereIn('participant_id', $participantIds)->max('created_at'),
            ScwsQuestionnaire::whereIn('participant_id', $participantIds)->max('created_at'),
            ResilienceQuestionnaire::whereIn('participant_id', $participantIds)->max('created_at'),
            ParticipantFeedback::whereIn('participant_id', $participantIds)->max('created_at'),
        ];
        // max() returns strings; normalize to Carbon before comparing
        $lastActivity = collect($lasts)
            ->filter()
            ->map(function ($d) {
                return $d instanceof Carbon ? $d : Carbon::parse($d);
            })
            ->max();

        // Top interventions over last 30 days by usage in questionnaires (any kind)
        $totals = [];
        $accumulate = function ($builder) use (&$totals) {
            $builder->whereNotNull('intervention_id')
                ->selectRaw('intervention_id, COUNT(*) as c')
                ->groupBy('intervention_id')
                ->get()
                ->each(function ($row) use (&$totals) {
                    $id = (int) $row->intervention_id;
                    $totals[$id] = ($totals[$id] ?? 0) + (int) $row->c;
                });
        };

        $accumulate(SdqQuestionnaire::query()->whereIn('participant_id', $participantIds)->where('created_at', '>=', $since));
        $accumulate(ScwsQuestionnaire::query()->whereIn('participant_id', $participantIds)->where('created_at', '>=', $since));
        $accumulate(ResilienceQuestionnaire::query()->whereIn('participant_id', $participantIds)->where('created_at', '>=', $since));
        $accumulate(ParticipantFeedback::query()->whereIn('participant_id', $participantIds)->where('created_at', '>=', $since));

        arsort($totals); // high to low
        $topIds = array_slice(array_keys($totals), 0, 5);
        $interventions = collect([]);
        if (!empty($topIds)) {
            $interventions = Intervention::whereIn('id', $topIds)->get()->keyBy('id');
        }
        $topInterventions = collect($topIds)->map(function ($id) use ($interventions, $totals) {
            $model = $interventions->get($id);
            return [
                'id' => (int) $id,
                'name' => $model?->name ?? ('Intervention #'.$id),
                'count' => (int) ($totals[$id] ?? 0),
            ];
        })->values();

        return response()->json([
            'participants_count' => $participantsCount,
            'questionnaires_last_30_days' => [
                'sdq' => $sdqCount,
                'scws' => $scwsCount,
                'resilience' => $resilienceCount,
                'feedback' => $feedbackCount,
                'total' => $sdqCount + $scwsCount + $resilienceCount + $feedbackCount,
            ],
            'top_interventions' => $topInterventions,
            'last_activity_at' => $lastActivity ? $lastActivity->toISOString() : null,
            'school_ids' => $schoolIds->values(),
        ]);
    }
}
