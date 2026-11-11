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
            $table->string('bpkh')->nullable()->after('work_area');
            $table->string('rph')->nullable()->after('bpkh');
        });

        Schema::table('tapping_plots', function (Blueprint $table) {
            $table->string('bpkh')->default('BKPH Banjaran')->after('rph');
        });

        Schema::table('rubber_movements', function (Blueprint $table) {
            $table->string('bpkh')->nullable()->after('user_id');
            $table->string('rph')->nullable()->after('bpkh');
        });

        Schema::table('monitoring_notes', function (Blueprint $table) {
            $table->string('bpkh')->nullable()->after('user_id');
            $table->string('rph')->nullable()->after('bpkh');
        });

        DB::table('users')->whereNull('bpkh')->update(['bpkh' => 'BKPH Banjaran']);
        DB::table('users')->where('role', 'Admin KPH')->update(['role' => 'mandor', 'work_area' => 'BKPH Banjaran']);
        DB::table('users')->where('role', 'Pimpinan')->update(['role' => 'asper_bpkh', 'work_area' => 'BKPH Banjaran']);
        DB::table('users')->where('role', 'Mandor Sadap')->update(['role' => 'admin_rph', 'work_area' => 'RPH Cibeet', 'rph' => 'Cibeet']);
        DB::table('users')->where('role', 'Penyadap')->update(['role' => 'admin_rph', 'work_area' => 'RPH Cibeet', 'rph' => 'Cibeet']);

        DB::table('tapping_plots')->update(['bpkh' => 'BKPH Banjaran']);

        DB::table('rubber_movements')->update([
            'bpkh' => 'BKPH Banjaran',
            'rph' => 'Cibeet',
        ]);
        DB::table('monitoring_notes')->update([
            'bpkh' => 'BKPH Banjaran',
            'rph' => 'Cibeet',
        ]);
    }

    public function down(): void
    {
        Schema::table('monitoring_notes', function (Blueprint $table) {
            $table->dropColumn(['bpkh', 'rph']);
        });
        Schema::table('rubber_movements', function (Blueprint $table) {
            $table->dropColumn(['bpkh', 'rph']);
        });
        Schema::table('tapping_plots', function (Blueprint $table) {
            $table->dropColumn('bpkh');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['bpkh', 'rph']);
        });
    }
};
