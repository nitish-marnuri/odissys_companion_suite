<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $school_id
 * @property int $submitted_by_user_id
 * @property bool $completed
 * @property int $participant_count
 * @property string $summary
 * @property Carbon $period_from
 * @property Carbon $period_to
 */
class TermReport extends Model
{
    use HasFactory;

    protected $casts = [
        'period_from' => 'date',
        'period_to' => 'date',
    ];

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('completed', true);
    }

    public function participants()
    {
        return $this->hasMany(TermReportParticipant::class);
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'submitted_by_user_id');
    }

    public function getPeriodAttribute(): string
    {
        return $this->period_from->format('jS M Y').' - '.$this->period_to->format('jS M Y');
    }

    public function link(): string
    {
        return route('schools.reports.show', [$this->school_id, $this]);
    }
}
