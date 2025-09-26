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
        Schema::table('participants', function (Blueprint $table) {
            $table->text('behaviour_notes')->nullable()->after('behaviour_peer_concerns');
            $table->text('outcome_notes')->after('outcome_positivity')->nullable();
            $table->text('sensitive_areas')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn([
                'behaviour_notes',
                'outcome_notes',
                'sensitive_areas',
            ]);
        });
    }
};
