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
        Schema::create('sdq_questionnaires', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('participant_id');

            for ($i = 1; $i <= 32; $i++) {
                $column = $table->unsignedSmallInteger("answer_{$i}");

                if ($i > 26) {
                    $column->nullable();
                }
            }

            $table->unsignedBigInteger('submitted_by_user_id');
            $table->text('comments')->nullable();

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
        Schema::dropIfExists('sdq_questionnaires');
    }
};
