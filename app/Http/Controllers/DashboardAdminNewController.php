<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\SubArea;
use App\Models\Criterion;
use App\Models\MaturityLevel;
use App\Models\CriterionSubmission;
use Illuminate\Support\Collection;

class DashboardAdminNewController extends Controller
{
    public function index()
    {
        $units = Unit::orderBy('nama_unit')->get();
        $activeUnits = $units->where('aktif', true)->values();
        // 10 sub-area merupakan master penilaian yang SAMA untuk seluruh unit.
        // Karena itu query sengaja tidak difilter dengan sub_areas.unit_id.
        $subAreas = SubArea::where('aktif', true)->orderBy('urutan')->get();
        $levels = MaturityLevel::orderBy('level')->get();

        $criteriaBySubArea = Criterion::with('maturityLevel')
            ->whereIn('sub_area_id', $subAreas->pluck('id'))
            ->orderBy('urutan')
            ->get()
            ->groupBy('sub_area_id');

        // Bukti tetap dipisahkan berdasarkan unit_id pada tabel criterion_submissions.
        $submissionsByUnit = CriterionSubmission::whereIn('unit_id', $activeUnits->pluck('id'))
            ->whereNotNull('file_bukti')
            ->where('file_bukti', '!=', '')
            ->get()
            ->groupBy('unit_id')
            ->map(fn ($items) => $items->keyBy('criterion_id'));

        $unitScores = [];
        $subAreaScores = [];

        foreach ($activeUnits as $unit) {
            $unitSubmissions = $submissionsByUnit->get($unit->id, collect());
            $scores = [];

            foreach ($subAreas as $subArea) {
                $criteria = $criteriaBySubArea->get($subArea->id, collect());
                $score = $this->calculateSubAreaScore($criteria, $levels, $unitSubmissions);
                $scores[] = $score;

                $subAreaScores[$subArea->id][$unit->id] = $score;
            }

            $validScores = collect($scores)->filter(fn ($score) => $score !== null);
           $unitScores[$unit->id] = $validScores->isNotEmpty()
    ? $validScores->avg()
    : null;
        }

        $averageMl = collect($unitScores)->filter(fn ($score) => $score !== null);
$averageMl = $averageMl->isNotEmpty()
    ? $averageMl->avg()
    : null;

        $uploadedByUnit = CriterionSubmission::whereIn('unit_id', $activeUnits->pluck('id'))
            ->whereNotNull('file_bukti')
            ->where('file_bukti', '!=', '')
            ->get()
            ->groupBy('unit_id');

        $verifiedUnitCount = 0;
        foreach ($activeUnits as $unit) {
            $uploaded = $uploadedByUnit->get($unit->id, collect());
            if ($uploaded->isNotEmpty() && $uploaded->every(fn ($item) => $item->status_verifikasi !== 'menunggu')) {
                $verifiedUnitCount++;
            }
        }

        $selectedUnitId = request('unit_id');
        $selectedUnit = $activeUnits->firstWhere('id', (int) $selectedUnitId) ?? $activeUnits->first();

        $selectedUnitSubAreaScores = [];
        if ($selectedUnit) {
            foreach ($subAreas as $subArea) {
                $selectedUnitSubAreaScores[] = [
                    'label' => $subArea->nama_sub_area,
                    'score' => $subAreaScores[$subArea->id][$selectedUnit->id] ?? null,
                ];
            }
        }

        $recentSubmissions = CriterionSubmission::with(['unit', 'criterion'])
            ->whereIn('unit_id', $activeUnits->pluck('id'))
            ->whereNotNull('file_bukti')
            ->where('file_bukti', '!=', '')
            ->latest('updated_at')
            ->take(6)
            ->get();

        $unitChart = $activeUnits->map(fn ($unit) => [
            'id' => $unit->id,
            'name' => $unit->nama_unit,
            'score' => $unitScores[$unit->id] ?? null,
        ])->values();

        // Data KPI dan snapshot periode multiyears belum tersedia pada model/tabel proyek saat ini.
        // Nilai tersebut sengaja tidak dibuat-buat dan ditampilkan sebagai belum tersedia.
        return view('Admin.dashboardAdminNew', compact(
            'units',
            'activeUnits',
            'subAreas',
            'averageMl',
            'verifiedUnitCount',
            'selectedUnit',
            'selectedUnitSubAreaScores',
            'recentSubmissions',
            'unitChart'
        ));
    }


private function calculateSubAreaScore(
    Collection $criteria,
    Collection $levels,
    Collection $unitSubmissions
): ?float {
    $score = null;

    foreach ($levels as $level) {
        $levelNumber = (int) $level->level;

        $levelCriteria = $criteria->filter(
            fn ($criterion) =>
                $criterion->maturityLevel &&
                (int) $criterion->maturityLevel->level === $levelNumber
        );

        if ($levelCriteria->isEmpty()) {
            break;
        }

        $total = $levelCriteria->count();

        $approved = $levelCriteria->filter(
            function ($criterion) use ($unitSubmissions) {
                $submission = $unitSubmissions->get($criterion->id);

                return $submission !== null
                    && !empty($submission->file_bukti)
                    && $submission->status_verifikasi === 'sesuai';
            }
        )->count();

        // Nilai level = (level sebelumnya) + (kriteria sesuai / total kriteria)
        $score = ($levelNumber - 1) + ($approved / $total);

        // Level berikutnya hanya dihitung jika seluruh kriteria level ini sesuai.
        if ($approved < $total) {
            break;
        }
    }

    return $score;
}

}