<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Note extends Model
{
    use HasFactory;

    public function scopeStaff(Builder $query): Builder
    {
        return $query->where('staff', true);
    }

    public function scopePractitioner(Builder $query): Builder
    {
        return $query->where('staff', false);
    }

    public function history(): HasMany
    {
        return $this->hasMany(NoteHistory::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function isEdited(): bool
    {
        return $this->history->count() > 1;
    }

    public function createdLast7Days(): Collection
    {
        return $this->where('created_at', '>=', now()->subDays(7))->latest()->get();
    }
}
