
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Buat index khusus untuk unit_id
        // agar foreign key unit_id tetap aman.
        Schema::table('kpi_attachments', function (Blueprint $table) {
            $table->index('unit_id', 'kpi_attachments_unit_id_index');
        });

        // 2. Tambahkan relasi ke kriteria KPI.
        Schema::table('kpi_attachments', function (Blueprint $table) {
            $table->dropUnique(
                'kpi_attachments_unit_id_kpi_sub_area_id_unique'
            );

            $table->foreignId('kpi_assessment_criterion_unit_id')
                ->nullable()
                ->after('kpi_sub_area_id')
                ->constrained('kpi_assessment_criteria_unit')
                ->cascadeOnDelete();

            // Satu unit hanya boleh memiliki satu file
            // untuk setiap level/kriteria KPI.
            $table->unique(
                ['unit_id', 'kpi_assessment_criterion_unit_id'],
                'kpi_attachment_unit_criterion_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('kpi_attachments', function (Blueprint $table) {
            $table->dropUnique(
                'kpi_attachment_unit_criterion_unique'
            );

            $table->dropForeign(
                ['kpi_assessment_criterion_unit_id']
            );

            $table->dropColumn(
                'kpi_assessment_criterion_unit_id'
            );

            $table->unique(
                ['unit_id', 'kpi_sub_area_id'],
                'kpi_attachments_unit_id_kpi_sub_area_id_unique'
            );
        });

        Schema::table('kpi_attachments', function (Blueprint $table) {
            $table->dropIndex('kpi_attachments_unit_id_index');
        });
    }
};