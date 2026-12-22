<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\SubArea;
use App\Models\MaturityLevel;
use App\Models\Criterion;
use App\Models\CriterionSubmission;
use App\Models\KpiSubArea;
use App\Models\KpiAssessmentCriterionUnit;
use App\Models\KpiAttachment;
use App\Models\SemesterScoreSnapshot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SemesterRecapController extends Controller
{
    /**
     * Menyimpan rekap nilai ML dan KPI untuk satu unit
     * pada periode semester tertentu.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'unit_id' => ['required', 'integer', 'exists:units,id'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'semester' => ['required', 'integer', 'in:1,2'],
        ]);

        // Memastikan unit masih aktif.
        $unit = Unit::where('aktif', true)
            ->findOrFail($validated['unit_id']);

        // Memeriksa apakah rekap sudah pernah dibuat.
        $existing = SemesterScoreSnapshot::where('unit_id', $unit->id)
            ->where('tahun', $validated['tahun'])
            ->where('semester', $validated['semester'])
            ->exists();

        if ($existing) {
            return back()->with(
                'error',
                'Rekap untuk unit dan periode semester tersebut sudah tersedia.'
            );
        }

        // Memeriksa dokumen ML yang masih menunggu verifikasi
        // dan benar-benar memiliki file bukti.
        $mlPending = CriterionSubmission::where('unit_id', $unit->id)
            ->whereNotNull('file_bukti')
            ->where('file_bukti', '!=', '')
            ->where('status_verifikasi', 'menunggu')
            ->exists();

        // Memeriksa dokumen KPI yang masih menunggu verifikasi
        // dan benar-benar memiliki file bukti.
        $kpiPending = KpiAttachment::where('unit_id', $unit->id)
            ->whereNotNull('file_path')
            ->where('file_path', '!=', '')
            ->where('status_verifikasi', 'menunggu')
            ->exists();

        if ($mlPending || $kpiPending) {
            return back()->with(
                'error',
                'Rekap belum dapat dilakukan karena masih ada dokumen yang menunggu verifikasi.'
            );
        }

        try {
            $saved = DB::transaction(function () use ($unit, $validated) {

                // Menghitung nilai ML.
                [$nilaiMl, $detailMl] = $this->calculateMl($unit->id);

                // Menghitung nilai KPI.
                [$nilaiKpi, $detailKpi] = $this->calculateKpi($unit->id);

                // Memastikan data master kriteria tersedia.
                if (empty($detailMl) || empty($detailKpi)) {
                    return false;
                }

                // Menyimpan snapshot semester.
                SemesterScoreSnapshot::create([
                    'unit_id' => $unit->id,
                    'tahun' => $validated['tahun'],
                    'semester' => $validated['semester'],
                    'nilai_ml' => $nilaiMl,
                    'nilai_kpi' => $nilaiKpi,
                    'detail_ml' => $detailMl,
                    'detail_kpi' => $detailKpi,
                    'created_by' => Auth::id(),
                ]);

                return true;
            });

            if (!$saved) {
                return back()->with(
                    'error',
                    'Rekap belum dapat disimpan karena data kriteria ML atau KPI belum tersedia.'
                );
            }

            return back()->with(
                'success',
                'Rekap nilai ML dan KPI berhasil disimpan.'
            );

        } catch (\Illuminate\Database\QueryException $e) {

            // Menangani kemungkinan rekap ganda akibat permintaan bersamaan.
            if (str_contains(
                $e->getMessage(),
                'unique_unit_semester_snapshot'
            )) {
                return back()->with(
                    'error',
                    'Rekap untuk unit dan periode semester tersebut sudah tersedia.'
                );
            }

            throw $e;
        }
    }

    /**
     * Menghitung nilai Maturity Level berdasarkan dokumen
     * yang sudah disetujui oleh Admin.
     */
    private function calculateMl(int $unitId): array
    {
        // Mengambil Sub Area ML yang aktif.
        $subAreas = SubArea::where('aktif', true)
            ->orderBy('urutan')
            ->get();

        // Mengambil seluruh level ML.
        $levels = MaturityLevel::orderBy('level')
            ->get();

        // Mengelompokkan kriteria berdasarkan Sub Area.
        $allCriteria = Criterion::with('maturityLevel')
            ->get()
            ->groupBy('sub_area_id');

        // Mengambil dokumen milik unit yang dipilih.
        $allSubmissions = CriterionSubmission::where('unit_id', $unitId)
            ->whereNotNull('file_bukti')
            ->where('file_bukti', '!=', '')
            ->get()
            ->keyBy('criterion_id');

        $details = [];
        $scores = [];

        foreach ($subAreas as $subArea) {

            $criteria = $allCriteria->get($subArea->id, collect());

            if ($criteria->isEmpty()) {
                continue;
            }

            $score = null;
            $levelDetails = [];

            foreach ($levels as $level) {

                $levelNumber = (int) $level->level;

                $levelCriteria = $criteria->filter(
                    fn ($criterion) =>
                        (int) $criterion->maturityLevel?->level === $levelNumber
                );

                if ($levelCriteria->isEmpty()) {
                    break;
                }

                $total = $levelCriteria->count();

                // Hanya menghitung dokumen berstatus sesuai.
                $approved = $levelCriteria->filter(
                    function ($criterion) use ($allSubmissions) {

                        $submission = $allSubmissions->get($criterion->id);

                        return $submission !== null
                            && !empty($submission->file_bukti)
                            && $submission->status_verifikasi === 'sesuai';
                    }
                )->count();

                // Rumus nilai ML:
                // (Level - 1) + (Disetujui / Total Kriteria).
                $levelScore = ($levelNumber - 1)
                    + ($approved / $total);

                $score = $levelScore;

                $levelDetails[] = [
                    'level' => $levelNumber,
                    'nama_level' => $level->nama_level,
                    'total_kriteria' => $total,
                    'disetujui' => $approved,
                    'nilai' => round($levelScore, 2),
                ];

                // Level berikutnya hanya dihitung jika
                // seluruh kriteria pada level ini disetujui.
                if ($approved < $total) {
                    break;
                }
            }

            if ($score !== null) {

                $scores[] = $score;

                $details[] = [
                    'sub_area_id' => $subArea->id,
                    'nama_sub_area' => $subArea->nama_sub_area,
                    'nilai' => round($score, 2),
                    'detail_level' => $levelDetails,
                ];
            }
        }

        // Rata-rata nilai seluruh Sub Area ML.
        $finalScore = count($scores) > 0
            ? array_sum($scores) / count($scores)
            : 0;

        return [
            round($finalScore, 2),
            $details,
        ];
    }

    /**
     * Menghitung nilai KPI berdasarkan dokumen
     * yang sudah disetujui oleh Admin.
     */
    private function calculateKpi(int $unitId): array
    {
        // Mengambil seluruh Sub Area KPI.
        $subAreas = KpiSubArea::orderBy('urutan')
            ->get();

        // Mengelompokkan kriteria berdasarkan Sub Area KPI.
        $allCriteria = KpiAssessmentCriterionUnit::orderBy('level')
            ->orderBy('urutan')
            ->get()
            ->groupBy('kpi_sub_area_id');

        // Mengambil lampiran berdasarkan unit yang dipilih.
        $allAttachments = KpiAttachment::where('unit_id', $unitId)
            ->whereNotNull('kpi_assessment_criterion_unit_id')
            ->whereNotNull('file_path')
            ->where('file_path', '!=', '')
            ->get()
            ->keyBy('kpi_assessment_criterion_unit_id');

        $details = [];
        $scores = [];

        foreach ($subAreas as $subArea) {

            $criteria = $allCriteria->get($subArea->id, collect());

            if ($criteria->isEmpty()) {
                continue;
            }

            $score = 0;
            $previousLevelComplete = true;
            $levelDetails = [];

            // Menghitung Level 1 sampai Level 5.
            for ($levelNumber = 1; $levelNumber <= 5; $levelNumber++) {

                $levelCriteria = $criteria->filter(
                    fn ($criterion) =>
                        (int) $criterion->level === $levelNumber
                );

                $total = $levelCriteria->count();

                // Menghitung dokumen yang sudah disetujui.
                $approved = $levelCriteria->filter(
                    function ($criterion) use ($allAttachments) {

                        $attachment = $allAttachments->get($criterion->id);

                        return $attachment !== null
                            && !empty($attachment->file_path)
                            && $attachment->status_verifikasi === 'sesuai';
                    }
                )->count();

                // Level hanya dihitung jika level sebelumnya lengkap.
                $canCalculate = $previousLevelComplete && $total > 0;

                $ratio = $total > 0
                    ? $approved / $total
                    : 0;

                $levelScore = $canCalculate
                    ? ($levelNumber - 1) + $ratio
                    : 0;

                if ($canCalculate) {
                    $score = $levelScore;
                }

                $levelDetails[] = [
                    'level' => $levelNumber,
                    'total_kriteria' => $total,
                    'disetujui' => $approved,
                    'nilai' => round($levelScore, 2),
                ];

                // Level berikutnya hanya dapat diakses jika
                // semua kriteria pada level saat ini disetujui.
                $previousLevelComplete = $total > 0
                    && $approved === $total;
            }

            $scores[] = $score;

            $details[] = [
                'sub_area_id' => $subArea->id,
                'nama_sub_area' => $subArea->nama_sub_area,
                'nilai' => round($score, 2),
                'detail_level' => $levelDetails,
            ];
        }

        // Rata-rata nilai seluruh Sub Area KPI.
        $finalScore = count($scores) > 0
            ? array_sum($scores) / count($scores)
            : 0;

        return [
            round($finalScore, 2),
            $details,
        ];
    }
}
