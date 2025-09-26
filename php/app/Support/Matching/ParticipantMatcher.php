<?php

namespace App\Support\Matching;

use App\Models\Participant;
use App\Models\School;
use Illuminate\Support\Facades\DB;

class ParticipantMatcher
{
    private array $cache = [];

    public function bySchoolAndName(string $school, string $name): MatchResult
    {
        $hash = sha1($school.$name);

        if (array_key_exists($hash, $this->cache)) {
            return $this->cache[$hash];
        }

        $schoolId = $this->matchSchool($school);

        if ($schoolId === null) {
            return $this->cache[$hash] = new MatchResult(MatchReason::SchoolNotFound);
        }

        if ($schoolId === -1) {
            return $this->cache[$hash] = new MatchResult(MatchReason::TooManyMatchingSchoolsFound);
        }

        $participantId = $this->matchParticipant($schoolId, $name);

        if ($participantId === null) {
            return $this->cache[$hash] = new MatchResult(MatchReason::ParticipantNotFound);
        }

        if ($participantId === -1) {
            return $this->cache[$hash] = new MatchResult(MatchReason::TooManyMatchingParticipantsFound);
        }

        return $this->cache[$hash] = new MatchResult(MatchReason::Success, $participantId);
    }

    private function matchSchool(string $school): ?int
    {
        $school = trim(strtolower($school));

        $exactMatches = School::query()->where('name', $school)->get('id');

        if (count($exactMatches) === 1) {
            return intval($exactMatches[0]['id']);
        }

        if (count($exactMatches) > 1) {
            return -1;
        }

        $noApostrophes = str_replace("'", '', $school);
        $matches = School::query()
            ->where(DB::raw("replace(`name`, '\\'', '')"), 'like', $noApostrophes.'%')
            ->get('id');

        if (count($matches) === 1) {
            return intval($matches[0]['id']);
        }

        return null;
    }

    private function matchParticipant(int $schoolId, string $name): ?int
    {
        $name = trim(strtolower($name));

        $exactMatches = Participant::query()
            ->where('school_id', $schoolId)
            ->where('name', $name)
            ->get('id');

        if (count($exactMatches) === 1) {
            return intval($exactMatches[0]['id']);
        }

        if (count($exactMatches) > 1) {
            return -1;
        }

        $noApostrophes = str_replace("'", '', $name);
        $matches = Participant::query()
            ->where(DB::raw("replace(`name`, '\\'', '')"), 'like', $noApostrophes.'%')
            ->get('id');

        if (count($matches) === 1) {
            return intval($matches[0]['id']);
        }

        return null;
    }
}
