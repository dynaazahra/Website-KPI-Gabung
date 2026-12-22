<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('kpi_assessment_details')) {
            Schema::create('kpi_assessment_details', function (Blueprint $table) {
                $table->id();
                $table->foreignId('kpi_assessment_id')
                    ->constrained('kpi_assessments')
                    ->cascadeOnDelete();
                $table->foreignId('kpi_indicator_id')
                    ->nullable()
                    ->constrained('kpi_indicators')
                    ->nullOnDelete();
                $table->decimal('target', 8, 2)->nullable();
                $table->decimal('realisasi', 8, 2)->nullable();
                $table->decimal('skor', 8, 2)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_assessment_details');
    }
};