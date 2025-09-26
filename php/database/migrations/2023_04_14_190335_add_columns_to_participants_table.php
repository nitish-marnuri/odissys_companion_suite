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
            $table->date('dob')->nullable();

            // ACE's checklist

            foreach ($this->aceColumns() as $column) {
                $table->enum($column, ['yes', 'no', 'unknown'])
                    ->default('unknown');
            }

            $table->text('ace_notes')->nullable();

            // Behaviours

            foreach ($this->behaviourColumns() as $column) {
                $table->boolean($column)->default(false);
            }

            // Vulnerabilities

            foreach ($this->vulnColumns() as $column) {
                $table->boolean($column)->default(false);
            }

            $table->text('vuln_notes')->nullable();

            // Outcomes

            foreach ($this->outcomeColumns() as $column) {
                $table->boolean($column)->default(false);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn(array_merge(
                [
                    'dob',
                    'ace_notes',
                    'vuln_notes',
                ],
                $this->aceColumns(),
                $this->behaviourColumns(),
                $this->vulnColumns(),
                $this->outcomeColumns(),
            ));
        });
    }

    private function aceColumns(): array
    {
        return array_map(fn ($col) => "ace_{$col}", [
            'pha',
            'ema',
            'sea',
            'phn',
            'emn',
            'hmi',
            'inr',
            'hsm',
            'hda',
            'paa',
        ]);
    }

    private function behaviourColumns(): array
    {
        return array_map(fn ($col) => "behaviour_{$col}", [
            'asb',
            'truanting',
            'risk_taking',
            'exclusion',
            'defiance',
            'bullying',
            'anger',
            'peer_concerns',
        ]);
    }

    private function vulnColumns(): array
    {
        return array_map(fn ($col) => "vuln_{$col}", [
            'lse',
            'lic',
            'por',
            'lsb',
            'hia',
            'nef',
            'bul',
            'seh',
            'his',
            'ber',
            'pec',
        ]);
    }

    private function outcomeColumns(): array
    {
        return array_map(fn ($col) => "outcome_{$col}", [
            'behaviour',
            'attitude',
            'attendance',
            'self_esteem',
            'confidence',
            'positivity',
        ]);
    }
};
