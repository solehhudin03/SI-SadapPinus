<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('production_targets', function (Blueprint $table) {
            $table->decimal('target_nps_kg', 12, 2)->default(0)->after('target_kg');
            $table->decimal('target_ro_kg', 12, 2)->default(0)->after('target_nps_kg');
        });

        DB::table('production_targets')->update([
            'target_nps_kg' => DB::raw('target_kg'),
            'target_ro_kg' => 0,
        ]);
    }

    public function down(): void
    {
        Schema::table('production_targets', function (Blueprint $table) {
            $table->dropColumn(['target_nps_kg', 'target_ro_kg']);
        });
    }
};
