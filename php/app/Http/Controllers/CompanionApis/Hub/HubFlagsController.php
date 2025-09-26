<?php

namespace App\Http\Controllers\CompanionApis\Hub;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Participant;
use App\Models\SdqQuestionnaire;
use App\Models\ScwsQuestionnaire;
use App\Models\ResilienceQuestionnaire;
use App\Models\ParticipantFeedback;

/**
 * Staff Hub Flagging endpoints (rule-based; no ML).
 */
class HubFlagsController extends Controller
{
    /**
     * Rule-based flagged participants for a school (no ML).
     * Returns participants with a severity level and reasons.
     */
    public function flaggedParticipants(Request $request, int $schoolId)
    {
        $user = $request->user()->loadMissing('schoolsWithPivot', 'schools');
        $schoolIds = $user->schoolsWithPivot->pluck('id');
        if (!$schoolIds->contains((int) $schoolId)) {
            return response()->json([
                'message' => 'Not assigned to this school',
                'error_code' => 'SCHOOL_UNASSIGNED',
            ], 403);
        }

        // Load participants for the school
        $participants = Participant::where('school_id', $schoolId)->get();
        if ($participants->isEmpty()) {
            return response()->json([]);
        }

        $participantIds = $participants->pluck('id');
    $now = now();
    $recentDays = 14; // window for recent activity
        $staleDays = 60;  // questionnaire staleness threshold
        $recentSince = $now->copy()->subDays($recentDays);
        $staleBefore = $now->copy()->subDays($staleDays);

        // Preload recent safeguarding disclosures and notes
        $safeguards = \App\Models\SafeguardingDisclosure::whereIn('participant_id', $participantIds)
            ->where('created_at', '>=', $recentSince)
            ->selectRaw('participant_id, COUNT(*) as c, MAX(created_at) as last')
            ->groupBy('participant_id')
            ->get()->keyBy('participant_id');

        $notes = \App\Models\Note::whereIn('participant_id', $participantIds)
            ->where('created_at', '>=', $recentSince)
            ->selectRaw('participant_id, COUNT(*) as c, MAX(created_at) as last')
            ->groupBy('participant_id')
            ->get()->keyBy('participant_id');

        // Latest questionnaire dates
        $scwsLatest = ScwsQuestionnaire::whereIn('participant_id', $participantIds)
            ->selectRaw('participant_id, MAX(created_at) as last')
            ->groupBy('participant_id')
            ->get()->keyBy('participant_id');
        $sdqLatest = SdqQuestionnaire::whereIn('participant_id', $participantIds)
            ->selectRaw('participant_id, MAX(created_at) as last')
            ->groupBy('participant_id')
            ->get()->keyBy('participant_id');
        $resLatest = ResilienceQuestionnaire::whereIn('participant_id', $participantIds)
            ->selectRaw('participant_id, MAX(created_at) as last')
            ->groupBy('participant_id')
            ->get()->keyBy('participant_id');
        $fbLatest = ParticipantFeedback::whereIn('participant_id', $participantIds)
            ->selectRaw('participant_id, MAX(created_at) as last')
            ->groupBy('participant_id')
            ->get()->keyBy('participant_id');

    // No SDQ/SCWS threshold analysis here; this endpoint remains rule-based without GK-configured analysis.

    $result = $participants->map(function (Participant $p) use ($safeguards, $notes, $scwsLatest, $sdqLatest, $resLatest, $fbLatest, $staleBefore) {
            $reasons = [];

            // Recent safeguarding disclosure => high severity
            if ($safeguards->has($p->id)) {
                $row = $safeguards->get($p->id);
                $reasons[] = [
                    'code' => 'safeguarding_recent',
                    'label' => 'Recent safeguarding disclosure',
                    'count' => (int) $row->c,
                    'last_at' => (string) $row->last,
                ];
            }

            // Recent staff/practitioner notes
            if ($notes->has($p->id)) {
                $row = $notes->get($p->id);
                $reasons[] = [
                    'code' => 'notes_recent',
                    'label' => 'Recent session notes',
                    'count' => (int) $row->c,
                    'last_at' => (string) $row->last,
                ];
            }

            // Questionnaire freshness across types
            $latestDates = collect([
                $scwsLatest->get($p->id)->last ?? null,
                $sdqLatest->get($p->id)->last ?? null,
                $resLatest->get($p->id)->last ?? null,
                $fbLatest->get($p->id)->last ?? null,
            ])->filter()->map(fn($d) => \Illuminate\Support\Carbon::parse($d));

            $freshest = $latestDates->max();
            if (!$freshest || $freshest->lt($staleBefore)) {
                $reasons[] = [
                    'code' => 'questionnaires_stale',
                    'label' => 'Questionnaires are stale',
                    'last_at' => $freshest?->toISOString(),
                    'stale_days' => $freshest ? $freshest->diffInDays(now()) : null,
                ];
            }

            // SDQ/SCWS analysis removed for now (administrative-only GK focus).

            // Behaviour/vulnerability count signals
            $behaviourKeys = [
                'behaviour_asb','behaviour_truanting','behaviour_risk_taking','behaviour_exclusion','behaviour_defiance','behaviour_bullying','behaviour_anger','behaviour_peer_concerns',
            ];
            $vulnKeys = [
                'vuln_lse','vuln_lic','vuln_por','vuln_lsb','vuln_hia','vuln_nef','vuln_bul','vuln_seh','vuln_his','vuln_ber','vuln_pec',
            ];
            $behaviours = collect($behaviourKeys)->filter(fn($k) => (bool) $p->{$k})->values();
            $vulns = collect($vulnKeys)->filter(fn($k) => (bool) $p->{$k})->values();
            if ($behaviours->count() >= 2) {
                $reasons[] = [
                    'code' => 'behaviours_multiple',
                    'label' => 'Multiple challenging behaviours',
                    'count' => $behaviours->count(),
                ];
            }
            if ($vulns->count() >= 2) {
                $reasons[] = [
                    'code' => 'vulnerabilities_multiple',
                    'label' => 'Multiple vulnerabilities',
                    'count' => $vulns->count(),
                ];
            }

            // Dormant status as a cautionary signal
            $status = 'active';
            $raw = $p->status;
            if (is_string($raw)) {
                $status = strtolower($raw);
            } elseif (is_object($raw)) {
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
            if ($status === 'dormant') {
                $reasons[] = [
                    'code' => 'status_dormant',
                    'label' => 'Participant marked dormant',
                ];
            }

            // Compute severity level
            $level = 'green';
            $codes = collect($reasons)->pluck('code');
            if ($codes->contains('safeguarding_recent')) {
                $level = 'red';
            } elseif ($codes->contains('behaviours_multiple') || $codes->contains('vulnerabilities_multiple') || $codes->contains('questionnaires_stale') || $codes->contains('status_dormant')) {
                $level = 'amber';
            }

            // last activity for sorting (notes or questionnaires or disclosures)
            $lasts = collect([
                optional($safeguards->get($p->id))->last,
                optional($notes->get($p->id))->last,
                optional($scwsLatest->get($p->id))->last,
                optional($sdqLatest->get($p->id))->last,
                optional($resLatest->get($p->id))->last,
                optional($fbLatest->get($p->id))->last,
            ])->filter()->map(fn($d) => \Illuminate\Support\Carbon::parse($d));
            $lastActivity = $lasts->max();

            return [
                'id' => $p->id,
                'name' => $p->name,
                'level' => $level,
                'reasons' => $reasons,
                'last_activity_at' => $lastActivity?->toISOString(),
            ];
        })->filter(fn($row) => $row['level'] !== 'green')
          ->sort(function ($a, $b) {
              $severity = ['red' => 2, 'amber' => 1, 'green' => 0];
              $cmp = $severity[$b['level']] <=> $severity[$a['level']];
              if ($cmp !== 0) return $cmp;
              return strcmp($b['last_activity_at'] ?? '', $a['last_activity_at'] ?? '');
          })
          ->values();

        // CSV download if requested
        $format = strtolower((string) $request->query('format', 'json'));
        if ($format === 'csv') {
            $filename = 'flagged_participants_school_'.$schoolId.'_'.now()->format('Ymd_His').'.csv';
            return response()->streamDownload(function () use ($result) {
                $out = fopen('php://output', 'w');
                // Flatten reasons to semicolon-delimited codes and labels
                fputcsv($out, ['id', 'name', 'level', 'last_activity_at', 'reason_codes', 'reason_labels']);
                foreach ($result as $row) {
                    $codes = collect($row['reasons'] ?? [])->pluck('code')->implode(';');
                    $labels = collect($row['reasons'] ?? [])->pluck('label')->implode(';');
                    fputcsv($out, [
                        $row['id'], $row['name'], $row['level'], $row['last_activity_at'] ?? '', $codes, $labels
                    ]);
                }
                fclose($out);
            }, $filename, [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]);
        }

        return response()->json($result);
    }
}
