<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
    $table->id();

    $table->string('user_name');
    $table->string('user_role');
    $table->string('action');
    $table->text('description');

    $table->string('subject_type')->nullable();
    $table->unsignedBigInteger('subject_id')->nullable();

    $table->string('ip_address')->nullable();

    $table->timestamps();
    });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};



Schema::create('activity_logs', function (Blueprint $table) {
    $table->id();

    $table->string('user_name');
    $table->string('user_role');
    $table->string('action');
    $table->text('description');

    $table->string('subject_type')->nullable();
    $table->unsignedBigInteger('subject_id')->nullable();

    $table->string('ip_address')->nullable();

    $table->timestamps();
});
