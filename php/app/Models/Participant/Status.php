<?php

namespace App\Models\Participant;

use App\Traits\LabelledEnum;

enum Status: string
{
    use LabelledEnum;

    case Active = 'active';
    case Dormant = 'dormant';
}
