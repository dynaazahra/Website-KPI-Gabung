<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Memeriksa apakah index sudah tersedia.
     */
    private function indexExists(string $table, string $index): bool
    {
        return count(DB::select(
            "SHOW INDEX FROM `{$table}` WHERE Key_name = ?",
            [$index]
        )) > 0;
    }

    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Pastikan tabel periode tersedia
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasTable('assessment_periods')) {
            Schema::create('assessment_periods', function (Blueprint $table) {
                $table->id();
                $table->string('kode')->unique();
                $table->string('nama_periode');

                $table->enum('jenis', ['arsip', 'triwulan'])
                    ->default('triwulan');

                $table->unsignedSmallInteger('tahun')->nullable();
                $table->unsignedTinyInteger('triwulan')->nullable();

                $table->date('tanggal_mulai')->nullable();
                $table->date('tanggal_selesai')->nullable();

                $table->enum('status', [
                    'arsip',
                    'persiapan',
                    'aktif',
                    'selesai',
                ])->default('persiapan');

                $table->timestamps();
            });
        }

        /*
        |--------------------------------------------------------------------------
        | 2. Pastikan periode arsip tersedia
        |--------------------------------------------------------------------------
        */

        $arsip = DB::table('assessment_periods')
            ->where('kode', 'ARSIP-SEBELUM-TRIWULAN')
            ->first();

        if (!$arsip) {
            $arsipId = DB::table('assessment_periods')->insertGetId([
                'kode' => 'ARSIP-SEBELUM-TRIWULAN',
                'nama_periode' => 'Arsip Sebelum Sistem Triwulan',
                'jenis' => 'arsip',
                'tahun' => null,
                'triwulan' => null,
                'tanggal_mulai' => null,
                'tanggal_selesai' => null,
                'status' => 'arsip',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $arsipId = $arsip->id;
        }

        /*
        |--------------------------------------------------------------------------
        | 3. Hubungkan dokumen ML dengan periode
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasColumn('criterion_submissions', 'assessment_period_id')) {
            Schema::table('criterion_submissions', function (Blueprint $table) {
                $table->foreignId('assessment_period_id')
                    ->nullable()
                    ->after('unit_id')
                    ->constrained('assessment_periods')
                    ->restrictOnDelete();
            });
        }

        // Hanya dokumen yang belum memiliki periode yang dimasukkan ke arsip.
        DB::table('criterion_submissions')
            ->whereNull('assessment_period_id')
            ->update([
                'assessment_period_id' => $arsipId,
            ]);

        // Buat index baru terlebih dahulu agar foreign key unit_id tetap aman.
        if (!$this->indexExists(
            'criterion_submissions',
            'submission_unit_criterion_period_unique'
        )) {
            Schema::table('criterion_submissions', function (Blueprint $table) {
                $table->unique(
                    ['unit_id', 'criterion_id', 'assessment_period_id'],
                    'submission_unit_criterion_period_unique'
                );
            });
        }

        // Setelah index baru tersedia, index lama boleh dihapus.
        if ($this->indexExists(
            'criterion_submissions',
            'submission_unit_criterion_unique'
        )) {
            Schema::table('criterion_submissions', function (Blueprint $table) {
                $table->dropUnique('submission_unit_criterion_unique');
            });
        }

        /*
        |--------------------------------------------------------------------------
        | 4. Hubungkan dokumen KPI dengan periode
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasColumn('kpi_attachments', 'assessment_period_id')) {
            Schema::table('kpi_attachments', function (Blueprint $table) {
                $table->foreignId('assessment_period_id')
                    ->nullable()
                    ->after('unit_id')
                    ->constrained('assessment_periods')
                    ->restrictOnDelete();
            });
        }

        // Dokumen KPI lama yang belum memiliki periode masuk ke arsip.
        DB::table('kpi_attachments')
            ->whereNull('assessment_period_id')
            ->update([
                'assessment_period_id' => $arsipId,
            ]);

        // Buat index baru sebelum menghapus index lama.
        if (!$this->indexExists(
            'kpi_attachments',
            'kpi_attachment_unit_criterion_period_unique'
        )) {
            Schema::table('kpi_attachments', function (Blueprint $table) {
                $table->unique(
                    [
                        'unit_id',
                        'kpi_assessment_criterion_unit_id',
                        'assessment_period_id',
                    ],
                    'kpi_attachment_unit_criterion_period_unique'
                );
            });
        }

        if ($this->indexExists(
            'kpi_attachments',
            'kpi_attachment_unit_criterion_unique'
        )) {
            Schema::table('kpi_attachments', function (Blueprint $table) {
                $table->dropUnique('kpi_attachment_unit_criterion_unique');
            });
        }
    }

    public function down(): void
    {
        /*
         * Migration ini tidak dibalik otomatis karena dokumen dapat
         * memiliki data pada beberapa periode. Rollback berisiko
         * menyebabkan konflik unique index dan kehilangan relasi periode.
         */
        throw new RuntimeException(
            'Migration periode penilaian tidak boleh di-rollback otomatis.'
        );
    }
};