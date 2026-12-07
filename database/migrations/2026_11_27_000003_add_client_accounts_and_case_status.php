<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('must_change_password')->default(false);
            $table->timestamp('temporary_password_expires_at')->nullable();
        });
        Schema::table('vawc_intakes', function (Blueprint $table) {
            $table->foreignId('client_user_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('status', 30)->default('pending');
            $table->text('client_status_note')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('vawc_intakes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('client_user_id');
            $table->dropColumn(['status', 'client_status_note']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['must_change_password', 'temporary_password_expires_at']);
        });
    }
};
