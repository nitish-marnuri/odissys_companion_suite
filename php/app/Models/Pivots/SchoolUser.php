<?php

namespace App\Models\Pivots;

use App\Models\School;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property int $id
 * @property int $school_id
 * @property int $user_id
 * @property bool $is_gatekeeper
 * @property bool $is_dsl
 */
class SchoolUser extends Pivot
{
    protected $table = 'school_user'; // explicitly define table

    protected $fillable = [
        'school_id',
        'user_id',
        'is_gatekeeper',
        'is_dsl',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
