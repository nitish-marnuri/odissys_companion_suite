<?php

namespace App\Models;

use App\Models\Participant\AgeGroup;
use App\Models\Participant\Gender;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $school_id
 * @property int $participant_id
 * @property int $intervention_id
 * @property int $submitted_by_user_id
 * @property string $type
 * @property string $age_group
 * @property string $gender
 * @property int $answer_1
 * @property int $answer_2
 * @property int $answer_3
 * @property string $like_most
 * @property string $like_least
 * @property int $recommendation_rating
 * @property int $intervention_rating
 */
class ParticipantFeedback extends Model
{
    protected $casts = [
        'age_group' => AgeGroup::class,
        'gender' => Gender::class,
    ];

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function intervention(): BelongsTo
    {
        return $this->belongsTo(Intervention::class, 'intervention_id');
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by_user_id');
    }

    public function submittedBy(): BelongsTo
    {
        return $this->createdBy();
    }

    public function createdLast7Days(): Collection
    {
        return $this->where('created_at', '>=', now()->subDays(7))->latest()->get();
    }
}
