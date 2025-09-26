<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property User $user
 * @property string $token
 * @property Carbon $created_at
 * @property ?Carbon $used_at
 * @property Carbon $expires_at
 * @property bool $has_expired
 */
class PasswordReset extends Model
{
    public const UPDATED_AT = null;

    protected $hidden = [
        'token',
    ];

    protected $casts = [
        'expired_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getExpiresAtAttribute(): Carbon
    {
        return $this->created_at->addMinutes(config('auth.passwords.users.expire'));
    }

    public function getIsExpiredAttribute(): bool
    {
        return now()->isAfter($this->expires_at);
    }

    public function getIsUsedAttribute(): bool
    {
        return isset($this->used_at);
    }

    public function getIsValidAttribute(): bool
    {
        return ! $this->is_expired && ! $this->is_used;
    }

    public function link(): string
    {
        return route('password.reset', $this->token);
    }
}
