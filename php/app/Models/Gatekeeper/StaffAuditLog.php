<?php

namespace App\Models\Gatekeeper;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffAuditLog extends Model
{
    use HasFactory;

    protected $table = 'staff_audit_logs';

    protected $fillable = [
        'school_id',
        'staff_user_id',
        'action',
        'performed_by_user_id',
        'notes',
    ];
}
