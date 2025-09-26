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
        Schema::create('term_report_participants', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->unsignedBigInteger('term_report_id');
            $table->unsignedBigInteger('participant_id');
            $table->text('focus')->nullable();
            $table->text('summary')->nullable();
            $table->text('recommendation')->nullable();
            $table->integer('session_count');
            $table->integer('impact_rating')->nullable();
            $table->integer('engagement_rating')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('term_report_participants');
    }
};
