<?php

namespace App\Http\Controllers\CompanionApis\Hub;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Participant;
use App\Models\SafeguardingDisclosure;

/**
 * Staff Hub Safeguarding endpoints (read-only list views for companion app).
 */
class HubSafeguardingController extends Controller
{
    /**
     * Recent safeguarding disclosures for a school, limited fields.
     * Query params: since_days (default 30), limit (default 25).
     */
    public function recentDisclosures(Request $request, int $schoolId)
    {
        $user = $request->user()->loadMissing('schoolsWithPivot', 'schools');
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

        $rows = SafeguardingDisclosure::whereIn('participant_id', $participantIds)
            ->where('created_at', '>=', $since)
            ->with(['participant:id,name,school_id', 'createdBy:id,forename,surname'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();

    $data = $rows->map(function (SafeguardingDisclosure $d) {
            return [
                'id' => $d->id,
                'participant' => [
                    'id' => $d->participant?->id,
                    'name' => $d->participant?->name,
                ],
                'created_at' => optional($d->created_at)?->toISOString(),
                'created_by' => $d->createdBy ? trim(($d->createdBy->forename ?? '').' '.($d->createdBy->surname ?? '')) : null,
        // Full disclosure fields (sensitive) for in-place expansion in Staff Hub UI
        'tell_me_more' => $d->tell_me_more,
        'when_happened' => $d->when_happened,
        'where_happened' => $d->where_happened,
        'involved_person' => $d->involved_person,
        'witnessed' => $d->witnessed,
        'feel_safe' => $d->feel_safe,
        'link' => url(sprintf('/participants/%d/safeguarding-disclosures/%d', $d->participant_id, $d->id)),
            ];
        });

        // CSV download if requested
        $format = strtolower((string) $request->query('format', 'json'));
        if ($format === 'csv') {
            $filename = 'safeguarding_recent_school_'.$schoolId.'_'.now()->format('Ymd_His').'.csv';
            return response()->streamDownload(function () use ($data) {
                $out = fopen('php://output', 'w');
                fputcsv($out, [
                    'id', 'participant_id', 'participant_name', 'created_at', 'created_by',
                    'tell_me_more', 'when_happened', 'where_happened', 'involved_person', 'witnessed', 'feel_safe'
                ]);
                foreach ($data as $row) {
                    fputcsv($out, [
                        $row['id'],
                        $row['participant']['id'] ?? null,
                        $row['participant']['name'] ?? null,
                        $row['created_at'] ?? '',
                        $row['created_by'] ?? '',
                        $row['tell_me_more'] ?? '',
                        $row['when_happened'] ?? '',
                        $row['where_happened'] ?? '',
                        $row['involved_person'] ?? '',
                        $row['witnessed'] ?? '',
                        $row['feel_safe'] ?? '',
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
     * Get a single safeguarding disclosure by id (full content), ensuring the
     * authenticated user is assigned to the participant's school.
     */
    public function showDisclosure(Request $request, int $id)
    {
        $user = $request->user()->loadMissing('schoolsWithPivot');
        $schoolIds = $user->schoolsWithPivot->pluck('id');

        $disclosure = SafeguardingDisclosure::with(['participant:id,name,school_id', 'createdBy:id,forename,surname'])
            ->findOrFail($id);

        if (!$disclosure->participant || !$schoolIds->contains((int) $disclosure->participant->school_id)) {
            return response()->json([
                'message' => 'Not assigned to this school',
                'error_code' => 'SCHOOL_UNASSIGNED',
            ], 403);
        }

        return response()->json([
            'id' => $disclosure->id,
            'participant' => [
                'id' => $disclosure->participant?->id,
                'name' => $disclosure->participant?->name,
            ],
            'created_at' => optional($disclosure->created_at)?->toISOString(),
            'created_by' => $disclosure->createdBy ? trim(($disclosure->createdBy->forename ?? '').' '.($disclosure->createdBy->surname ?? '')) : null,
            'tell_me_more' => $disclosure->tell_me_more,
            'when_happened' => $disclosure->when_happened,
            'where_happened' => $disclosure->where_happened,
            'involved_person' => $disclosure->involved_person,
            'witnessed' => $disclosure->witnessed,
            'feel_safe' => $disclosure->feel_safe,
            'link' => url(sprintf('/participants/%d/safeguarding-disclosures/%d', $disclosure->participant_id, $disclosure->id)),
        ]);
    }
}
