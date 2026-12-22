<?php

namespace Database\Seeders;

use App\Models\KpiIndicator;
use App\Models\KpiCriterion;
use Illuminate\Database\Seeder;

class KpiIndicatorSeeder extends Seeder
{
    public function run(): void
    {
        $indicators = [
            [
                'kode_area' => '4.4',
                'nama_indikator' => 'ITO (Inventory Turn Over)',
                'kode_sub_area' => '4.1.1.1',
                'nama_sub_area' => 'ITO',
                'urutan' => 1,
                'criteria' => [
                    '≤80%',
                    '≥85%',
                    '≥95%',
                    '≥100%',
                    "1. ≥100%\n2. Deviasi rencana dengan realisasi bulanan ≤ 50%",
                ],
            ],
            [
                'kode_area' => '4.5',
                'nama_indikator' => 'Service Level Material',
                'kode_sub_area' => '4.1.1.1',
                'nama_sub_area' => 'Service Level Material',
                'urutan' => 2,
                'criteria' => [
                    '<80%',
                    '80%-90%',
                    '91%-95%',
                    '>95%',
                    '100%',
                ],
            ],
            [
                'kode_area' => '4.6',
                'nama_indikator' => 'Purchase Effectiveness',
                'kode_sub_area' => '4.1.1.1',
                'nama_sub_area' => 'Purchase Effectiveness',
                'urutan' => 3,
                'criteria' => [
                    'X ≤ 50%',
                    '50% ≤ X ≤ 65%',
                    '65% ≤ X ≤ 85%',
                    '85% ≤ X ≤ 100%',
                    '100%',
                ],
            ],
            [
                'kode_area' => '4.7',
                'nama_indikator' => 'Penurunan Inventory Level Persediaan Tidak Bergerak Gudang > 2 TAHUN (Deadstock)',
                'kode_sub_area' => '4.1.1.1',
                'nama_sub_area' => 'Penurunan Inventory Level Persediaan Tidak Bergerak Gudang > 2 TAHUN (Deadstock)',
                'urutan' => 4,
                'criteria' => [
                    '<10%',
                    '≥10%',
                    '≥20%',
                    '≥30%',
                    '≤2,5% dari persediaan',
                ],
            ],
        ];

        $levels = [
            [
                'level_name' => 'Fire Fighting',
                'level_description' => 'Melakukan tindakan setelah ada kejadian',
            ],
            [
                'level_name' => 'Stabilizing',
                'level_description' => 'Bertindak sebatas merespon kejadian',
            ],
            [
                'level_name' => 'Preventing',
                'level_description' => 'Ada usaha untuk melakukan pencegahan',
            ],
            [
                'level_name' => 'Optimizing',
                'level_description' => 'Adanya usaha optimasi sumberdaya dan improvement',
            ],
            [
                'level_name' => 'Excellence',
                'level_description' => 'Mencapai keunggulan optimasi sumberdaya dan continuous improvement',
            ],
        ];

        foreach ($indicators as $indicatorData) {

            $criteriaData = $indicatorData['criteria'];

            unset($indicatorData['criteria']);

            $indicator = KpiIndicator::updateOrCreate(
                [
                    'kode_area' => $indicatorData['kode_area'],
                ],
                $indicatorData
            );

            foreach ($criteriaData as $index => $criterionText) {

                KpiCriterion::updateOrCreate(
                    [
                        'kpi_indicator_id' => $indicator->id,
                        'level_number' => $index + 1,
                    ],
                    [
                        'level_name' => $levels[$index]['level_name'],
                        'level_description' => $levels[$index]['level_description'],
                        'criterion_text' => $criterionText,
                    ]
                );
            }
        }

        $this->command->info(
            'Data 4 indikator dan 20 kriteria KPI berhasil disimpan.'
        );
    }
}
