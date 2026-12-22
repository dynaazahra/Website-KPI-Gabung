<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_criteria', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kpi_indicator_id')
                ->constrained('kpi_indicators')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('level_number');
            $table->string('level_name');
            $table->text('level_description')->nullable();
            $table->text('criterion_text')->nullable();

            $table->timestamps();

            $table->unique(
                ['kpi_indicator_id', 'level_number'],
                'kpi_criteria_indicator_level_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_criteria');
    }
};
