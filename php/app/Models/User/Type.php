<?php

namespace App\Models\User;

use App\Traits\LabelledEnum;

enum Type: string
{
    use LabelledEnum;

    case Admin = 'admin';
    case Practitioner = 'practitioner';
    // case SeniorPractitioner = 'sr_practitioner';
    case Staff = 'staff';
}
