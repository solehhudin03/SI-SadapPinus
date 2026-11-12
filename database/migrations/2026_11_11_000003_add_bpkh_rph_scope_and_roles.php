<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The production database may already contain some columns from an
        // earlier partial/manual schema update. Add only columns that are missing.
        if (! Schema::hasColumn('users', 'bpkh')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('bpkh')->nullable()->after('work_area');
            });
        }
        if (! Schema::hasColumn('users', 'rph')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('rph')->nullable()->after('bpkh');
            });
        }

        if (! Schema::hasColumn('tapping_plots', 'bpkh')) {
            Schema::table('tapping_plots', function (Blueprint $table) {
                $table->string('bpkh')->default('BKPH Banjaran')->after('rph');
            });
        }

        foreach (['rubber_movements', 'monitoring_notes'] as $tableName) {
            if (! Schema::hasColumn($tableName, 'bpkh')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->string('bpkh')->nullable()->after('user_id');
                });
            }
            if (! Schema::hasColumn($tableName, 'rph')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->string('rph')->nullable()->after('bpkh');
                });
            }
        }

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
        // Keep this migration non-destructive: production may have had these
        // columns before this migration was recorded.
    }
};
