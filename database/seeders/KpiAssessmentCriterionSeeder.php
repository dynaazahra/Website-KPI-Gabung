<?php

namespace Database\Seeders;

use App\Models\KpiAssessmentCriterionUnit;
use App\Models\KpiCriterion;
use App\Models\KpiIndicator;
use App\Models\KpiSubArea;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class KpiAssessmentCriterionSeeder extends Seeder
{
    /**
     * Menyalin master indikator dan kriteria KPI Admin ke tabel master Unit.
     * Seeder aman dijalankan berulang kali karena menggunakan updateOrCreate.
     * Data penilaian dan lampiran tidak disentuh.
     */
    public function run(): void
    {
        $indicators = KpiIndicator::query()
            ->where('aktif', true)
            ->with(['criteria' => function ($query) {
                $query->orderBy('level_number');
            }])
            ->orderBy('urutan')
            ->get();

        if ($indicators->isEmpty()) {
            throw new RuntimeException(
                'Master KPI Admin kosong. Jalankan KpiIndicatorSeeder terlebih dahulu.'
            );
        }

        DB::transaction(function () use ($indicators) {
            foreach ($indicators as $indicator) {
                if ($indicator->criteria->isEmpty()) {
                    throw new RuntimeException(
                        "Kriteria Admin untuk indikator {$indicator->nama_indikator} belum tersedia."
                    );
                }

                // urutan menjadi identitas stabil untuk master Sub Area Unit.
                $subArea = KpiSubArea::updateOrCreate(
                    ['urutan' => $indicator->urutan],
                    [
                        'nama_sub_area' => $indicator->nama_sub_area,
                        'kode_sub_area' => $indicator->kode_sub_area,
                    ]
                );

                foreach ($indicator->criteria as $criterion) {
                    KpiAssessmentCriterionUnit::updateOrCreate(
                        [
                            'kpi_sub_area_id' => $subArea->id,
                            'level' => $criterion->level_number,
                        ],
                        [
                            'indikator' => $indicator->nama_indikator
                                . ' - Level ' . $criterion->level_number,
                            'uraian' => $criterion->level_description,
                            'target' => $criterion->criterion_text,
                            'urutan' => $criterion->level_number,
                        ]
                    );
                }
            }
        });

        $this->command?->info(
            'Master KPI Unit berhasil disinkronkan dari kpi_indicators dan kpi_criteria Admin.'
        );
    }
}
