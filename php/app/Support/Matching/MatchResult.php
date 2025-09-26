<?php

namespace App\Support\Matching;

class MatchResult
{
    public function __construct(
        public readonly MatchReason $reason,
        public readonly ?int $participantId = null,
    ) {}
}
