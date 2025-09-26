<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Kyslik\ColumnSortable\Sortable;

/**
 * @property int $id
 * @property string $name
 * @property string $labels
 * @property string $description
 * @property string $logo
 * @property string $website
 */
class Intervention extends Model
{
    use HasFactory, Sortable;

    public $sortable = [
        'name',
        'created_at',
    ];

    public function initials(): string
    {
        $parts = array_filter(explode(' ', $this->name));
        $initials = array_map(fn ($part) => $part[0], $parts);

        return substr(strtoupper(implode('', $initials)), 0, 2);
    }
}
