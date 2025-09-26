<?php

namespace App\Models;

use App\Models\User\Status;
use App\Models\User\Type;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Pagination\LengthAwarePaginator;
use Kyslik\ColumnSortable\Sortable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Pivots\SchoolUser;

/**
 * @property Type $type
 * @property Status $status
 * @property string $email
 * @property string $forename
 * @property string $surname
 * @property string $name
 * @property bool $super_admin
 * @property bool $is_admin
 * @property bool $is_practitioner
 * @property bool $is_school
 * @property Collection<School> $schools
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, Sortable;

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'type' => Type::class,
        'status' => Status::class,
        'super_admin' => 'boolean',
    ];

    protected $fillable = [
        'type',
        'status',
        'email',
        'forename',
        'surname',
        'password',
    ];

    public $sortable = [
        'forename',
        'surname',
        'type',
        'created_at',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', Status::Active);
    }

    /**
     * @return BelongsToMany<School>
     */
    public function schools(): BelongsToMany
    {
        return $this->belongsToMany(School::class);
    }

    public function schoolsWithPivot(): BelongsToMany
    {
        return $this->belongsToMany(School::class)
            ->using(SchoolUser::class)
            ->withPivot('school_id', 'is_gatekeeper', 'is_dsl'); 
    }

    /**
     * @return BelongsToMany<Intervention>
     */
    public function interventions(): BelongsToMany
    {
        return $this->belongsToMany(Intervention::class);
    }

    public function participants()
    {
        $schools = $this->schools->pluck('id')->toArray();

        return Participant::whereIn('school_id', $schools)->get();
    }

    public function scwsQuestionnaires(): HasMany
    {
        return $this->hasMany(ScwsQuestionnaire::class, 'submitted_by_user_id')
            ->orderBy('created_at', 'DESC');
    }

    public function resilienceQuestionnaires(): HasMany
    {
        return $this->hasMany(ResilienceQuestionnaire::class, 'submitted_by_user_id')
            ->orderBy('created_at', 'DESC');
    }

    public function sdqQuestionnaires(): HasMany
    {
        return $this->hasMany(SdqQuestionnaire::class, 'submitted_by_user_id')
            ->orderBy('created_at', 'DESC');
    }

    public function safeguardingDisclosures(): HasMany
    {
        return $this->hasMany(SafeguardingDisclosure::class, 'created_by_user_id')
            ->orderBy('created_at', 'DESC');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'created_by_user_id')
            ->orderBy('created_at', 'DESC');
    }

    public function termReports(): HasMany
    {
        return $this->hasMany(TermReport::class, 'submitted_by_user_id')
            ->orderBy('created_at', 'DESC');
    }

    public function feedback(): HasMany
    {
        return $this->hasMany(ParticipantFeedback::class, 'submitted_by_user_id')
            ->orderBy('created_at', 'DESC');
    }

    public function getNameAttribute(): string
    {
        return $this->forename.' '.$this->surname;
    }

    public function getIsAdminAttribute(): bool
    {
        return $this->type === Type::Admin;
    }

    public function getIsActiveAttribute(): bool
    {
        return $this->status === Status::Active;
    }

    // public function getIsSeniorPractitionerAttribute(): bool
    // {
    //     return $this->type === Type::SeniorPractitioner;
    // }

    public function getIsPractitionerAttribute(): bool
    {
        return $this->type === Type::Practitioner;
    }

    public function getIsStaffAttribute(): bool
    {
        return $this->type === Type::Staff;
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class, 'created_by_user_id')
            ->orderBy('created_at', 'DESC');
    }

    public function isAssignedToSchool(School|int $school): bool
    {
        if ($school instanceof School) {
            $school = $school->id;
        }

        return $this->schools()->where('schools.id', $school)->exists();
    }

    public function isAssignedToParticipant(Participant|int $participant): bool
    {
        if (is_int($participant)) {
            $participant = Participant::query()->findOrFail($participant);
        }

        return $this->isAssignedToSchool($participant->school_id);
    }

    public function initials(): string
    {
        return strtoupper($this->forename[0].$this->surname[0]);
    }

    public function createdLast30Days(): Collection
    {
        return $this->where('created_at', '>=', now()->subDays(30))->latest()->get();
    }

    public function allQuestionnaires(): LengthAwarePaginator
    {

        $sdq = SdqQuestionnaire::select('id', 'created_at', 'submitted_by_user_id', 'participant_id', 'type', 'intervention_id')->where('submitted_by_user_id', $this->id);
        $scws = ScwsQuestionnaire::select('id', 'created_at', 'submitted_by_user_id', 'participant_id', 'type', 'intervention_id')->where('submitted_by_user_id', $this->id);
        $data = ResilienceQuestionnaire::select('id', 'created_at', 'submitted_by_user_id', 'participant_id', 'type', 'intervention_id')->where('submitted_by_user_id', $this->id)
            ->union($sdq) // @phpstan-ignore argument.type
            ->union($scws) // @phpstan-ignore argument.type
            ->orderBy('created_at', 'DESC')
            ->paginate(config('portal.pagination.per_page'))
            ->fragment('questionnaires');

        return $data;
    }
}
