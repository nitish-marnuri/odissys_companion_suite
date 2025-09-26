<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScwsQuestionnairesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('scws_questionnaires', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('participant_id');

            for ($i = 1; $i <= 15; $i++) {
                $table->unsignedTinyInteger("answer_{$i}");
            }

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('scws_questionnaires');
    }
}
