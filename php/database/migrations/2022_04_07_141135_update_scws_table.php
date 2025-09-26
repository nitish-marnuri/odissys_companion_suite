<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateScwsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('scws_questionnaires', function (Blueprint $table) {
            $table->unsignedBigInteger('school_id')->default(0)->after('id');
            $table->unsignedBigInteger('submitted_by_user_id')->default(0)->after('answer_15');
            $table->text('comments')->nullable()->after('submitted_by_user_id');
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
            $table->dropColumn('school_id');
            $table->dropColumn('submitted_by_user_id');
            $table->dropColumn('comments');
        });
    }
}
