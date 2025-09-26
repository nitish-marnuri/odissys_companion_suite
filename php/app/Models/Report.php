<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property Carbon $period_from
 * @property Carbon $period_to
 */
class Report extends Model
{
    use HasFactory;

    protected $casts = [
        'period_from' => 'date',
        'period_to' => 'date',
    ];

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function getPeriodAttribute(): string
    {
        return $this->period_from->format('M Y').' - '.$this->period_to->format('M Y');
    }

    public function createdLast30Days(): Collection
    {
        return $this->where('created_at', '>=', now()->subDays(30))->latest()->get();
    }
}
