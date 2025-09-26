<?php

namespace App\Support\Data;

use App\Models\Import;
use App\Models\ScwsQuestionnaire;
use App\Models\User;
use App\Support\Matching\MatchReason;
use App\Support\Matching\ParticipantMatcher;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ScwsImporter
{
    public function __construct(
        private readonly ParticipantMatcher $participantMatcher,
    ) {}

    public function import(string $path): Import
    {
        /** @var Import $import */
        $import = Import::query()->create([
            'filename' => basename($path),
        ]);

        $handle = fopen($path, 'r');

        $header = fgetcsv($handle);
        $header = array_map(strtolower(...), $header);
        $header = array_map(trim(...), $header);

        $currentUserId = Auth::id() ?? User::query()
            ->where('email', 'dodriscoll@tagroup.org.uk')
            ->firstOrFail()
            ->id;

        $results = [];

        while ($values = fgetcsv($handle)) {
            $data = array_combine($header, $values);

            $result = $this->participantMatcher->bySchoolAndName($data['correct school'], $data['full name correct']);

            if ($result->reason !== MatchReason::Success) {
                $results[] = [
                    'msg' => 'No match',
                    'school' => $data['correct school'],
                    'name' => $data['full name correct'],
                    'reason' => $result->reason->name,
                ];

                continue;
            }

            $date = Carbon::createFromFormat('n/j/y', $data['date']);

            ScwsQuestionnaire::query()->firstOrCreate([
                'participant_id' => $result->participantId,
                'created_at' => $date->setTime(12, 0),
            ], [
                'import_id' => $import->id,
                'submitted_by_user_id' => $currentUserId,

                'answer_1' => $data['pt1'],
                'answer_2' => $data['sub1'],
                'answer_3' => $data['pt2'],
                'answer_4' => $data['pt3'],
                'answer_5' => $data['pt4'],
                'answer_6' => $data['pt5'],
                'answer_7' => $data['sub2'],
                'answer_8' => $data['pt6'],
                'answer_9' => $data['pf1'],
                'answer_10' => $data['pf2'],
                'answer_11' => $data['pf3'],
                'answer_12' => $data['pf4'],
                'answer_13' => $data['sub3'],
                'answer_14' => $data['pf5'],
                'answer_15' => $data['pf6'],
            ]);
        }

        fclose($handle);

        $import->update([
            'results' => json_encode($results),
        ]);

        return $import;
    }
}
