<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_assessment_criteria', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kpi_assessment_detail_id')
                ->constrained('kpi_assessment_details')
                ->cascadeOnDelete();

            $table->foreignId('kpi_criterion_id')
                ->constrained('kpi_criteria')
                ->cascadeOnDelete();

            $table->boolean('nilai')->default(false);

            $table->timestamps();

            $table->unique(
                ['kpi_assessment_detail_id', 'kpi_criterion_id'],
                'kpi_assessment_criteria_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_assessment_criteria');
    }
};
