<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'bkph')) {
            Schema::table('users', fn (Blueprint $t) => $t->string('bkph')->default('Banjaran'));
        }
        if (! Schema::hasColumn('tapping_plots', 'bkph')) {
            Schema::table('tapping_plots', fn (Blueprint $t) => $t->string('bkph')->default('Banjaran'));
        }
        if (! Schema::hasColumn('tapping_plots', 'wilayah')) {
            Schema::table('tapping_plots', fn (Blueprint $t) => $t->string('wilayah')->default('Wilayah 1'));
        }
        if (! Schema::hasColumn('production_targets', 'rph')) {
            Schema::table('production_targets', fn (Blueprint $t) => $t->string('rph')->default('Cibeet'));
        }
        if (! Schema::hasColumn('production_targets', 'bkph')) {
            Schema::table('production_targets', fn (Blueprint $t) => $t->string('bkph')->default('Banjaran'));
        }
        if (! Schema::hasColumn('rubber_movements', 'rph')) {
            Schema::table('rubber_movements', fn (Blueprint $t) => $t->string('rph')->default('Cibeet'));
        }
        if (! Schema::hasColumn('rubber_movements', 'bkph')) {
            Schema::table('rubber_movements', fn (Blueprint $t) => $t->string('bkph')->default('Banjaran'));
        }
        if (! Schema::hasColumn('monitoring_notes', 'rph')) {
            Schema::table('monitoring_notes', fn (Blueprint $t) => $t->string('rph')->default('Cibeet'));
        }
        if (! Schema::hasColumn('monitoring_notes', 'bkph')) {
            Schema::table('monitoring_notes', fn (Blueprint $t) => $t->string('bkph')->default('Banjaran'));
        }
    }

    public function down(): void
    {
        // Non-destructive: some scope columns may already exist in production.
    }
};
