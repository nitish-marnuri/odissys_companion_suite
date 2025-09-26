<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * @property int $submitted_by_user_id
 * @property School $school
 * @property Participant $participant
 * @property User $submittedBy
 * @property int $score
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
 * @property string $type
 * @property int $intervention_id
 */
class ResilienceQuestionnaire extends Model
{
    use HasFactory;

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

    public function completedLast30Days(): Collection
    {
        return $this->where('created_at', '>=', now()->subDays(30))->latest()->get();
    }

    public function allQuestionnaires(): LengthAwarePaginator
    {

        $sdq = SdqQuestionnaire::select('id', 'created_at', 'submitted_by_user_id', 'participant_id', 'type', 'intervention_id');
        $scws = ScwsQuestionnaire::select('id', 'created_at', 'submitted_by_user_id', 'participant_id', 'type', 'intervention_id');
        $feedback = ParticipantFeedback::select('id', 'created_at', 'submitted_by_user_id', 'participant_id', 'type', 'intervention_id');
        $data = $this::select('id', 'created_at', 'submitted_by_user_id', 'participant_id', 'type', 'intervention_id')
            ->union($sdq) // @phpstan-ignore argument.type
            ->union($scws) // @phpstan-ignore argument.type
            ->union($feedback) // @phpstan-ignore argument.type
            ->orderBy('created_at', 'DESC')
            ->paginate(config('portal.pagination.per_page'))
            ->fragment('questionnaires');

        return $data;
    }
}
