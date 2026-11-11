<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('production_targets', function (Blueprint $table) {
            $table->dropUnique('production_targets_year_month_unique');
            $table->unique(['year', 'month', 'bkph', 'rph'], 'production_targets_scope_unique');
        });

        Schema::table('tapping_plots', function (Blueprint $table) {
            $table->dropUnique('tapping_plots_plot_code_unique');
            $table->unique(['bkph', 'rph', 'plot_code'], 'tapping_plots_scope_code_unique');
        });

        Schema::table('tap_records', function (Blueprint $table) {
            $table->unique(['plot_id', 'tapped_at', 'period'], 'tap_records_plot_date_period_unique');
        });

        Schema::table('quare_schedules', function (Blueprint $table) {
            $table->unique(['plot_id', 'scheduled_at', 'cycle'], 'quare_plot_date_cycle_unique');
        });
    }

    public function down(): void
    {
        Schema::table('quare_schedules', fn (Blueprint $table) => $table->dropUnique('quare_plot_date_cycle_unique'));
        Schema::table('tap_records', fn (Blueprint $table) => $table->dropUnique('tap_records_plot_date_period_unique'));
        Schema::table('tapping_plots', function (Blueprint $table) {
            $table->dropUnique('tapping_plots_scope_code_unique');
            $table->unique('plot_code');
        });
        Schema::table('production_targets', function (Blueprint $table) {
            $table->dropUnique('production_targets_scope_unique');
            $table->unique(['year', 'month']);
        });
    }
};
