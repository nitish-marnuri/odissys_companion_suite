<?php

namespace App\Models;

use App\Models\Participant\AceOption;
use App\Models\Participant\Status;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Pagination\LengthAwarePaginator;
use Kyslik\ColumnSortable\Sortable;

/**
 * @property int $id
 * @property int $school_id
 * @property CarbonInterface $last_scws_questionnaire_at
 * @property School $school
 * @property Status $status
 * @property bool $photo_consent
 */
class Participant extends Model
{
    use HasFactory;
    use Sortable;

    protected $attributes = [
        'status' => Status::Active,
    ];

    protected $fillable = [
        'school_id',
        'name',
        'dob',
        'status',
        'ace_pha',
        'ace_ema',
        'ace_sea',
        'ace_phn',
        'ace_emn',
        'ace_hmi',
        'ace_inr',
        'ace_hsm',
        'ace_hda',
        'ace_paa',
        'ace_notes',
        'behaviour_asb',
        'behaviour_truanting',
        'behaviour_risk_taking',
        'behaviour_exclusion',
        'behaviour_defiance',
        'behaviour_bullying',
        'behaviour_anger',
        'behaviour_peer_concerns',
        'behaviour_notes',
        'vuln_lse',
        'vuln_lic',
        'vuln_por',
        'vuln_lsb',
        'vuln_hia',
        'vuln_nef',
        'vuln_bul',
        'vuln_seh',
        'vuln_his',
        'vuln_ber',
        'vuln_pec',
        'vuln_notes',
        'outcome_behaviour',
        'outcome_attitude',
        'outcome_attendance',
        'outcome_self_esteem',
        'outcome_confidence',
        'outcome_positivity',
        'outcome_notes',
        'sensitive_areas',
        'photo_consent',
    ];

    protected $casts = [
        'status' => Status::class,
        'dob' => 'date:Y-m-d',
        'ace_pha' => AceOption::class,
        'ace_ema' => AceOption::class,
        'ace_sea' => AceOption::class,
        'ace_phn' => AceOption::class,
        'ace_emn' => AceOption::class,
        'ace_hmi' => AceOption::class,
        'ace_inr' => AceOption::class,
        'ace_hsm' => AceOption::class,
        'ace_hda' => AceOption::class,
        'ace_paa' => AceOption::class,
        'photo_consent' => 'boolean',
    ];

    public $sortable = [
        'name',
        'dob',
        'status',
        'school_id',
        'created_at',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', Status::Active);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function safeguardingDisclosures(): HasMany
    {
        return $this->hasMany(SafeguardingDisclosure::class);
    }

    public function getSchoolNameAttribute(): string
    {
        return $this->school->name;
    }

    public function scwsQuestionnaires(): HasMany
    {
        return $this->hasMany(ScwsQuestionnaire::class);
    }

    public function SdqQuestionnaires(): HasMany
    {
        return $this->hasMany(SdqQuestionnaire::class);
    }

    public function resilienceQuestionnaires(): HasMany
    {
        return $this->hasMany(ResilienceQuestionnaire::class);
    }

    // Used in the partcipant feedback API endpoint for the companion application
    public function participantFeedback(): HasMany
    {
        return $this->hasMany(ParticipantFeedback::class);
    }

    public function latestResilienceQuestionnaire(): ?ResilienceQuestionnaire
    {
        return $this->resilienceQuestionnaires()->latest()->first();
    }

    public function latestScwsQuestionnaire(): mixed
    {
        return $this->scwsQuestionnaires()->latest()->first();
    }

    public function latestScwsQuestionnaires(): mixed
    {
        return $this->scwsQuestionnaires()->completed()->latest()->limit(2)->get();
    }

    public function latestSdqQuestionnaires(): mixed
    {
        return $this->sdqQuestionnaires()->latest()->limit(2)->get();
    }

    public function getLastScwsQuestionnaireAtAttribute(): ?Carbon
    {
        $questionnaire = $this->latestScwsQuestionnaire();

        if (! $questionnaire) {
            return null;
        }

        return $questionnaire->created_at;
    }

    public function challengingBehaviours(): array
    {
        return array_filter(config('portal.participants.behaviours'), function (string $value, string $key) {
            return $this->{$key};
        }, ARRAY_FILTER_USE_BOTH);
    }

    public function vulnerabilities(): array
    {
        return array_filter(config('portal.participants.vulnerabilities'), function (string $value, string $key) {
            return $this->{$key};
        }, ARRAY_FILTER_USE_BOTH);
    }

    public function outcomes(): array
    {
        return array_filter(config('portal.participants.outcomes'), function (string $value, string $key) {
            return $this->{$key};
        }, ARRAY_FILTER_USE_BOTH);
    }

    public function age(): ?int
    {
        return $this->dob?->age;
    }

    public function initials(): string
    {
        $parts = array_filter(explode(' ', $this->name));

        return strtoupper(substr($parts[0], 0, 1).substr(end($parts), 0, 1));
    }

    public function createdLast30Days(): Collection
    {
        return $this->where('created_at', '>=', now()->subDays(30))->latest()->get();
    }

    public function lastSession()
    {
        $latestNote = $this->notes()->latest()->first()?->created_at;
        $latestScwsQuestionnaire = $this->latestScwsQuestionnaire()?->created_at;

        return collect([
            $latestNote,
            $latestScwsQuestionnaire,
        ])->max();
    }

    public function sessions($from = null, $to = null): \Illuminate\Support\Collection
    {
        $from = $from ?? now()->subWeeks(14);
        $to = $to ?? now();

        $notes = $this->notes()->whereBetween('created_at', [$from, $to])->get();
        $scwbs = $this->scwsQuestionnaires()->whereBetween('created_at', [$from, $to])->get();

        return collect([$notes, $scwbs])->flatten()->groupBy((fn ($item) => $item->created_at->format('Y-m-d')))->keys();
    }

    public function aceAnswers(): array
    {
        return array_filter(config('portal.participants.ace'), function (string $value, string $key) {
            return $this->{$key}->value == 'yes' ? $this->{$key} : null;
        }, ARRAY_FILTER_USE_BOTH);
    }

    public function allQuestionnaires(): LengthAwarePaginator
    {
        $sdq = SdqQuestionnaire::select('id', 'created_at', 'submitted_by_user_id', 'participant_id', 'type', 'intervention_id')->where('participant_id', $this->id);
        $scws = ScwsQuestionnaire::select('id', 'created_at', 'submitted_by_user_id', 'participant_id', 'type', 'intervention_id')->where('participant_id', $this->id);
        $feedback = ParticipantFeedback::select('id', 'created_at', 'submitted_by_user_id', 'participant_id', 'type', 'intervention_id')->where('participant_id', $this->id);
        $data = ResilienceQuestionnaire::select('id', 'created_at', 'submitted_by_user_id', 'participant_id', 'type', 'intervention_id')->where('participant_id', $this->id)
            ->union($sdq) // @phpstan-ignore argument.type
            ->union($scws) // @phpstan-ignore argument.type
            ->union($feedback) // @phpstan-ignore argument.type
            ->orderBy('created_at', 'DESC')
            ->paginate(config('portal.pagination.per_page'))
            ->fragment('questionnaires');

        return $data;
    }
}
