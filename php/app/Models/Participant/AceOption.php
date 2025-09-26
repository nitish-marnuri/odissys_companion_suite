<?php

namespace App\Models\Participant;

use App\Traits\LabelledEnum;

enum AceOption: string
{
    use LabelledEnum;

    case Unknown = 'unknown';
    case No = 'no';
    case Yes = 'yes';
}
