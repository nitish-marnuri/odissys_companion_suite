<?php

namespace App\Models\School;

use App\Traits\LabelledEnum;

enum Sector: string
{
    use LabelledEnum;

    case NA = 'Not Applicable';
    case Middle = 'Middle';
    case Nursery = 'Nursery';
    case Primary = 'Primary';
    case Secondary = 'Secondary';
    case Special = 'Special';
    case Unknown = '';
}
