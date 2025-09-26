<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $term_report_id
 * @property int $participant_id
 * @property string $focus
 * @property string $recommendation
 * @property int $impact_rating
 * @property int $engagement_rating
 */
class TermReportParticipant extends Model
{
    use HasFactory;

    public function participant()
    {
        return $this->belongsTo(Participant::class);
    }
}
