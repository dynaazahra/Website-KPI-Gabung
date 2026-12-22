<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_targets', function (Blueprint $table) {
            $table->id();

            $table->year('tahun');
            $table->string('semester', 20);

            $table->decimal('target_nilai', 5, 2);

            $table->timestamps();

            // Satu target untuk setiap tahun dan semester.
            $table->unique(['tahun', 'semester']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_targets');
    }
};
