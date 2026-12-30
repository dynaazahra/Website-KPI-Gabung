
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\VerifikasiUnitController;
use App\Http\Controllers\CriterionSubmissionController;
use App\Http\Controllers\PenilaianLevelController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\DashboardAdminNewController;
use App\Http\Controllers\ManajemenUnitController;
use App\Http\Controllers\DashboardKpiController;
use App\Http\Controllers\VerifikasiKpiController;
use App\Http\Controllers\KpiAttachmentController;
use App\Http\Controllers\KpiAssessmentController;
use App\Http\Controllers\SemesterRecapController;
use App\Http\Controllers\UnitNotificationController;

use App\Models\SubArea;
use App\Models\KpiSubArea;
use App\Models\KpiAttachment;
use App\Models\CriterionSubmission;
use App\Models\MaturityLevel;
use App\Models\SemesterScoreSnapshot;
use App\Models\AssessmentPeriod;

/*
|--------------------------------------------------------------------------
| LOGIN & LOGOUT
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => view('Auth.login'))->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| FITUR UNIT
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:unit'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD UNIT
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboardUnit', function (Request $request) {

        $user = auth()->user();
        $unitId = (int) $user->unit_id;
        $namaUnit = $user->unit?->nama_unit ?? 'Unit';

        /*
         * PERIODE PENILAIAN
         */

        $daftarPeriode = AssessmentPeriod::query()
            ->orderByRaw("CASE WHEN jenis = 'triwulan' THEN 0 ELSE 1 END")
            ->orderByDesc('tahun')
            ->orderByDesc('triwulan')
            ->orderByDesc('id')
            ->get();

        $selectedPeriod = null;
        $periodeDiminta = $request->query('periode');

        if ($periodeDiminta !== null && $periodeDiminta !== '') {

            abort_unless(
                ctype_digit((string) $periodeDiminta),
                404,
                'Periode penilaian tidak valid.'
            );

            $selectedPeriod = $daftarPeriode->firstWhere(
                'id',
                (int) $periodeDiminta
            );

            abort_if(
                !$selectedPeriod,
                404,
                'Periode penilaian tidak ditemukan.'
            );
        }

        if (!$selectedPeriod) {
            $selectedPeriod = $daftarPeriode
                ->where('jenis', 'triwulan')
                ->where('status', 'aktif')
                ->sortByDesc('tahun')
                ->sortByDesc('triwulan')
                ->first();
        }

        if (!$selectedPeriod) {
            $selectedPeriod = $daftarPeriode
                ->where('jenis', 'triwulan')
                ->sortByDesc('tahun')
                ->sortByDesc('triwulan')
                ->first();
        }

        if (!$selectedPeriod) {
            $selectedPeriod = $daftarPeriode
                ->firstWhere('jenis', 'arsip');
        }

        abort_if(
            !$selectedPeriod,
            404,
            'Periode penilaian belum tersedia.'
        );

        $periodeId = (int) $selectedPeriod->id;

        $canUpload = (
            $selectedPeriod->jenis === 'triwulan'
            && $selectedPeriod->status === 'aktif'
        );


        /*
        |--------------------------------------------------------------------------
        | MATURITY LEVEL
        |--------------------------------------------------------------------------
        */

        $levels = MaturityLevel::query()
            ->orderBy('level')
            ->get();

        $daftarSubArea = SubArea::query()
            ->where(function ($query) use ($unitId) {
                $query->whereNull('unit_id')
                    ->orWhere('unit_id', $unitId);
            })
            ->with([
                'criteria' => fn ($query) => $query->orderBy('urutan'),
            ])
            ->withCount('criteria')
            ->withCount([
                'criteria as total_terunggah' => function ($query) use ($unitId, $periodeId) {

                    $query->whereHas('submissions', function ($submissionQuery) use ($unitId, $periodeId) {

                        $submissionQuery
                            ->where('unit_id', $unitId)
                            ->where('assessment_period_id', $periodeId)
                            ->whereNotNull('file_bukti')
                            ->where('file_bukti', '!=', '');

                    });

                },
            ])
            ->orderBy('urutan')
            ->get();

        $semuaCriterionIds = $daftarSubArea
            ->flatMap(fn ($subArea) => $subArea->criteria->pluck('id'))
            ->unique()
            ->values();

        $uploadedCriterionIds = CriterionSubmission::query()
            ->where('unit_id', $unitId)
            ->where('assessment_period_id', $periodeId)
            ->whereIn('criterion_id', $semuaCriterionIds)
            ->whereNotNull('file_bukti')
            ->where('file_bukti', '!=', '')
            ->pluck('criterion_id')
            ->unique()
            ->map(fn ($id) => (int) $id)
            ->all();

        $totalNilaiMl = 0;
        $jumlahSubAreaMlDinilai = 0;

        foreach ($daftarSubArea as $subArea) {

            $criteriaPerLevel = $subArea->criteria->groupBy(
                'maturity_level_id'
            );

            $scoreML = 0;
            $previousComplete = true;
            $totalUploadSubArea = 0;

            foreach ($levels as $level) {

                $items = $criteriaPerLevel->get(
                    $level->id,
                    collect()
                );

                $total = $items->count();

                if ($total === 0) {
                    continue;
                }

                $uploaded = $items->filter(
                    fn ($criterion) => in_array(
                        (int) $criterion->id,
                        $uploadedCriterionIds,
                        true
                    )
                )->count();

                $totalUploadSubArea += $uploaded;

                $ratio = $uploaded / $total;

                if ($previousComplete) {
                    $scoreML = ((int) $level->level - 1) + $ratio;
                }

                $previousComplete = (
                    $previousComplete
                    && $uploaded === $total
                );
            }

            $scoreML = round($scoreML, 2);

            $subArea->score_ml = $scoreML;
            $subArea->total_terunggah = $totalUploadSubArea;

            // Tetap angka 0 jika belum ada unggahan.
            // Ini diperlukan agar seluruh sub-area muncul di radar.
            $subArea->nilai_tertinggi = $scoreML;

            if (
                $subArea->criteria_count > 0
                && $totalUploadSubArea > 0
            ) {
                $totalNilaiMl += $scoreML;
                $jumlahSubAreaMlDinilai++;
            }
        }

        $totalScoreMl = $jumlahSubAreaMlDinilai > 0
            ? round(
                $totalNilaiMl / $jumlahSubAreaMlDinilai,
                2
            )
            : null;


        /*
        |--------------------------------------------------------------------------
        | KPI
        |--------------------------------------------------------------------------
        */

        $daftarKpi = KpiSubArea::query()
            ->with([
                'assessmentCriteria' => function ($query) {
                    $query->orderBy('level')
                        ->orderBy('urutan');
                },
            ])
            ->orderBy('urutan')
            ->get();

        $semuaKriteriaKpiIds = $daftarKpi
            ->flatMap(
                fn ($subArea) => $subArea->assessmentCriteria->pluck('id')
            )
            ->unique()
            ->values();

        $semuaLampiranKpi = KpiAttachment::query()
            ->where('unit_id', $unitId)
            ->where('assessment_period_id', $periodeId)
            ->whereIn(
                'kpi_assessment_criterion_unit_id',
                $semuaKriteriaKpiIds
            )
            ->whereNotNull('file_path')
            ->where('file_path', '!=', '')
            ->get()
            ->keyBy('kpi_assessment_criterion_unit_id');

        $totalNilaiKpi = 0;
        $jumlahSubAreaKpiDinilai = 0;

        foreach ($daftarKpi as $subArea) {

            $kriteria = $subArea->assessmentCriteria;

            $kriteriaPerLevel = $kriteria->groupBy(
                fn ($criterion) => (int) $criterion->level
            );

            $scoreKpi = 0;
            $levelSebelumnyaLengkap = true;

            for ($level = 1; $level <= 5; $level++) {

                $kriteriaLevel = $kriteriaPerLevel->get(
                    $level,
                    collect()
                );

                $totalKriteriaLevel = $kriteriaLevel->count();

                if ($totalKriteriaLevel === 0) {
                    continue;
                }

                $totalUploadLevel = $kriteriaLevel->filter(
                    function ($criterion) use ($semuaLampiranKpi) {

                        $lampiran = $semuaLampiranKpi->get(
                            $criterion->id
                        );

                        return $lampiran
                            && !empty($lampiran->file_path);
                    }
                )->count();

                if ($levelSebelumnyaLengkap) {

                    $scoreKpi = ($level - 1)
                        + (
                            $totalUploadLevel
                            / $totalKriteriaLevel
                        );
                }

                $levelSebelumnyaLengkap = (
                    $levelSebelumnyaLengkap
                    && $totalUploadLevel === $totalKriteriaLevel
                );
            }

            $totalLampiran = $kriteria->filter(
                function ($criterion) use ($semuaLampiranKpi) {

                    $lampiran = $semuaLampiranKpi->get(
                        $criterion->id
                    );

                    return $lampiran
                        && !empty($lampiran->file_path);
                }
            )->count();

            $totalKriteria = $kriteria->count();

            $subArea->total_lampiran = $totalLampiran;
            $subArea->total_level = $totalKriteria;

            $subArea->progres_kpi = $totalKriteria > 0
                ? min(
                    100,
                    round(
                        ($totalLampiran / $totalKriteria) * 100
                    )
                )
                : 0;

            $scoreKpi = round($scoreKpi, 2);

            $subArea->score_kpi = $scoreKpi;

            // Tetap angka 0 jika belum ada unggahan.
            $subArea->nilai_tertinggi = $scoreKpi;

            $subArea->lampiranKpi = $kriteria
                ->map(
                    fn ($criterion) => $semuaLampiranKpi->get(
                        $criterion->id
                    )
                )
                ->filter()
                ->first();

            if (
                $totalKriteria > 0
                && $totalLampiran > 0
            ) {
                $totalNilaiKpi += $scoreKpi;
                $jumlahSubAreaKpiDinilai++;
            }
        }

        $totalScoreKpi = $jumlahSubAreaKpiDinilai > 0
            ? round(
                $totalNilaiKpi / $jumlahSubAreaKpiDinilai,
                2
            )
            : null;


        /*
        |--------------------------------------------------------------------------
        | RIWAYAT REKAP SEMESTER
        |--------------------------------------------------------------------------
        */

        $riwayatSemester = SemesterScoreSnapshot::query()
            ->where('unit_id', $unitId)
            ->orderBy('tahun')
            ->orderBy('semester')
            ->get();

        $semesterLabels = $riwayatSemester
            ->map(
                fn ($row) => 'Sem ' . $row->semester . ' ' . $row->tahun
            )
            ->values();

        $nilaiRataRataSemester = $riwayatSemester
            ->map(
                fn ($row) => round(
                    (
                        (float) $row->nilai_ml
                        + (float) $row->nilai_kpi
                    ) / 2,
                    2
                )
            )
            ->values();


        /*
        |--------------------------------------------------------------------------
        | DATA RADAR ML
        |--------------------------------------------------------------------------
        |
        | Seluruh sub-area ditampilkan.
        | Sub-area tanpa unggahan memiliki skor 0.
        |
        */

        $radarMl = $daftarSubArea
            ->map(function ($subArea) {

                return [
                    'label' => $subArea->nama_sub_area
                        ?? $subArea->nama
                        ?? $subArea->nama_area
                        ?? 'Sub Area',

                    'score' => (float) ($subArea->score_ml ?? 0),
                ];

            })
            ->values();


        /*
        |--------------------------------------------------------------------------
        | DATA RADAR KPI
        |--------------------------------------------------------------------------
        */

        $radarKpi = $daftarKpi
            ->map(function ($subArea) {

                return [
                    'label' => $subArea->nama_sub_area
                        ?? $subArea->nama
                        ?? $subArea->nama_area
                        ?? 'Sub Area',

                    'score' => (float) ($subArea->score_kpi ?? 0),
                ];

            })
            ->values();


        /*
        |--------------------------------------------------------------------------
        | NILAI UNTUK GRAFIK
        |--------------------------------------------------------------------------
        */

        $nilaiMLSekarang = $totalScoreMl;
        $nilaiKPISekarang = $totalScoreKpi;


        /*
        |--------------------------------------------------------------------------
        | KIRIM DATA KE VIEW
        |--------------------------------------------------------------------------
        */

        $notifikasiTerbaru = auth()->user()->notifications()->latest()->take(5)->get();
        $jumlahNotifikasiBelumDibaca = auth()->user()->unreadNotifications()->count();

        return view('Unit.dashboardUnit', compact(
            'namaUnit',
            'daftarPeriode',
            'selectedPeriod',
            'periodeId',
            'canUpload',
            'daftarSubArea',
            'daftarKpi',
            'totalScoreMl',
            'totalScoreKpi',
            'jumlahSubAreaMlDinilai',
            'jumlahSubAreaKpiDinilai',
            'riwayatSemester',
            'semesterLabels',
            'nilaiRataRataSemester',
            'radarMl',
            'radarKpi',
            'nilaiMLSekarang',
            'nilaiKPISekarang',
            'notifikasiTerbaru',
            'jumlahNotifikasiBelumDibaca'
        ));

    })->name('dashboardUnit');


    // NOTIFIKASI UNIT
    Route::get('/unit/notifikasi', [UnitNotificationController::class, 'index'])
        ->name('unit.notifications.index');
    Route::post('/unit/notifikasi/{id}/read', [UnitNotificationController::class, 'markAsRead'])
        ->name('unit.notifications.read');
    Route::post('/unit/notifikasi/read-all', [UnitNotificationController::class, 'markAllAsRead'])
        ->name('unit.notifications.readAll');

    /*
    |--------------------------------------------------------------------------
    | PENILAIAN KPI UNIT
    |--------------------------------------------------------------------------
    */

    Route::get('/Unit/penilaianKpi/{id}', [
        KpiAssessmentController::class,
        'show'
    ])->name('Unit.penilaianKpi');

    Route::post('/Unit/penilaianKpi/{id}', [
        KpiAssessmentController::class,
        'store'
    ])->name('Unit.penilaianKpi.store');


    /*
    |--------------------------------------------------------------------------
    | UPLOAD & HAPUS LAMPIRAN KPI
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/Unit/kpi/{subAreaId}/kriteria/{criterionId}/upload',
        [KpiAttachmentController::class, 'store']
    )->name('Unit.kpi.upload');

    Route::delete(
        '/Unit/kpi/{subAreaId}/kriteria/{criterionId}/hapus',
        [KpiAttachmentController::class, 'hapus']
    )->name('Unit.kpi.hapus');


    /*
    |--------------------------------------------------------------------------
    | BUKTI KRITERIA MATURITY LEVEL
    |--------------------------------------------------------------------------
    */

    Route::prefix('Unit')->name('Unit.')->group(function () {

        Route::get('/submissions', [
            CriterionSubmissionController::class,
            'index'
        ])->name('submissions.index');

        Route::post('/submissions/{criterionId}', [
            CriterionSubmissionController::class,
            'store'
        ])->name('submissions.store');

        Route::delete('/submissions/{criterionId}', [
            CriterionSubmissionController::class,
            'destroy'
        ])->name('submissions.destroy');
    });


    /*
    |--------------------------------------------------------------------------
    | PENILAIAN MATURITY LEVEL UNIT
    |--------------------------------------------------------------------------
    */

    Route::get('/Unit/penilaian/{id}', [
        PenilaianLevelController::class,
        'show'
    ])->name('Unit.penilaian');

    Route::post(
        '/Unit/penilaian/{id}/kriteria/{kriteria}/upload',
        [PenilaianLevelController::class, 'upload']
    )->name('Unit.penilaian.upload');

    Route::delete(
        '/Unit/penilaian/{id}/kriteria/{kriteria}/hapus',
        [PenilaianLevelController::class, 'hapus']
    )->name('Unit.penilaian.hapus');


    /*
    |--------------------------------------------------------------------------
    | HALAMAN DETAIL KPI
    |--------------------------------------------------------------------------
    */

    Route::get('/detailKpi', function () {
        return view('Unit.detailKpi');
    })->name('detailKpi');


    /*
    |--------------------------------------------------------------------------
    | LENGKAPI BUKTI - DATA DUMMY
    |--------------------------------------------------------------------------
    */

    Route::get('/lengkapiBukti', function () {

        $namaUnit = auth()->user()->unit?->nama_unit ?? 'Unit';

        $subAreas = [
            [
                'nama' => 'Catalogue',
                'area' => 'Inventory',
                'score' => 2.2,
                'kriteria' => [
                    ['nama' => 'Data katalog terdokumentasi dalam SIT'],
                    ['nama' => 'Katalog material memiliki kode dan deskripsi yang seragam'],
                    ['nama' => 'Pemutakhiran katalog dilakukan secara berkala'],
                    ['nama' => 'Penanggung jawab pengelolaan katalog telah ditetapkan'],
                    ['nama' => 'Kualitas data katalog dievaluasi dan ditindaklanjuti'],
                ],
            ],
            [
                'nama' => 'Mengelola Permintaan Penyediaan Barang dan Jasa',
                'area' => 'Inventory',
                'score' => 3.1,
                'kriteria' => [
                    ['nama' => 'Prosedur pengelolaan permintaan telah disahkan'],
                    ['nama' => 'Permintaan diverifikasi sebelum diproses'],
                    ['nama' => 'Dokumen permintaan terdokumentasi dengan baik'],
                ],
            ],
            [
                'nama' => 'Setting Minimum Stock',
                'area' => 'Inventory',
                'score' => 3.8,
                'kriteria' => [
                    ['nama' => 'Minimum stock ditetapkan untuk setiap item'],
                    ['nama' => 'Minimum stock ditinjau secara berkala'],
                ],
            ],
            [
                'nama' => 'Persediaan dan Perputaran Material',
                'area' => 'Inventory',
                'score' => 2.9,
                'kriteria' => [
                    ['nama' => 'Perputaran material dipantau secara berkala'],
                    ['nama' => 'Laporan perputaran material tersedia'],
                ],
            ],
            [
                'nama' => 'Mengevaluasi dan Membina Kinerja Penyedia',
                'area' => 'Procurement',
                'score' => 3.7,
                'kriteria' => [
                    ['nama' => 'Evaluasi kinerja penyedia dilakukan berkala'],
                    ['nama' => 'Hasil evaluasi ditindaklanjuti'],
                ],
            ],
            [
                'nama' => 'Monitoring, Pengendalian dan Purchase Effectiveness',
                'area' => 'Procurement',
                'score' => 2.6,
                'kriteria' => [
                    ['nama' => 'Monitoring purchase effectiveness dilakukan'],
                    ['nama' => 'Laporan pengendalian tersedia'],
                ],
            ],
            [
                'nama' => 'Implementasi Sistem Kontrak Payung',
                'area' => 'Procurement',
                'score' => 1.8,
                'kriteria' => [
                    ['nama' => 'Sistem kontrak payung telah diimplementasikan'],
                    ['nama' => 'Dokumen kontrak payung tersedia'],
                ],
            ],
            [
                'nama' => 'Pengelolaan Penerimaan dan Pengeluaran Barang',
                'area' => 'Gudang',
                'score' => 4.1,
                'kriteria' => [
                    ['nama' => 'Prosedur penerimaan barang terdokumentasi'],
                    ['nama' => 'Prosedur pengeluaran barang terdokumentasi'],
                ],
            ],
            [
                'nama' => 'Administrasi & Pengelolaan Barang',
                'area' => 'Gudang',
                'score' => 3.4,
                'kriteria' => [
                    ['nama' => 'Administrasi barang tertata dengan baik'],
                    ['nama' => 'Laporan administrasi tersedia berkala'],
                ],
            ],
            [
                'nama' => 'Stock Opname',
                'area' => 'Gudang',
                'score' => 3.9,
                'kriteria' => [
                    ['nama' => 'Stock opname dilakukan secara berkala'],
                    ['nama' => 'Hasil stock opname terdokumentasi'],
                ],
            ],
        ];

        return view('Unit.lengkapiBukti', compact(
            'namaUnit',
            'subAreas'
        ));

    })->name('lengkapiBukti');


    /*
    |--------------------------------------------------------------------------
    | RIWAYAT KPI - DATA DUMMY
    |--------------------------------------------------------------------------
    */

    Route::get('/riwayatKpi', function (Request $request) {

        $namaUnit = auth()->user()->unit?->nama_unit ?? 'Unit';

        $filterBulan = $request->query('bulan', 'Semua');
        $filterTahun = $request->query('tahun', '2026');

        $semuaDokumen = [
            (object) [
                'id' => 1,
                'nama_file' => 'Laporan KPI SCM Juni 2026.xlsx',
                'ukuran' => '2.4 MB',
                'tanggal_unggah' => '28 Jun 2026, 14.32',
                'bulan' => 'Juni',
                'tahun' => '2026',
                'periode' => 'Juni 2026',
                'tipe' => 'excel',
                'status' => 'Disetujui',
            ],
            (object) [
                'id' => 2,
                'nama_file' => 'Laporan KPI SCM Mei 2026.xlsx',
                'ukuran' => '2.1 MB',
                'tanggal_unggah' => '30 Mei 2026, 09.18',
                'bulan' => 'Mei',
                'tahun' => '2026',
                'periode' => 'Mei 2026',
                'tipe' => 'excel',
                'status' => 'Revisi',
            ],
            (object) [
                'id' => 3,
                'nama_file' => 'Realisasi KPI Logistik April 2026.pdf',
                'ukuran' => '1.8 MB',
                'tanggal_unggah' => '29 Apr 2026, 16.45',
                'bulan' => 'April',
                'tahun' => '2026',
                'periode' => 'April 2026',
                'tipe' => 'pdf',
                'status' => 'Disetujui',
            ],
            (object) [
                'id' => 4,
                'nama_file' => 'Laporan KPI SCM Maret 2026.xlsx',
                'ukuran' => '2.2 MB',
                'tanggal_unggah' => '27 Mar 2026, 11.06',
                'bulan' => 'Maret',
                'tahun' => '2026',
                'periode' => 'Maret 2026',
                'tipe' => 'excel',
                'status' => 'Menunggu Review',
            ],
        ];

        $dokumen = collect($semuaDokumen)->filter(
            function ($doc) use ($filterBulan, $filterTahun) {

                $matchBulan = (
                    $filterBulan === 'Semua'
                    || $doc->bulan === $filterBulan
                );

                return $matchBulan
                    && $doc->tahun === $filterTahun;
            }
        );

        return view('Unit.riwayatKpi', compact(
            'namaUnit',
            'dokumen',
            'filterBulan',
            'filterTahun'
        ));

    })->name('riwayatKpi');


    /*
    |--------------------------------------------------------------------------
    | DETAIL RIWAYAT KPI - DATA DUMMY
    |--------------------------------------------------------------------------
    */

    Route::get('/riwayatKpi/{id}', function ($id) {

        $namaUnit = auth()->user()->unit?->nama_unit ?? 'Unit';

        $detail = (object) [
            'id' => $id,
            'nama_file' => 'Laporan KPI SCM Mei 2026.xlsx',
            'periode' => 'Mei 2026',
            'tanggal_unggah' => '30 Mei 2026, 09.18',
            'status' => 'Revisi',
            'catatan_admin' => 'Foto bukti untuk sub area Stock Opname kurang jelas, mohon diunggah ulang.',
            'rincian_skor' => [
                ['sub_area' => 'Catalogue', 'skor' => 2.2, 'keterangan' => 'Sesuai'],
                ['sub_area' => 'Mengelola Permintaan Penyediaan Barang dan Jasa', 'skor' => 3.1, 'keterangan' => 'Sesuai'],
                ['sub_area' => 'Setting Minimum Stock', 'skor' => 3.8, 'keterangan' => 'Sesuai'],
                ['sub_area' => 'Persediaan dan Perputaran Material', 'skor' => 2.9, 'keterangan' => 'Sesuai'],
                ['sub_area' => 'Mengevaluasi dan Membina Kinerja Penyedia', 'skor' => 3.7, 'keterangan' => 'Sesuai'],
                ['sub_area' => 'Monitoring, Pengendalian dan Purchase Effectiveness', 'skor' => 2.6, 'keterangan' => 'Sesuai'],
                ['sub_area' => 'Implementasi Sistem Kontrak Payung', 'skor' => 1.8, 'keterangan' => 'Sesuai'],
                ['sub_area' => 'Pengelolaan Penerimaan dan Pengeluaran Barang', 'skor' => 4.1, 'keterangan' => 'Sesuai'],
                ['sub_area' => 'Administrasi & Pengelolaan Barang', 'skor' => 3.4, 'keterangan' => 'Sesuai'],
                ['sub_area' => 'Stock Opname', 'skor' => 0.0, 'keterangan' => 'Perlu Revisi'],
            ],
        ];

        return view('Unit.detailKpi', compact(
            'namaUnit',
            'detail'
        ));

    })->name('detailKpi.riwayat');

});


/*
|--------------------------------------------------------------------------
| FITUR ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/dashboardAdminNew', [
        DashboardAdminNewController::class,
        'index'
    ])->name('dashboardAdminNew');

    Route::get('/dashboarML', [
        DashboardAdminController::class,
        'index'
    ])->name('dashboardVerifikasiML');

    Route::get('/dashboardVerifikasiKPI', [
        DashboardKpiController::class,
        'index'
    ])->name('dashboardVerifikasiKPI');

    Route::post('/dashboard-admin/target', [
        DashboardAdminController::class,
        'updateTarget'
    ])->name('dashboardAdmin.updateTarget');


    /*
     * MANAJEMEN UNIT
     */

    Route::get('/manajemenUnit', [
        ManajemenUnitController::class,
        'index'
    ])->name('manajemenUnit.index');

    Route::post('/manajemenUnit', [
        ManajemenUnitController::class,
        'store'
    ])->name('manajemenUnit.store');

    Route::put('/manajemenUnit/{unit}', [
        ManajemenUnitController::class,
        'update'
    ])->name('manajemenUnit.update');

    Route::patch('/manajemenUnit/{unit}/status', [
        ManajemenUnitController::class,
        'toggleStatus'
    ])->name('manajemenUnit.toggleStatus');


    /*
     * VERIFIKASI MATURITY LEVEL
     */

    Route::get('/admin/unit/{unit}/verifikasi', [
        VerifikasiUnitController::class,
        'show'
    ])->name('admin.unit.verifikasi');

    Route::get('/verifikasiMLUnit', [
        VerifikasiUnitController::class,
        'index'
    ])->name('verifikasiMLUnit');

    Route::post('/semester-recap', [
        SemesterRecapController::class,
        'store'
    ])->name('semesterRecap.store');

    Route::post('/verifikasiMLUnit/{criterion}/status', [
        VerifikasiUnitController::class,
        'updateStatus'
    ])->name('verifikasiMLUnit.updateStatus');

    Route::post('/verifikasiMLUnit/{criterion}/catatan', [
        VerifikasiUnitController::class,
        'updateCatatan'
    ])->name('verifikasiMLUnit.updateCatatan');

    Route::get('/verifikasiMLUnit/{submission}/download', [
        VerifikasiUnitController::class,
        'download'
    ])->name('verifikasiMLUnit.download');


    /*
     * VERIFIKASI KPI
     */

    Route::get('/verifikasiKPI/unit/{unitId}', [
        VerifikasiKpiController::class,
        'show'
    ])->name('verifikasiKPI.show');

    Route::post('/verifikasiKPI/{id}/status', [
        VerifikasiKpiController::class,
        'updateStatus'
    ])->name('verifikasiKPI.updateStatus');

    Route::post('/verifikasiKPI/{id}/catatan', [
        VerifikasiKpiController::class,
        'updateCatatan'
    ])->name('verifikasiKPI.updateCatatan');

    Route::get('/verifikasiKPI/{id}/download', [
        VerifikasiKpiController::class,
        'download'
    ])->name('verifikasiKPI.download');

});
