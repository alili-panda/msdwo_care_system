<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('activity_logs', 'user_name')) {
                $table->string('user_name')->nullable();
            }

            if (!Schema::hasColumn('activity_logs', 'user_role')) {
                $table->string('user_role')->nullable();
            }

            if (!Schema::hasColumn('activity_logs', 'action')) {
                $table->string('action')->nullable();
            }

            if (!Schema::hasColumn('activity_logs', 'description')) {
                $table->text('description')->nullable();
            }

            if (!Schema::hasColumn('activity_logs', 'ip_address')) {
                $table->string('ip_address')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropColumn([
                'user_name',
                'user_role',
                'action',
                'description',
                'ip_address',
            ]);
        });
    }
};
