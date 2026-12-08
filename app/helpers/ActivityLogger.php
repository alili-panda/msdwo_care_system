<?php

namespace App\Helpers;

use App\Models\ActivityLog;

class ActivityLogger
{
    public static function log(
        string $name,
        string $role,
        string $action,
        string $description
    ): void {

        ActivityLog::create([
            'user_name' => $name,
            'user_role' => $role,
            'action' => $action,
            'description' => $description,
            'ip_address' => request()->ip(),
        ]);
    }
}
