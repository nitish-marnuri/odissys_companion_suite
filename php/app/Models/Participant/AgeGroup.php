<?php

namespace App\Models\Participant;

use App\Traits\LabelledEnum;

enum AgeGroup: string
{
    use LabelledEnum;

    case UnderEight = 'Under 8';
    case EightToTen = '8-10';
    case ElevenToThirteen = '11-13';
    case FourteenToSixteen = '14-16';
    case SeventeenAndAbove = '17 and above';
}
