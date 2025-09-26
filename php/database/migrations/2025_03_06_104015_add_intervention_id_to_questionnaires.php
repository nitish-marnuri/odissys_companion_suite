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
        Schema::table('resilience_questionnaires', function (Blueprint $table) {
            $table->integer('intervention_id')->default(1);
        });

        Schema::table('scws_questionnaires', function (Blueprint $table) {
            $table->integer('intervention_id')->default(1);
        });

        Schema::table('sdq_questionnaires', function (Blueprint $table) {
            $table->integer('intervention_id')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resilience_questionnaires', function (Blueprint $table) {
            $table->dropColumn('intervention_id');
        });

        Schema::table('scws_questionnaires', function (Blueprint $table) {
            $table->dropColumn('intervention_id');
        });

        Schema::table('sdq_questionnaires', function (Blueprint $table) {
            $table->dropColumn('intervention_id');
        });
    }
};
