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
        Schema::create('safeguarding_disclosures', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('participant_id');
            $table->text('tell_me_more');
            $table->text('when_happened');
            $table->text('where_happened');
            $table->text('involved_person');
            $table->text('witnessed');
            $table->text('feel_safe');
            $table->unsignedBigInteger('created_by_user_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('safeguarding_disclosures');
    }
};
