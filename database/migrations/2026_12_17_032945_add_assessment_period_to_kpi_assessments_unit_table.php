<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Database lokal yang kolomnya sudah dibuat manual tetap bisa menjalankan migration ini.
        if (!Schema::hasColumn('kpi_assessments_unit', 'assessment_period_id')) {
            Schema::table('kpi_assessments_unit', function (Blueprint $table) {
                $table->foreignId('assessment_period_id')
                    ->nullable()
                    ->after('unit_id')
                    ->constrained('assessment_periods')
                    ->restrictOnDelete();
            });
        }

        // Penilaian lama yang belum memiliki periode masuk ke arsip.
        DB::table('kpi_assessments_unit')
            ->whereNull('assessment_period_id')
            ->update([
                'assessment_period_id' => DB::table('assessment_periods')
                    ->where('kode', 'ARSIP-SEBELUM-TRIWULAN')
                    ->value('id'),
            ]);

        Schema::table('kpi_assessments_unit', function (Blueprint $table) {
            // Indeks pengganti agar foreign key unit_id tetap aman.
            $table->index(
                'unit_id',
                'kpi_assessments_unit_unit_id_index'
            );
        });

        Schema::table('kpi_assessments_unit', function (Blueprint $table) {
            // Hapus unique index lama.
            $table->dropUnique(
                'kpi_assessment_unit_subarea_unique'
            );

            // Unique index baru berdasarkan periode.
            $table->unique(
                ['unit_id', 'kpi_sub_area_id', 'assessment_period_id'],
                'kpi_assessment_unit_subarea_period_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('kpi_assessments_unit', function (Blueprint $table) {
            $table->dropUnique(
                'kpi_assessment_unit_subarea_period_unique'
            );

            $table->unique(
                ['unit_id', 'kpi_sub_area_id'],
                'kpi_assessment_unit_subarea_unique'
            );

            $table->dropIndex(
                'kpi_assessments_unit_unit_id_index'
            );
        });
    }
};
