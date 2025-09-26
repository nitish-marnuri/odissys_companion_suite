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
        Schema::table('participant_feedback', function (Blueprint $table) {
            $table->integer('answer_3')->nullable()->change();
            $table->integer('answer_4')->nullable()->after('answer_3');
            $table->integer('answer_5')->nullable()->after('answer_4');
            $table->integer('answer_6')->nullable()->after('answer_5');
            $table->integer('answer_7')->nullable()->after('answer_6');
            $table->integer('answer_8')->nullable()->after('answer_7');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('participant_feedback', function (Blueprint $table) {
            $table->dropColumn('answer_4');
            $table->dropColumn('answer_5');
            $table->dropColumn('answer_6');
            $table->dropColumn('answer_7');
            $table->dropColumn('answer_8');
        });
    }
};
