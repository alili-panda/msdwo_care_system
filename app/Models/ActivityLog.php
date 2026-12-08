<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $fillable = [
        'user_name',
        'user_role',
        'action',
        'description',
        'subject_type',
        'subject_id',
        'ip_address',
    ];
}
