<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $submitted_by_user_id
 * @property School $school
 * @property Participant $participant
 * @property User $submittedBy
 * @property string $type
 * @property int $intervention_id
 */
class SdqQuestionnaire extends Model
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

    public function calculateScores(): array
    {
        $scores = [
            'Total' => 0,
            'Emotional symptoms' => 0,
            'Conduct difficulties' => 0,
            'Hyperactivity / Inattention' => 0,
            'Peer difficulties' => 0,
            'Prosocial' => 0,
        ];

        foreach (config('questionnaires.sdq.scoring') as $section => $options) {
            foreach ($options['weight'] as $question => $answer) {
                $scores[$section] += $options['weight'][$question][$this->{$question}];
            }
        }

        $scores['Total'] = array_sum(array_slice($scores, 1, 4));

        return $scores;
    }
}
