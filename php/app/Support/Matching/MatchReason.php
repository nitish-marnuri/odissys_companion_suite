<?php

namespace App\Support\Matching;

enum MatchReason
{
    case Success;
    case SchoolNotFound;
    case ParticipantNotFound;
    case TooManyMatchingSchoolsFound;
    case TooManyMatchingParticipantsFound;
}
