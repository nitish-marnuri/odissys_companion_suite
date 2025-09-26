<?php

namespace App\Models;

use App\Models\User\Type;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $token
 * @property Type $type
 * @property string $email
 * @property string $forename
 * @property string $surname
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon $expires_at
 */
class RegistrationInvite extends Model
{
    use HasFactory;

    protected $casts = [
        'type' => Type::class,
    ];

    public function getRouteKeyName(): string
    {
        return 'token';
    }

    public function hasExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    public function scopeActive($query)
    {
        return $query->where(
            'created_at',
            '>',
            now()->subHours(config('portal.registration_expiry_hours')),
        );
    }

    public function getExpiresAtAttribute(): Carbon
    {
        return $this->created_at->addHours(config('portal.registration_expiry_hours'));
    }

    public function link(): string
    {
        return route('register', $this->token);
    }
}
