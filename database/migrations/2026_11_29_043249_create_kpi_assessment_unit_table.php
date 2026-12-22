<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_assessments_unit', function (Blueprint $table) {
            $table->id();

            $table->foreignId('unit_id')
                ->constrained('units')
                ->cascadeOnDelete();

            $table->foreignId('kpi_sub_area_id')
                ->constrained('kpi_sub_areas')
                ->cascadeOnDelete();

            $table->text('catatan')->nullable();

            $table->string('pic')->nullable();

            $table->decimal('nilai_sub_area', 5, 2)
                ->default(0);

            $table->decimal('score_ml', 5, 2)
                ->default(0);

            $table->timestamps();

            $table->unique(
                ['unit_id', 'kpi_sub_area_id'],
                'kpi_assessment_unit_subarea_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_assessments_unit');
    }
};