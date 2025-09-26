<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('scws_questionnaires', function (Blueprint $table) {
            $table->boolean('completed')->default(true)->after('participant_id');

            for ($i = 1; $i <= 15; $i++) {
                $table->unsignedSmallInteger("answer_{$i}")->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('scws_questionnaires', function (Blueprint $table) {
            $table->dropColumn('completed');

            for ($i = 1; $i <= 15; $i++) {
                $table->unsignedSmallInteger("answer_{$i}")->default(0)->nullable(false)->change();
            }
        });
    }
};
