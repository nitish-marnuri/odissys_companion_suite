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
        Schema::create('resilience_questionnaires', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->unsignedBigInteger('participant_id');
            $table->unsignedBigInteger('submitted_by_user_id');

            $table->unsignedSmallInteger('score')->default(0);
            $table->unsignedSmallInteger('answer_1');
            $table->unsignedSmallInteger('answer_2');
            $table->unsignedSmallInteger('answer_3');
            $table->unsignedSmallInteger('answer_4');
            $table->unsignedSmallInteger('answer_5');
            $table->unsignedSmallInteger('answer_6');
            $table->unsignedSmallInteger('answer_7');
            $table->unsignedSmallInteger('answer_8');
            $table->unsignedSmallInteger('answer_9');
            $table->unsignedSmallInteger('answer_10');
            $table->unsignedSmallInteger('answer_11');
            $table->unsignedSmallInteger('answer_12');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resilience_questionnaires');
    }
};
