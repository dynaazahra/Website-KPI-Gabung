<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\SubArea;
use App\Models\MaturityLevel;
use App\Models\Criterion;
use App\Models\CriterionSubmission;
use App\Models\KpiSubArea;
use App\Models\KpiAssessmentCriterionUnit;
use App\Models\AssessmentPeriod;
use App\Models\User;
use App\Notifications\UnitActivityNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VerifikasiUnitController extends Controller
{
    /**
     * Mengambil periode yang sedang dipilih.
     * Jika belum ada parameter periode, gunakan periode aktif.
     */
    private function getSelectedPeriod(Request $request): ?AssessmentPeriod
    {
        $periodId = $request->input('periode')
            ?? $request->input('assessment_period_id');

        if ($periodId) {
            return AssessmentPeriod::findOrFail($periodId);
        }

        return AssessmentPeriod::where('jenis', 'triwulan')
            ->where('status', 'aktif')
            ->orderByDesc('tahun')
            ->orderByDesc('triwulan')
            ->first()
            ?? AssessmentPeriod::where('jenis', 'triwulan')
                ->orderByDesc('tahun')
                ->orderByDesc('triwulan')
                ->first()
            ?? AssessmentPeriod::orderByDesc('id')->first();
    }

    /**
     * Menampilkan halaman verifikasi Admin.
     */
    public function index(Request $request)
    {
        // =========================================
        // PERIODE PENILAIAN
        // =========================================

        $assessmentPeriods = AssessmentPeriod::orderByDesc('tahun')
            ->orderByDesc('triwulan')
            ->orderByDesc('id')
            ->get();

        $selectedPeriod = $this->getSelectedPeriod($request);
        $selectedPeriodId = $selectedPeriod?->id;

        // =========================================
        // DATA UNIT
        // =========================================

        $units = Unit::where('aktif', true)
            ->orderBy('nama_unit')
            ->get();

        $unit = Unit::where('aktif', true)
            ->find($request->integer('unit_id'))
            ?? $units->first();

        // =========================================
        // DATA MATURITY LEVEL
        // =========================================

        $subAreas = SubArea::where('aktif', true)
            ->orderBy('urutan')
            ->get();

        $subArea = SubArea::where('aktif', true)
            ->find($request->integer('sub_area_id'))
            ?? $subAreas->first();

        $levels = MaturityLevel::orderBy('level')->get();

        $selectedLevel = (int) $request->input(
            'level',
            $levels->first()?->level ?? 1
        );

        if (!$levels->contains('level', $selectedLevel)) {
            $selectedLevel = (int) ($levels->first()?->level ?? 1);
        }

        $level = $levels->firstWhere('level', $selectedLevel);

        // =========================================
        // PROGRES DAN SCORE ML
        // =========================================

        $levelTabs = collect();
        $scoreMlSubArea = 0;

        $allCriteria = collect();
        $allSubmissions = collect();

        if ($unit && $subArea) {

            $allCriteria = Criterion::with('maturityLevel')
                ->where('sub_area_id', $subArea->id)
                ->get();

            $submissionQuery = CriterionSubmission::where(
                'unit_id',
                $unit->id
            )->whereIn('criterion_id', $allCriteria->pluck('id'));

            if ($selectedPeriodId) {
                $submissionQuery->where(
                    'assessment_period_id',
                    $selectedPeriodId
                );
            } else {
                $submissionQuery->whereNull('assessment_period_id');
            }

            $allSubmissions = $submissionQuery
                ->whereNotNull('file_bukti')
                ->where('file_bukti', '!=', '')
                ->get()
                ->keyBy('criterion_id');

            $previousComplete = true;

            foreach ($levels as $levelTab) {

                $levelNumber = (int) $levelTab->level;

                $criteriaLevel = $allCriteria->filter(
                    function ($item) use ($levelNumber) {
                        return (int) $item->maturityLevel?->level
                            === $levelNumber;
                    }
                );

                $total = $criteriaLevel->count();

                $uploaded = $criteriaLevel->filter(
                    function ($item) use ($allSubmissions) {
                        return $allSubmissions->has($item->id);
                    }
                )->count();

                $complete = $total > 0 && $uploaded === $total;

                $value = $total > 0
                    ? ($levelNumber - 1) + ($uploaded / $total)
                    : 0;

                $levelTabs->push([
                    'level' => $levelNumber,
                    'can_access' => true,
                    'value' => $value,
                    'complete' => $complete,
                    'uploaded' => $uploaded,
                    'total' => $total,
                ]);

                if ($previousComplete) {
                    $scoreMlSubArea = $value;
                }

                $previousComplete = $complete;
            }
        }

        // =========================================
        // KRITERIA ML SESUAI LEVEL TERPILIH
        // =========================================

        $kriteria = collect();
        $submissions = collect();

        if ($unit && $subArea) {

            $kriteria = Criterion::with('maturityLevel')
                ->where('sub_area_id', $subArea->id)
                ->whereHas('maturityLevel', function ($query) use ($selectedLevel) {
                    $query->where('level', $selectedLevel);
                })
                ->orderBy('urutan')
                ->get();

            $submissionQuery = CriterionSubmission::where(
                'unit_id',
                $unit->id
            )->whereIn('criterion_id', $kriteria->pluck('id'));

            if ($selectedPeriodId) {
                $submissionQuery->where(
                    'assessment_period_id',
                    $selectedPeriodId
                );
            } else {
                $submissionQuery->whereNull('assessment_period_id');
            }

            $submissions = $submissionQuery
                ->get()
                ->keyBy('criterion_id');
        }

        // =========================================
        // DATA VERIFIKASI KPI
        // =========================================

        $kpiSubAreas = KpiSubArea::orderBy('urutan')->get();

        $kpiCriteria = KpiAssessmentCriterionUnit::with([
            'attachments' => function ($query) use ($unit, $selectedPeriodId) {

                if ($unit) {
                    $query->where('unit_id', $unit->id);
                } else {
                    $query->whereRaw('1 = 0');
                }

                if ($selectedPeriodId) {
                    $query->where(
                        'assessment_period_id',
                        $selectedPeriodId
                    );
                } else {
                    $query->whereNull('assessment_period_id');
                }
            }
        ])
            ->orderBy('urutan')
            ->get()
            ->groupBy('kpi_sub_area_id');

        // Menyesuaikan relasi lampiran dengan pemanggilan Blade.
        $kpiCriteria->each(function ($criteria) {
            $criteria->each(function ($criterion) {
                $criterion->setRelation(
                    'lampiran',
                    $criterion->attachments->first()
                );
            });
        });

        // =========================================
        // RINGKASAN VERIFIKASI ML
        // =========================================

        $totalKriteria = $kriteria->count();

        $totalSesuai = $kriteria->filter(
            function ($item) use ($submissions) {
                return $submissions->get($item->id)
                    ?->status_verifikasi === 'sesuai';
            }
        )->count();

        $totalTidakSesuai = $kriteria->filter(
            function ($item) use ($submissions) {
                return $submissions->get($item->id)
                    ?->status_verifikasi === 'tidak_sesuai';
            }
        )->count();

        $totalMenunggu = $kriteria->filter(
            function ($item) use ($submissions) {

                $submission = $submissions->get($item->id);

                return $submission
                    && $submission->file_bukti
                    && $submission->status_verifikasi === 'menunggu';
            }
        )->count();

        $persentaseSesuai = $totalKriteria > 0
            ? round(($totalSesuai / $totalKriteria) * 100, 2)
            : 0;

        // =========================================
        // KIRIM DATA KE HALAMAN ADMIN
        // =========================================

        return view('Admin.verifkasiUnit', compact(
            'units',
            'unit',
            'subAreas',
            'subArea',
            'levels',
            'selectedLevel',
            'level',
            'levelTabs',
            'scoreMlSubArea',
            'kriteria',
            'submissions',
            'totalKriteria',
            'totalSesuai',
            'totalTidakSesuai',
            'totalMenunggu',
            'persentaseSesuai',
            'kpiSubAreas',
            'kpiCriteria',
            'assessmentPeriods',
            'selectedPeriod',
            'selectedPeriodId'
        ));
    }

    /**
     * Membuka halaman verifikasi untuk unit tertentu.
     */
    public function show(Unit $unit)
    {
        abort_unless($unit->aktif, 404);

        return redirect()->route('verifikasiMLUnit', [
            'unit_id' => $unit->id,
        ]);
    }

    /**
     * Menyimpan status verifikasi ML dan mengirim notifikasi.
     */
    public function updateStatus(Request $request, Criterion $criterion)
    {
        $validated = $request->validate([
            'unit_id' => ['required', 'integer', 'exists:units,id'],
            'status' => ['required', 'in:sesuai,tidak_sesuai'],
            'periode' => ['nullable', 'integer', 'exists:assessment_periods,id'],
            'assessment_period_id' => ['nullable', 'integer', 'exists:assessment_periods,id'],
        ]);

        $unit = Unit::where('aktif', true)
            ->findOrFail($validated['unit_id']);

        $period = $this->getSelectedPeriod($request);

        if (!$period) {
            return response()->json([
                'message' => 'Periode penilaian belum tersedia.',
            ], 422);
        }

        $submission = CriterionSubmission::where('unit_id', $unit->id)
            ->where('criterion_id', $criterion->id)
            ->where('assessment_period_id', $period->id)
            ->whereNotNull('file_bukti')
            ->where('file_bukti', '!=', '')
            ->first();

        if (!$submission) {
            return response()->json([
                'message' => 'Bukti laporan tidak ditemukan pada periode yang dipilih.',
            ], 422);
        }

        $statusSebelumnya = $submission->status_verifikasi;
        $statusBaru = $validated['status'];

        $submission->update([
            'status_verifikasi' => $statusBaru,
        ]);

        // Notifikasi hanya dikirim jika status berubah.
        if ($statusSebelumnya !== $statusBaru) {

            $isSesuai = $statusBaru === 'sesuai';

            $url = route('Unit.penilaian', [
                'id' => $criterion->sub_area_id,
                'periode' => $period->id,
            ]);

            $payload = [
                'title' => $isSesuai
                    ? 'Laporan Maturity Level Diterima'
                    : 'Laporan Maturity Level Memerlukan Revisi',

                'message' => $isSesuai
                    ? "Bukti Maturity Level pada kriteria ID {$criterion->id} telah dinyatakan sesuai oleh Admin untuk periode {$period->nama_periode}."
                    : "Bukti Maturity Level pada kriteria ID {$criterion->id} perlu diperbaiki. Silakan periksa catatan Admin dan unggah kembali dokumen revisi untuk periode {$period->nama_periode}.",

                'type' => $isSesuai ? 'approved' : 'revision',
                'category' => 'maturity_level',
                'assessment_period_id' => $period->id,
                'period_name' => $period->nama_periode,
                'criterion_id' => $criterion->id,
                'url' => $url,
            ];

            User::where('role', 'unit')
                ->where('unit_id', $unit->id)
                ->get()
                ->each(function ($user) use ($payload) {
                    $user->notify(
                        new UnitActivityNotification($payload)
                    );
                });
        }

        return response()->json([
            'message' => 'Status verifikasi berhasil disimpan.',
            'status' => $submission->status_verifikasi,
        ]);
    }

    /**
     * Menyimpan catatan Admin ML.
     */
    public function updateCatatan(Request $request, Criterion $criterion)
    {
        $validated = $request->validate([
            'unit_id' => ['required', 'integer', 'exists:units,id'],
            'catatan' => ['nullable', 'string', 'max:5000'],
            'periode' => ['nullable', 'integer', 'exists:assessment_periods,id'],
            'assessment_period_id' => ['nullable', 'integer', 'exists:assessment_periods,id'],
        ]);

        $unit = Unit::where('aktif', true)
            ->findOrFail($validated['unit_id']);

        $period = $this->getSelectedPeriod($request);

        if (!$period) {
            return response()->json([
                'message' => 'Periode penilaian belum tersedia.',
            ], 422);
        }

        $submission = CriterionSubmission::where('unit_id', $unit->id)
            ->where('criterion_id', $criterion->id)
            ->where('assessment_period_id', $period->id)
            ->whereNotNull('file_bukti')
            ->where('file_bukti', '!=', '')
            ->first();

        if (!$submission) {
            return response()->json([
                'message' => 'Bukti laporan tidak ditemukan pada periode yang dipilih.',
            ], 422);
        }

        $submission->update([
            'catatan_admin' => $validated['catatan'] ?? null,
        ]);

        return response()->json([
            'message' => 'Catatan berhasil disimpan.',
            'catatan' => $submission->catatan_admin,
        ]);
    }

    /**
     * Download bukti ML milik unit.
     */
    public function download(Request $request, CriterionSubmission $submission)
    {
        $validated = $request->validate([
            'unit_id' => ['nullable', 'integer', 'exists:units,id'],
            'periode' => ['nullable', 'integer', 'exists:assessment_periods,id'],
            'assessment_period_id' => ['nullable', 'integer', 'exists:assessment_periods,id'],
        ]);

        $query = CriterionSubmission::query()
            ->whereKey($submission->id);

        if (!empty($validated['unit_id'])) {
            $query->where('unit_id', $validated['unit_id']);
        }

        $periodId = $validated['periode']
            ?? $validated['assessment_period_id']
            ?? null;

        if ($periodId) {
            $query->where('assessment_period_id', $periodId);
        }

        $submission = $query->firstOrFail();

        abort_if(
            empty($submission->file_bukti)
            || !Storage::disk('public')->exists($submission->file_bukti),
            404,
            'File bukti tidak ditemukan.'
        );

        return Storage::disk('public')->download(
            $submission->file_bukti
        );
    }
}
