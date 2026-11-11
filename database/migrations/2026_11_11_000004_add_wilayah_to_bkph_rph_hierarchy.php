<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('wilayah')->nullable()->after('rph');
        });

        Schema::table('tapping_plots', function (Blueprint $table) {
            $table->string('wilayah')->nullable()->after('rph');
        });

        Schema::table('rubber_movements', function (Blueprint $table) {
            $table->string('wilayah')->nullable()->after('rph');
        });

        Schema::table('monitoring_notes', function (Blueprint $table) {
            $table->string('wilayah')->nullable()->after('rph');
        });

        DB::table('users')->where('role', 'admin_rph')->update(['role' => 'admin_wilayah']);
        DB::table('users')->where('role', 'mandor')->whereNull('rph')->update(['rph' => 'RPH Utara']);
        DB::table('users')->where('role', 'admin_wilayah')->whereNull('wilayah')->update(['wilayah' => 'Wilayah 1']);

        DB::table('tapping_plots')->where('rph', 'Cibeet')->update([
            'rph' => 'RPH Utara',
            'wilayah' => 'Wilayah 1',
        ]);
        DB::table('tapping_plots')->whereNull('wilayah')->update(['wilayah' => 'Wilayah 1']);

        DB::table('rubber_movements')->whereNull('wilayah')->update(['wilayah' => 'Wilayah 1']);
        DB::table('monitoring_notes')->whereNull('wilayah')->update(['wilayah' => 'Wilayah 1']);
    }

    public function down(): void
    {
        Schema::table('monitoring_notes', fn (Blueprint $table) => $table->dropColumn('wilayah'));
        Schema::table('rubber_movements', fn (Blueprint $table) => $table->dropColumn('wilayah'));
        Schema::table('tapping_plots', fn (Blueprint $table) => $table->dropColumn('wilayah'));
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('wilayah'));
    }
};
