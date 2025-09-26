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
        Schema::create('participant_feedback', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('participant_id');
            $table->unsignedBigInteger('intervention_id');
            $table->unsignedBigInteger('submitted_by_user_id');
            $table->string('type')->default('feedback');
            $table->string('age_group');
            $table->string('gender');
            $table->integer('answer_1');
            $table->integer('answer_2');
            $table->integer('answer_3');
            $table->text('like_most');
            $table->text('like_least');
            $table->integer('recommendation_rating');
            $table->integer('intervention_rating');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participant_feedback');
    }
};
