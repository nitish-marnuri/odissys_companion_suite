<?php

namespace App\Models;

use App\Models\Pivots\SchoolUser;
use App\Models\School\Medium;
use App\Models\School\Sector;
use App\Models\School\Status;
use App\Models\School\Type as SchoolType;
use App\Models\User\Type;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Kyslik\ColumnSortable\Sortable;

/**
 * @property int $id
 * @property string $name
 * @property string $sector
 * @property string $type
 * @property string $medium
 * @property string $status
 * @property string $email
 * @property bool $aln
 * @property bool $subscribed
 * @property string $local_authority
 * @property string $religious_charter
 * @property string $website
 * @property string $telephone
 * @property bool $subscribed
 * @property Collection<Participant> $participants
 */
class School extends Model
{
    use HasFactory;
    use Sortable;

    protected $casts = [
        'sector' => Sector::class,
        'type' => SchoolType::class,
        'medium' => Medium::class,
        'status' => Status::class,
        'aln' => 'bool',
    ];

    public $sortable = [
        'name',
        'address',
        'subscribed',
        'created_at',
    ];

    protected $fillable = [
        'name',
        'emails',
        'address',
        'postcode',
        'sector',
        'type',
        'medium',
        'aln',
        'local_authority',
        'website',
        'telephone',
        'religious_charter',
        'subscribed',
        'logo',
        'status',
        'school_number',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', Status::Active);
    }

    /**
     * @return HasMany<TermReport>
     */
    public function reports(): HasMany
    {
        return $this->hasMany(TermReport::class);
    }

    /**
     * @return HasMany<Participant>
     */
    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }

    /**
     * @return HasMany<Participant>
     */
    public function activeParticipants(): HasMany
    {
        return $this->participants()->active();
    }

    /**
     * @return \Illuminate\Support\Collection<int>
     */
    public function activeParticipantIds(): \Illuminate\Support\Collection
    {
        return $this->activeParticipants()->pluck('id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->using(SchoolUser::class)->withPivot('is_dsl');
    }

    public function gatekeeper(): BelongsToMany
    {
        return $this->users()->where('is_gatekeeper', true);
    }

    public function dsls(): BelongsToMany
    {
        return $this->users()->where('is_dsl', true);
    }

    public function nonDsls(): BelongsToMany
    {
        return $this->users()->where('is_dsl', false);
    }

    public function staff(): BelongsToMany
    {
        return $this->users()->where('type', Type::Staff);
    }

    public function activeCount(): int
    {
        return $this->where('status', School\Status::Active)->count();
    }

    public function subscribedCount(): int
    {
        return $this->where('subscribed', true)->count();
    }

    public function createdLast30Days(): int
    {
        return $this->where('created_at', '>=', now()->subDays(30))->where('status', '!=', School\Status::Dormant)->latest()->count();
    }

    public function initials(): string
    {
        $parts = array_filter(explode(' ', $this->name));
        $initials = array_map(fn ($part) => $part[0], $parts);

        return substr(strtoupper(implode('', $initials)), 0, 2);
    }

    /**
     * @return array<int, string>
     */
    public function splitEmails(): array
    {
        return explode(',', $this->emails);
    }

    public function mailTo(): string
    {
        return implode(';', $this->splitEmails());
    }

    public function websiteUrl(): ?string
    {
        if (empty($this->website)) {
            return null;
        }

        if (strpos($this->website, 'http://') === false) {
            return 'http://'.$this->website;
        }

        return $this->website;
    }

    /**
     * @return array<int, string>
     */
    public function splitAddress(): array
    {
        return explode(',', $this->address);
    }
}
