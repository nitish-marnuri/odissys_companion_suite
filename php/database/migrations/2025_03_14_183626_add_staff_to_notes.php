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
        Schema::table('notes', function (Blueprint $table) {
            $table->boolean('staff')->default(false);
        });

        Schema::table('note_history', function (Blueprint $table) {
            $table->boolean('staff')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->dropColumn('staff');
        });

        Schema::table('note_history', function (Blueprint $table) {
            $table->dropColumn('staff');
        });
    }
};
