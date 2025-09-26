<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $submitted_by_user_id
 * @property School $school
 * @property Participant $participant
 * @property User $submittedBy
 * @property int $answer_1
 * @property int $answer_2
 * @property int $answer_3
 * @property int $answer_4
 * @property int $answer_5
 * @property int $answer_6
 * @property int $answer_7
 * @property int $answer_8
 * @property int $answer_9
 * @property int $answer_10
 * @property int $answer_11
 * @property int $answer_12
 * @property int $answer_13
 * @property int $answer_14
 * @property int $answer_15
 * @property int $intervention_id
 * @property string $type
 */
class ScwsQuestionnaire extends Model
{
    use HasFactory;

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('completed', 1);
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function intervention(): BelongsTo
    {
        return $this->belongsTo(Intervention::class, 'intervention_id');
    }

    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by_user_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->submittedBy();
    }

    public function getSchoolNameAttribute(): string
    {
        return $this->participant->school->name;
    }

    public function getParticipantNameAttribute(): string
    {
        return $this->participant->name;
    }

    public function getSubmittedByNameAttribute(): string
    {
        return $this->submittedBy->name;
    }

    /**
     * Social desirability sub-scale
     * Overall scores of 3 or 14/15 on this sub-scale would indicate
     * that the participant’s wellbeing scores should be treated with caution.
     */
    public function getHasSdssIssuesAttribute(): bool
    {
        $total = $this->answer_2 + $this->answer_7 + $this->answer_13;

        return $total == 3 || $total >= 14;
    }

    public function completedCount(): int
    {
        return $this->where('completed', true)->count();
    }

    public function completedLast30Days(): Collection
    {
        return $this->where([
            ['created_at', '>=', now()->subDays(30)],
            ['completed', true],
        ])->latest()->get();
    }

    public function createdAt(): ?CarbonInterface
    {
        return $this->created_at;
    }
}
