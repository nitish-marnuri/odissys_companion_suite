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
        Schema::table('scws_questionnaires', function (Blueprint $table) {
            $table->string('type')->default('scws')->after('submitted_by_user_id');
        });

        Schema::table('sdq_questionnaires', function (Blueprint $table) {
            $table->string('type')->default('sdq')->after('submitted_by_user_id');
        });

        Schema::table('resilience_questionnaires', function (Blueprint $table) {
            $table->string('type')->default('nmrq')->after('submitted_by_user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('scws_questionnaires', function (Blueprint $table) {
            $table->dropColumn('type');
        });

        Schema::table('sdq_questionnaires', function (Blueprint $table) {
            $table->dropColumn('type');
        });

        Schema::table('resilience_questionnaires', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
