<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel master khusus Sub Area KPI
        Schema::create('kpi_sub_areas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sub_area');
            $table->string('kode_sub_area')->nullable();
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });

        // Tabel dokumen lampiran KPI setiap unit
        Schema::create('kpi_attachments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('unit_id')
                ->constrained('units')
                ->cascadeOnDelete();

            $table->foreignId('kpi_sub_area_id')
                ->constrained('kpi_sub_areas')
                ->cascadeOnDelete();

            $table->string('file_path')->nullable();

            $table->enum('status_verifikasi', [
                'menunggu',
                'sesuai',
                'tidak_sesuai',
            ])->default('menunggu');

            $table->text('catatan_admin')->nullable();

            $table->timestamps();

            $table->unique(['unit_id', 'kpi_sub_area_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_attachments');
        Schema::dropIfExists('kpi_sub_areas');
    }
};