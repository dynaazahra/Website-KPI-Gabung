<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_assessment_criteria_unit', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kpi_sub_area_id')
                ->constrained('kpi_sub_areas')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('level');

            $table->string('indikator')->nullable();

            $table->text('uraian');

            $table->text('target')->nullable();

            $table->unsignedInteger('urutan')->default(0);

            $table->timestamps();

            $table->unique(
                ['kpi_sub_area_id', 'level'],
                'kpi_criteria_subarea_level_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_assessment_criteria_unit');
    }
};