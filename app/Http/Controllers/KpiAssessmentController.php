<?php

namespace App\Http\Controllers;

use App\Models\AssessmentPeriod;
use App\Models\KpiSubArea;
use App\Models\KpiAttachment;
use App\Models\KpiAssessmentUnit;
use App\Models\KpiAssessmentCriterionUnit;
use App\Models\KpiAssessmentDetailUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KpiAssessmentController extends Controller
{
    /**
     * Memastikan pengguna yang mengakses adalah akun Unit.
     */
    private function getUnitUser()
    {
        $user = Auth::user();

        abort_unless(
            $user && $user->role === 'unit' && $user->unit_id,
            403,
            'Akses ditolak.'
        );

        return $user;
    }

    /**
     * Mengambil periode dari query URL atau input form.
     * Jika tidak ada, gunakan periode aktif, lalu triwulan terbaru,
     * dan terakhir periode arsip.
     */
    private function getSelectedPeriod(Request $request): AssessmentPeriod
    {
        $periodeId = $request->input('periode');

        if ($periodeId !== null && $periodeId !== '') {
            abort_unless(
                ctype_digit((string) $periodeId),
                404,
                'Periode tidak valid.'
            );

            return AssessmentPeriod::findOrFail((int) $periodeId);
        }

        $periode = AssessmentPeriod::query()
            ->where('jenis', 'triwulan')
            ->where('status', 'aktif')
            ->orderByDesc('tahun')
            ->orderByDesc('triwulan')
            ->first();

        if (!$periode) {
            $periode = AssessmentPeriod::query()
                ->where('jenis', 'triwulan')
                ->orderByDesc('tahun')
                ->orderByDesc('triwulan')
                ->first();
        }

        if (!$periode) {
            $periode = AssessmentPeriod::query()
                ->where('jenis', 'arsip')
                ->first();
        }

        abort_if(!$periode, 404, 'Periode penilaian belum tersedia.');

        return $periode;
    }

    /**
     * Periode yang dapat diubah hanya triwulan dengan status aktif.
     */
    private function getWritablePeriod(Request $request): AssessmentPeriod
    {
        $periode = $this->getSelectedPeriod($request);

        abort_unless(
            $periode->jenis === 'triwulan'
            && $periode->status === 'aktif',
            403,
            'Penilaian hanya dapat disimpan pada periode triwulan aktif.'
        );

        return $periode;
    }

    /**
     * Menghitung skor KPI berdasarkan lampiran per kriteria.
     * Level kosong dilewati, tetapi level selanjutnya terkunci
     * jika level sebelumnya belum lengkap.
     */
    private function hitungScoreKpi($kriteria): float
    {
        $score = 0;
        $levelSebelumnyaLengkap = true;

        $kriteriaPerLevel = $kriteria->groupBy(
            fn ($criterion) => (int) $criterion->level
        );

        for ($level = 1; $level <= 5; $level++) {

            $kriteriaLevel = $kriteriaPerLevel->get($level, collect());
            $total = $kriteriaLevel->count();

            if ($total === 0) {
                continue;
            }

            $uploaded = $kriteriaLevel->filter(
                fn ($criterion) =>
                    $criterion->lampiran
                    && !empty($criterion->lampiran->file_path)
            )->count();

            if ($levelSebelumnyaLengkap) {
                $score = ($level - 1) + ($uploaded / $total);
            }

            $levelSebelumnyaLengkap = (
                $levelSebelumnyaLengkap
                && $uploaded === $total
            );
        }

        return round($score, 2);
    }

    /**
     * Mengambil lampiran berdasarkan unit dan periode.
     */
    private function getLampiranPeriode(int $unitId, int $periodeId)
    {
        return KpiAttachment::query()
            ->where('unit_id', $unitId)
            ->where('assessment_period_id', $periodeId)
            ->whereNotNull('file_path')
            ->where('file_path', '!=', '')
            ->get()
            ->keyBy('kpi_assessment_criterion_unit_id');
    }

    /**
     * Halaman penilaian KPI.
     */
    public function show(Request $request, $id)
    {
        $user = $this->getUnitUser();

        $unitId = (int) $user->unit_id;
        $periode = $this->getSelectedPeriod($request);
        $periodeId = (int) $periode->id;

        $canUpload = (
            $periode->jenis === 'triwulan'
            && $periode->status === 'aktif'
        );

        $periodeReadOnly = !$canUpload;

        $subArea = KpiSubArea::findOrFail($id);

        $kriteria = KpiAssessmentCriterionUnit::query()
            ->where('kpi_sub_area_id', $subArea->id)
            ->orderBy('level')
            ->orderBy('urutan')
            ->get();

        abort_if(
            $kriteria->isEmpty(),
            404,
            'Kriteria KPI belum tersedia.'
        );

        /*
         * Ambil seluruh sub-area KPI beserta kriterianya.
         */
        $subAreas = KpiSubArea::query()
            ->with([
                'assessmentCriteria' => function ($query) {
                    $query->orderBy('level')->orderBy('urutan');
                },
            ])
            ->orderBy('urutan')
            ->get();

        /*
         * Ambil lampiran hanya untuk unit dan periode terpilih.
         */
        $lampiranPerCriterion = $this->getLampiranPeriode(
            $unitId,
            $periodeId
        );

        $lampiranByCriterion = $lampiranPerCriterion->filter(
            fn ($lampiran) =>
                (int) $lampiran->kpi_sub_area_id === (int) $subArea->id
        );

        /*
         * Pasang lampiran pada kriteria sub-area yang sedang dibuka.
         */
        foreach ($kriteria as $criterion) {

            $lampiran = $lampiranByCriterion->get($criterion->id);

            $criterion->lampiran = $lampiran;

            $criterion->setRelation(
                'attachments',
                $lampiran ? collect([$lampiran]) : collect()
            );
        }

        /*
         * Hitung skor setiap sub-area KPI.
         */
        $scoreKpiPerSubArea = [];

        foreach ($subAreas as $item) {

            foreach ($item->assessmentCriteria as $criterion) {
                $criterion->lampiran = $lampiranPerCriterion->get(
                    $criterion->id
                );
            }

            $scoreKpiPerSubArea[$item->id] = $this->hitungScoreKpi(
                $item->assessmentCriteria
            );
        }

        /*
         * Status lampiran setiap sub-area.
         */
        $statusSubArea = [];

        foreach ($subAreas as $item) {

            $criteriaItem = $item->assessmentCriteria;

            $total = $criteriaItem->count();
            $totalUploadItem = 0;
            $totalDisetujuiItem = 0;
            $totalTidakSesuaiItem = 0;

            foreach ($criteriaItem as $criterion) {

                $lampiran = $lampiranPerCriterion->get($criterion->id);

                if (!$lampiran || empty($lampiran->file_path)) {
                    continue;
                }

                $totalUploadItem++;

                if ($lampiran->status_verifikasi === 'sesuai') {
                    $totalDisetujuiItem++;
                }

                if ($lampiran->status_verifikasi === 'tidak_sesuai') {
                    $totalTidakSesuaiItem++;
                }
            }

            if ($total === 0 || $totalUploadItem === 0) {
                $status = 'belum_upload';
            } elseif ($totalTidakSesuaiItem > 0) {
                $status = 'tidak_sesuai';
            } elseif ($totalDisetujuiItem === $total) {
                $status = 'disetujui';
            } elseif ($totalUploadItem < $total) {
                $status = 'proses';
            } else {
                $status = 'menunggu';
            }

            $statusSubArea[$item->id] = [
                'total' => $total,
                'upload' => $totalUploadItem,
                'disetujui' => $totalDisetujuiItem,
                'tidak_sesuai' => $totalTidakSesuaiItem,
                'lengkap' => (
                    $total > 0
                    && $totalUploadItem >= $total
                ),
                'status' => $status,
            ];
        }

        /*
         * Ringkasan sub-area yang sedang dibuka.
         */
        $totalLevel = $kriteria->count();

        $totalUpload = $kriteria->filter(
            fn ($criterion) =>
                $criterion->lampiran
                && !empty($criterion->lampiran->file_path)
        )->count();

        $totalUpload = min($totalUpload, $totalLevel);

        $totalDisetujui = $kriteria->filter(
            fn ($criterion) =>
                $criterion->lampiran
                && !empty($criterion->lampiran->file_path)
                && $criterion->lampiran->status_verifikasi === 'sesuai'
        )->count();

        $totalDisetujui = min($totalDisetujui, $totalLevel);

        $totalBelumDisetujui = max(
            0,
            $totalUpload - $totalDisetujui
        );

        $progres = $totalLevel > 0
            ? min(100, round(($totalUpload / $totalLevel) * 100))
            : 0;

        $statusLengkap = (
            $totalLevel > 0
            && $totalUpload >= $totalLevel
        );

        $scoreMl = $this->hitungScoreKpi($kriteria);

        /*
         * Ambil penilaian manual untuk unit, sub-area, dan periode terpilih.
         */
        $assessment = KpiAssessmentUnit::query()
            ->where('unit_id', $unitId)
            ->where('kpi_sub_area_id', $subArea->id)
            ->where('assessment_period_id', $periodeId)
            ->with('details')
            ->first();

        $detailPilihan = [];

        if ($assessment) {
            foreach ($assessment->details as $detail) {
                $detailPilihan[
                    $detail->kpi_assessment_criterion_unit_id
                ] = (int) $detail->status;
            }
        }

        $totalDinilai = collect($detailPilihan)
            ->filter(fn ($nilai) => (int) $nilai === 1)
            ->count();

        $progresPenilaian = $totalLevel > 0
            ? min(100, round(($totalDinilai / $totalLevel) * 100))
            : 0;

        return view('Unit.penilaianKpi', compact(
            'subArea',
            'subAreas',
            'kriteria',
            'assessment',
            'detailPilihan',
            'statusSubArea',
            'lampiranByCriterion',
            'progres',
            'totalLevel',
            'totalUpload',
            'statusLengkap',
            'totalDinilai',
            'totalDisetujui',
            'progresPenilaian',
            'totalBelumDisetujui',
            'scoreMl',
            'scoreKpiPerSubArea',
            'periode',
            'periodeId',
            'canUpload',
            'periodeReadOnly'
        ));
    }

    /**
     * Simpan penilaian manual KPI.
     */
    public function store(Request $request, $id)
    {
        $user = $this->getUnitUser();

        // Wajib menggunakan periode triwulan yang sedang aktif.
        $periode = $this->getWritablePeriod($request);

        $subArea = KpiSubArea::findOrFail($id);

        $kriteria = KpiAssessmentCriterionUnit::query()
            ->where('kpi_sub_area_id', $subArea->id)
            ->orderBy('level')
            ->orderBy('urutan')
            ->get();

        abort_if(
            $kriteria->isEmpty(),
            404,
            'Kriteria KPI belum tersedia.'
        );

        $validated = $request->validate([
            'pilihan' => ['required', 'array'],
            'pilihan.*' => ['required', 'in:0,1'],
            'catatan' => ['nullable', 'string', 'max:5000'],
            'pic' => ['nullable', 'string', 'max:255'],
        ]);

        $pilihan = $validated['pilihan'];

        /*
         * Pastikan ID kriteria yang dikirim benar-benar milik sub-area ini.
         */
        $idKriteriaValid = $kriteria
            ->pluck('id')
            ->map(fn ($value) => (string) $value)
            ->all();

        foreach (array_keys($pilihan) as $idKriteria) {
            abort_unless(
                in_array((string) $idKriteria, $idKriteriaValid, true),
                422,
                'Kriteria KPI tidak valid.'
            );
        }

        /*
         * Pastikan semua kriteria sudah dijawab.
         */
        foreach ($kriteria as $criterion) {
            if (!array_key_exists($criterion->id, $pilihan)) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'pilihan' => 'Silakan lengkapi seluruh pilihan penilaian KPI.',
                    ]);
            }
        }

        /*
         * Validasi urutan: setelah pilihan 0 ditemukan,
         * pilihan setelahnya tidak boleh bernilai 1.
         */
        $levelSebelumnyaTidakTercapai = false;
        $jumlahTercapai = 0;

        foreach ($kriteria as $criterion) {

            $nilai = (int) $pilihan[$criterion->id];

            if ($levelSebelumnyaTidakTercapai && $nilai === 1) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'pilihan' => 'Level harus dicapai secara berurutan. Level berikutnya tidak dapat dinyatakan tercapai jika kriteria sebelumnya belum tercapai.',
                    ]);
            }

            if ($nilai === 1) {
                $jumlahTercapai++;
            } else {
                $levelSebelumnyaTidakTercapai = true;
            }
        }

        $jumlahKriteria = $kriteria->count();

        $scoreMlPenilaian = $jumlahKriteria > 0
            ? round(($jumlahTercapai / $jumlahKriteria) * 100, 2)
            : 0;

        /*
         * Simpan penilaian dengan kunci unit + sub-area + periode.
         */
        DB::transaction(function () use (
            $user,
            $periode,
            $subArea,
            $kriteria,
            $pilihan,
            $validated,
            $jumlahTercapai,
            $scoreMlPenilaian
        ) {

            $assessment = KpiAssessmentUnit::updateOrCreate(
                [
                    'unit_id' => $user->unit_id,
                    'kpi_sub_area_id' => $subArea->id,
                    'assessment_period_id' => $periode->id,
                ],
                [
                    'catatan' => $validated['catatan'] ?? null,
                    'pic' => $validated['pic'] ?? null,
                    'nilai_sub_area' => $jumlahTercapai,
                    'score_ml' => $scoreMlPenilaian,
                ]
            );

            foreach ($kriteria as $criterion) {

                KpiAssessmentDetailUnit::updateOrCreate(
                    [
                        'kpi_assessment_unit_id' => $assessment->id,
                        'kpi_assessment_criterion_unit_id' => $criterion->id,
                    ],
                    [
                        'status' => (string) $pilihan[$criterion->id],
                    ]
                );
            }
        });

        return redirect()
            ->route('Unit.penilaianKpi', [
                'id' => $subArea->id,
                'periode' => $periode->id,
            ])
            ->with('success', 'Penilaian KPI berhasil disimpan.');
    }
}