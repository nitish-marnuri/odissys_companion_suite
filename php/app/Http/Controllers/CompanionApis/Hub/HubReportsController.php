<?php

namespace App\Http\Controllers\CompanionApis\Hub;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Participant;
use App\Models\Report;

class HubReportsController extends Controller
{
    /**
     * Recent reports for a school (created within since_days).
     * Query: since_days (default 30), limit (default 25, max 200).
     */
    public function recent(Request $request, int $schoolId)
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
        $limit = (int) $request->query('limit', 25);
        if ($limit < 1 || $limit > 200) { $limit = 25; }

        $participantIds = Participant::where('school_id', $schoolId)->pluck('id');
        if ($participantIds->isEmpty()) {
            return response()->json([]);
        }

        $since = now()->subDays($sinceDays);

        $rows = Report::whereIn('participant_id', $participantIds)
            ->where('created_at', '>=', $since)
            ->with(['participant:id,name,school_id', 'createdBy:id,forename,surname'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();

        $data = $rows->map(function (Report $r) {
            return [
                'id' => $r->id,
                'participant' => [
                    'id' => $r->participant?->id,
                    'name' => $r->participant?->name,
                ],
                'period_from' => optional($r->period_from)?->toDateString(),
                'period_to' => optional($r->period_to)?->toDateString(),
                'created_at' => optional($r->created_at)?->toISOString(),
                'created_by' => $r->createdBy ? trim(($r->createdBy->forename ?? '').' '.($r->createdBy->surname ?? '')) : null,
                'comments_preview' => mb_strimwidth((string) $r->comments, 0, 160, '…'),
                'link' => url(sprintf('/participants/%d/reports/%d', $r->participant_id, $r->id)),
            ];
        });

        // CSV download if requested
        $format = strtolower((string) $request->query('format', 'json'));
        if ($format === 'csv') {
            $filename = 'reports_recent_school_'.$schoolId.'_'.now()->format('Ymd_His').'.csv';
            return response()->streamDownload(function () use ($data) {
                $out = fopen('php://output', 'w');
                fputcsv($out, ['id', 'participant_id', 'participant_name', 'period_from', 'period_to', 'created_at', 'created_by', 'comments_preview', 'link']);
                foreach ($data as $row) {
                    fputcsv($out, [
                        $row['id'],
                        $row['participant']['id'] ?? null,
                        $row['participant']['name'] ?? null,
                        $row['period_from'] ?? '',
                        $row['period_to'] ?? '',
                        $row['created_at'] ?? '',
                        $row['created_by'] ?? '',
                        $row['comments_preview'] ?? '',
                        $row['link'] ?? '',
                    ]);
                }
                fclose($out);
            }, $filename, [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]);
        }

        return response()->json($data);
    }

    /**
     * Get a single report by id with full content; checks user's school assignment.
     */
    public function show(Request $request, int $id)
    {
        $user = $request->user()->loadMissing('schoolsWithPivot');
        $schoolIds = $user->schoolsWithPivot->pluck('id');

        $report = Report::with(['participant:id,name,school_id', 'createdBy:id,forename,surname'])
            ->findOrFail($id);

        if (!$report->participant || !$schoolIds->contains((int) $report->participant->school_id)) {
            return response()->json([
                'message' => 'Not assigned to this school',
                'error_code' => 'SCHOOL_UNASSIGNED',
            ], 403);
        }

        return response()->json([
            'id' => $report->id,
            'participant' => [
                'id' => $report->participant?->id,
                'name' => $report->participant?->name,
            ],
            'period_from' => optional($report->period_from)?->toDateString(),
            'period_to' => optional($report->period_to)?->toDateString(),
            'created_at' => optional($report->created_at)?->toISOString(),
            'created_by' => $report->createdBy ? trim(($report->createdBy->forename ?? '').' '.($report->createdBy->surname ?? '')) : null,
            'comments' => (string) $report->comments,
            'link' => url(sprintf('/participants/%d/reports/%d', $report->participant_id, $report->id)),
        ]);
    }
}
