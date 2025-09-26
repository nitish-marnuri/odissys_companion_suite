<?php

namespace App\Models\School;

use App\Traits\LabelledEnum;

enum Type: string
{
    use LabelledEnum;

    case NA = 'Not Applicable';
    case InfantsAndJuniors = 'Infants & Juniors';
    case Juniors = 'Juniors';
    case Middle = 'Middle';
    case Nursery = 'Nursery';
    case NurseryAndInfants = 'Nursery & Infants';
    case NurseryInfantsAndJuniors = 'Nursery, Infants & Juniors';
    case Primary = 'Primary';
    case Secondary = 'Secondary';
    case Special = 'Special';
    case Unknown = '';
}
