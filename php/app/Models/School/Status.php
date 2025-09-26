<?php

namespace App\Models\School;

use App\Traits\LabelledEnum;

enum Status: string
{
    use LabelledEnum;

    case Active = 'Active';
    case Inactive = 'Inactive';
    case Dormant = 'Dormant';
}
