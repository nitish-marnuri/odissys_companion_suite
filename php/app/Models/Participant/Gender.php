<?php

namespace App\Models\Participant;

use App\Traits\LabelledEnum;

enum Gender: string
{
    use LabelledEnum;

    case Undisclosed = 'Prefer not to say';
    case Male = 'Male';
    case Female = 'Female';
    case NonBinary = 'Non-binary';
    case Other = 'Other';
}
