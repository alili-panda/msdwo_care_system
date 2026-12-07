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
        Schema::create('case_referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vawc_intake_id')->constrained()->restrictOnDelete();
            $table->string('receiving_agency');
            $table->date('referral_date');
            $table->string('status', 20)->default('pending')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_referrals');
    }
};
