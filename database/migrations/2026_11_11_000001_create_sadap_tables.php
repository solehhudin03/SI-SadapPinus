<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tapping_plots', function (Blueprint $t) {
            $t->id();
            $t->string('plot_code')->unique();
            $t->string('name');
            $t->string('rph')->default('Cibeet');
            $t->unsignedInteger('tree_count')->default(0);
            $t->decimal('area_ha', 8, 2)->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('tap_records', function (Blueprint $t) {
            $t->id();
            $t->foreignId('plot_id')->constrained('tapping_plots')->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->date('tapped_at');
            $t->unsignedTinyInteger('period');
            $t->decimal('volume_kg', 10, 2);
            $t->string('notes', 500)->nullable();
            $t->timestamps();
            $t->index(['tapped_at', 'period']);
        });
        Schema::create('quare_schedules', function (Blueprint $t) {
            $t->id();
            $t->foreignId('plot_id')->constrained('tapping_plots')->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->date('scheduled_at');
            $t->unsignedTinyInteger('cycle')->default(1);
            $t->string('status')->default('scheduled');
            $t->timestamps();
        });
        Schema::create('rubber_movements', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->date('movement_date');
            $t->string('direction', 8);
            $t->string('description');
            $t->decimal('volume_kg', 10, 2);
            $t->timestamps();
        });
        Schema::create('monitoring_notes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->date('note_date');
            $t->string('position');
            $t->text('note');
            $t->string('signature')->nullable();
            $t->timestamps();
        });
        Schema::create('production_targets', function (Blueprint $t) {
            $t->id();
            $t->unsignedSmallInteger('year');
            $t->unsignedTinyInteger('month');
            $t->decimal('target_kg', 12, 2);
            $t->timestamps();
            $t->unique(['year', 'month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_targets');
        Schema::dropIfExists('monitoring_notes');
        Schema::dropIfExists('rubber_movements');
        Schema::dropIfExists('quare_schedules');
        Schema::dropIfExists('tap_records');
        Schema::dropIfExists('tapping_plots');
    }
};
