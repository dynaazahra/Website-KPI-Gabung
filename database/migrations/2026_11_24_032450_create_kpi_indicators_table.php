<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_indicators', function (Blueprint $table) {
            $table->id();

            $table->string('kode_area');
            $table->string('nama_indikator');
            $table->string('kode_sub_area');
            $table->string('nama_sub_area');

            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('aktif')->default(true);

            $table->timestamps();

            $table->unique('kode_area');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_indicators');
    }
};
