<?php

namespace App\Models\School;

use App\Traits\LabelledEnum;

enum Medium: string
{
    use LabelledEnum;

    case NA = 'Not Applicable';
    case Bilingual = 'Bilingual';
    case Dual = 'Dual Stream';
    case English = 'English';
    case EnglishWithSignificantWelsh = 'English with significant Welsh';
    case Transitional = 'Transitional';
    case Welsh = 'Welsh';
    case Unknown = '';
}
