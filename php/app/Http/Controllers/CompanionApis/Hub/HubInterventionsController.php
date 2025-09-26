<?php

namespace App\Http\Controllers\CompanionApis\Hub;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Participant;
use App\Models\Intervention;
use App\Models\SdqQuestionnaire;
use App\Models\ScwsQuestionnaire;
use App\Models\ResilienceQuestionnaire;
use App\Models\ParticipantFeedback;

class HubInterventionsController extends Controller
{
    /**
     * Summary of interventions activity for a school within a period.
     * Query: since_days (default 30), limit (optional, max 50).
     */
    public function summary(Request $request, int $schoolId)
    {
        $user = $request->user()->loadMissing('schoolsWithPivot');
        $schoolIds = $user->schoolsWithPivot->pluck('id');
        if (!$schoolIds->contains((int) $schoolId)) {
            return response()->json([
                'message' => 'Not assigned to this school',
                'error_code' => 'SCHOOL_UNASSIGNED',
            ], 403);
        }

        $sinceDays = (int) $request->query('since_days', 30);
        if ($sinceDays < 1) { $sinceDays = 30; }
        $limit = $request->query('limit');
        $limit = is_numeric($limit) ? max(1, min((int)$limit, 50)) : null;

        $participantIds = Participant::where('school_id', $schoolId)->pluck('id');
        if ($participantIds->isEmpty()) {
            return response()->json([]);
        }

        $since = now()->subDays($sinceDays);

        // Aggregate counts by intervention across known sources (ignore null intervention_id)
        $sdq = SdqQuestionnaire::query()
            ->selectRaw('intervention_id, COUNT(*) as c, MAX(created_at) as last')
            ->whereIn('participant_id', $participantIds)
            ->where('created_at', '>=', $since)
            ->whereNotNull('intervention_id')
            ->groupBy('intervention_id')
            ->get()
            ->keyBy('intervention_id');

        $scws = ScwsQuestionnaire::query()
            ->selectRaw('intervention_id, COUNT(*) as c, MAX(created_at) as last')
            ->whereIn('participant_id', $participantIds)
            ->where('created_at', '>=', $since)
            ->whereNotNull('intervention_id')
            ->groupBy('intervention_id')
            ->get()
            ->keyBy('intervention_id');

        $res = ResilienceQuestionnaire::query()
            ->selectRaw('intervention_id, COUNT(*) as c, MAX(created_at) as last')
            ->whereIn('participant_id', $participantIds)
            ->where('created_at', '>=', $since)
            ->whereNotNull('intervention_id')
            ->groupBy('intervention_id')
            ->get()
            ->keyBy('intervention_id');

        $fb = ParticipantFeedback::query()
            ->selectRaw('intervention_id, COUNT(*) as c, MAX(created_at) as last')
            ->whereIn('participant_id', $participantIds)
            ->where('created_at', '>=', $since)
            ->whereNotNull('intervention_id')
            ->groupBy('intervention_id')
            ->get()
            ->keyBy('intervention_id');

        $allIds = collect([$sdq->keys(), $scws->keys(), $res->keys(), $fb->keys()])
            ->flatten()->unique()->values();

        if ($allIds->isEmpty()) {
            return response()->json([]);
        }

        $interventions = Intervention::whereIn('id', $allIds)->get()->keyBy('id');

        $rows = $allIds->map(function ($id) use ($interventions, $sdq, $scws, $res, $fb) {
            $i = $interventions->get($id);
            $sdqC = (int) ($sdq[$id]->c ?? 0);
            $scwsC = (int) ($scws[$id]->c ?? 0);
            $resC = (int) ($res[$id]->c ?? 0);
            $fbC = (int) ($fb[$id]->c ?? 0);
            $total = $sdqC + $scwsC + $resC + $fbC;
            $lastAt = collect([
                $sdq[$id]->last ?? null,
                $scws[$id]->last ?? null,
                $res[$id]->last ?? null,
                $fb[$id]->last ?? null,
            ])->filter()->max();
            return [
                'id' => (int) $id,
                'name' => $i?->name ?? ('Intervention #'.$id),
                'total' => $total,
                'breakdown' => [
                    'sdq' => $sdqC,
                    'scws' => $scwsC,
                    'resilience' => $resC,
                    'feedback' => $fbC,
                ],
                'last_activity' => $lastAt ? \Carbon\Carbon::parse($lastAt)->toISOString() : null,
            ];
        })->sortByDesc('total')->values();

        if ($limit) {
            $rows = $rows->take($limit)->values();
        }

        // CSV download if requested
        $format = strtolower((string) $request->query('format', 'json'));
        if ($format === 'csv') {
            $filename = 'interventions_summary_school_'.$schoolId.'_'.now()->format('Ymd_His').'.csv';
            return response()->streamDownload(function () use ($rows) {
                $out = fopen('php://output', 'w');
                fputcsv($out, ['id', 'name', 'total', 'sdq', 'scws', 'resilience', 'feedback', 'last_activity']);
                foreach ($rows as $r) {
                    fputcsv($out, [
                        $r['id'], $r['name'], $r['total'],
                        $r['breakdown']['sdq'], $r['breakdown']['scws'], $r['breakdown']['resilience'], $r['breakdown']['feedback'],
                        $r['last_activity'] ?? ''
                    ]);
                }
                fclose($out);
            }, $filename, [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]);
        }

        return response()->json($rows);
    }
}
