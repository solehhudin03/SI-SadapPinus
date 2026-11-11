<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('bkph')->default('Banjaran');
            $t->string('rph')->nullable();
            $t->string('wilayah')->nullable();
        });
        Schema::table('tapping_plots', function (Blueprint $t) {
            $t->string('bkph')->default('Banjaran');
            $t->string('wilayah')->default('Wilayah 1');
        });
        Schema::table('production_targets', function (Blueprint $t) {
            $t->string('rph')->default('Cibeet');
            $t->string('bkph')->default('Banjaran');
        });
        Schema::table('rubber_movements', function (Blueprint $t) {
            $t->string('rph')->default('Cibeet');
            $t->string('bkph')->default('Banjaran');
        });
        Schema::table('monitoring_notes', function (Blueprint $t) {
            $t->string('rph')->default('Cibeet');
            $t->string('bkph')->default('Banjaran');
        });
    }

    public function down(): void
    {
        Schema::table('monitoring_notes', fn (Blueprint $t) => $t->dropColumn(['rph', 'bkph']));
        Schema::table('rubber_movements', fn (Blueprint $t) => $t->dropColumn(['rph', 'bkph']));
        Schema::table('production_targets', fn (Blueprint $t) => $t->dropColumn(['rph', 'bkph']));
        Schema::table('tapping_plots', fn (Blueprint $t) => $t->dropColumn(['bkph', 'wilayah']));
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['bkph', 'rph', 'wilayah']));
    }
};
