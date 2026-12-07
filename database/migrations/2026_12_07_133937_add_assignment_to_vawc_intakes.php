<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('vawc_intakes', function (Blueprint $table) {
            $table->foreignId('assigned_worker_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('assignment_date')->nullable();
            $table->text('assignment_notes')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vawc_intakes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('assigned_worker_id');
            $table->dropColumn(['assignment_date', 'assignment_notes']);
        });
    }
};
