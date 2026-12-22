<?php

namespace Database\Seeders;

use App\Models\AssessmentPeriod;
use Illuminate\Database\Seeder;

class AssessmentPeriodSeeder extends Seeder
{
    public function run(): void
    {
        $periods = [
            [
                'kode' => 'TRI-2026-Q1',
                'nama_periode' => 'Triwulan I 2026 (Januari - Maret)',
                'jenis' => 'triwulan',
                'tahun' => 2026,
                'triwulan' => 1,
                'tanggal_mulai' => '2026-01-01',
                'tanggal_selesai' => '2026-03-31',
                'status' => 'selesai',
            ],
            [
                'kode' => 'TRI-2026-Q2',
                'nama_periode' => 'Triwulan II 2026 (April - Juni)',
                'jenis' => 'triwulan',
                'tahun' => 2026,
                'triwulan' => 2,
                'tanggal_mulai' => '2026-04-01',
                'tanggal_selesai' => '2026-06-30',
                'status' => 'selesai',
            ],
            [
                'kode' => 'TRI-2026-Q3',
                'nama_periode' => 'Triwulan III 2026 (Juli - September)',
                'jenis' => 'triwulan',
                'tahun' => 2026,
                'triwulan' => 3,
                'tanggal_mulai' => '2026-07-01',
                'tanggal_selesai' => '2026-09-30',
                'status' => 'selesai',
            ],
            [
                'kode' => 'TRI-2026-Q4',
                'nama_periode' => 'Triwulan IV 2026 (Oktober - Desember)',
                'jenis' => 'triwulan',
                'tahun' => 2026,
                'triwulan' => 4,
                'tanggal_mulai' => '2026-10-01',
                'tanggal_selesai' => '2026-12-31',
                'status' => 'aktif',
            ],
        ];

        // Pastikan hanya ada satu periode triwulan yang aktif.
        AssessmentPeriod::query()
            ->where('jenis', 'triwulan')
            ->where('status', 'aktif')
            ->update([
                'status' => 'persiapan',
            ]);

        foreach ($periods as $period) {
            AssessmentPeriod::query()->updateOrCreate(
                ['kode' => $period['kode']],
                $period
            );
        }
    }
}
