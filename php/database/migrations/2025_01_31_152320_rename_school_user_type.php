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
        Schema::table('registration_invites', function (Blueprint $table) {
            $table->string('type')->change();
        });

        DB::table('users')
            ->where('type', 'school')
            ->update(['type' => 'staff']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('registration_invites', function (Blueprint $table) {
            $table->string('type')->change();
        });

        DB::table('users')
            ->where('type', 'staff')
            ->update(['type' => 'school']);
    }
};
