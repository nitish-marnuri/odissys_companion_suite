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
        Schema::table('schools', function (Blueprint $table) {
            $table->string('sector')->nullable();
            $table->string('type')->nullable();
            $table->string('medium')->nullable();
            $table->boolean('aln')->default(false);
            $table->string('local_authority')->nullable();
            $table->string('website')->nullable();
            $table->string('telephone')->nullable();
            $table->string('religious_charter')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn('sector');
            $table->dropColumn('type');
            $table->dropColumn('medium');
            $table->dropColumn('aln');
            $table->dropColumn('local_authority');
            $table->dropColumn('website');
            $table->dropColumn('telephone');
            $table->dropColumn('religious_charter');
        });
    }
};
