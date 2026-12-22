<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_assessment_details_unit', function (Blueprint $table) {
            $table->id();
            
            // Gunakan nama constraint pendek 'fk_kpi_det_unit_assess'
            $table->foreignId('kpi_assessment_unit_id')
                ->constrained('kpi_assessments_unit', 'id', 'fk_kpi_det_unit_assess') // Pakai 's'
                ->cascadeOnDelete();
                
            // Gunakan nama constraint pendek 'fk_kpi_det_unit_crit'
            $table->foreignId('kpi_assessment_criterion_unit_id')
                ->constrained('kpi_assessment_criteria_unit', 'id', 'fk_kpi_det_unit_crit')
                ->cascadeOnDelete();
                
            $table->string('status')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_assessment_details_unit');
    }
};