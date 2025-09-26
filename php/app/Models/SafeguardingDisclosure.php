<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * @property int $id
 * @property int $participant_id
 * @property string $tell_me_more
 * @property string $when_happened
 * @property string $where_happened
 * @property string $involved_person
 * @property string $witnessed
 * @property string $feel_safe
 * @property int $created_by_user_id
 */
class SafeguardingDisclosure extends Model
{
    use HasFactory;

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function completedLast30Days(): Collection
    {
        return $this->where('created_at', '>=', now()->subDays(30))->latest()->get();
    }

    public function allDisclosures(): LengthAwarePaginator
    {
        return $this->latest()->paginate(config('app.pagination.default'));
    }

    public function link(): string
    {
        return route('participants.safeguarding-disclosures.show', [$this->participant, $this]);
    }
}
