<?php

namespace App\Models\User;

use App\Traits\LabelledEnum;

enum Status: string
{
    use LabelledEnum;

    case Active = 'Active';
    case Inactive = 'Inactive';
}
