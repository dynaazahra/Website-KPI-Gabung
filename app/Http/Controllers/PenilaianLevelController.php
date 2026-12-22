<?php

namespace App\Http\Controllers;

use App\Models\AssessmentPeriod;
use App\Models\SubArea;
use App\Models\Criterion;
use App\Models\CriterionSubmission;
use App\Models\MaturityLevel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PenilaianLevelController extends Controller
{
    /**
     * Memastikan pengguna merupakan akun Unit.
     */
    private function getUnitUser()
    {
        $user = Auth::user();

        abort_unless(
            $user && $user->role === 'unit' && $user->unit_id,
            403,
            'Akun tidak memiliki akses ke halaman ini.'
        );

        return $user;
    }

    /**
     * Memastikan Sub Area tersedia.
     */
    private function getSubAreaUnit($id, $user): SubArea
    {
        abort_unless(
            $user && $user->role === 'unit' && $user->unit_id,
            403,
            'Akun tidak memiliki akses ke halaman ini.'
        );

        return SubArea::findOrFail($id);
    }

    /**
     * Mengambil periode yang dipilih.
     *
     * Urutan fallback:
     * 1. Periode dari parameter URL.
     * 2. Periode triwulan yang aktif.
     * 3. Periode triwulan terbaru.
     * 4. Arsip sebelum sistem triwulan.
     */
    private function getSelectedPeriod(Request $request): ?AssessmentPeriod
    {
        $periodeId = $request->query('periode');

        if ($periodeId !== null && ctype_digit((string) $periodeId)) {
            $period = AssessmentPeriod::find((int) $periodeId);

            if ($period) {
                return $period;
            }
        }

        $activePeriod = AssessmentPeriod::query()
            ->where('jenis', 'triwulan')
            ->where('status', 'aktif')
            ->orderByDesc('tahun')
            ->orderByDesc('triwulan')
            ->first();

        if ($activePeriod) {
            return $activePeriod;
        }

        $latestPeriod = AssessmentPeriod::query()
            ->where('jenis', 'triwulan')
            ->orderByDesc('tahun')
            ->orderByDesc('triwulan')
            ->first();

        if ($latestPeriod) {
            return $latestPeriod;
        }

        return AssessmentPeriod::query()
            ->where('jenis', 'arsip')
            ->first();
    }

    /**
     * Mengambil periode yang boleh digunakan untuk upload.
     *
     * Periode harus:
     * - Dikirim melalui form.
     * - Berjenis triwulan.
     * - Berstatus aktif.
     */
    private function getWritablePeriod(Request $request): AssessmentPeriod
    {
        $periodeId = $request->input('periode');

        abort_if(
            $periodeId === null || !ctype_digit((string) $periodeId),
            403,
            'Periode penilaian tidak ditemukan. Silakan kembali ke dashboard.'
        );

        $period = AssessmentPeriod::query()
            ->where('id', (int) $periodeId)
            ->where('jenis', 'triwulan')
            ->where('status', 'aktif')
            ->first();

        abort_if(
            !$period,
            403,
            'Periode ini tidak aktif. Upload dan perubahan dokumen tidak diperbolehkan.'
        );

        return $period;
    }

    /**
     * Query submission berdasarkan unit dan periode.
     */
    private function submissionQuery(int $unitId, int $periodeId)
    {
        return CriterionSubmission::query()
            ->where('unit_id', $unitId)
            ->where('assessment_period_id', $periodeId);
    }

    /**
     * Menghitung progres seluruh level pada satu Sub Area.
     *
     * Progres hanya dihitung berdasarkan unit dan periode
     * yang sedang dipilih.
     */
    private function hitungProgres(
        SubArea $subArea,
        int $unitId,
        int $periodeId
    ): array {
        $levels = MaturityLevel::query()
            ->orderBy('level')
            ->get();

        $criteria = Criterion::query()
            ->where('sub_area_id', $subArea->id)
            ->orderBy('urutan')
            ->get()
            ->groupBy('maturity_level_id');

        $criterionIds = $criteria
            ->flatten()
            ->pluck('id');

        $uploadedIds = $this->submissionQuery($unitId, $periodeId)
            ->whereIn('criterion_id', $criterionIds)
            ->whereNotNull('file_bukti')
            ->where('file_bukti', '!=', '')
            ->pluck('criterion_id')
            ->unique()
            ->all();

        $tabs = [];
        $previousComplete = true;
        $scoreML = 0;

        foreach ($levels as $level) {
            $items = $criteria->get($level->id, collect());

            $total = $items->count();

            $uploaded = $items->filter(
                fn ($criterion) => in_array(
                    $criterion->id,
                    $uploadedIds
                )
            )->count();

            $canAccess = $previousComplete;

            $ratio = $total > 0
                ? $uploaded / $total
                : 0;

            $value = $canAccess
                ? ((int) $level->level - 1) + $ratio
                : 0;

            // Level tanpa kriteria tidak mengunci level berikutnya.
            $complete = $total === 0 || $uploaded === $total;

            $tabs[] = [
                'id' => $level->id,
                'level' => (int) $level->level,
                'nama_level' => $level->nama_level,
                'total' => $total,
                'uploaded' => $uploaded,
                'value' => $value,
                'can_access' => $canAccess,
                'complete' => $complete,
                'criteria' => $items,
            ];

            if ($canAccess && $total > 0) {
                $scoreML = $value;
            }

            $previousComplete = $previousComplete && $complete;
        }

        return [
            'tabs' => $tabs,
            'score_ml' => round($scoreML, 2),
        ];
    }

    /**
     * Memeriksa kelengkapan kriteria sebelumnya
     * dalam level yang sama berdasarkan unit dan periode.
     */
    private function kriteriaSebelumnyaLengkap(
        SubArea $subArea,
        int $unitId,
        int $periodeId,
        Criterion $criterion
    ): bool {
        $previousCriteria = Criterion::query()
            ->where('sub_area_id', $subArea->id)
            ->where('maturity_level_id', $criterion->maturity_level_id)
            ->where('urutan', '<', $criterion->urutan)
            ->orderBy('urutan')
            ->get();

        foreach ($previousCriteria as $previousCriterion) {
            $hasFile = $this->submissionQuery($unitId, $periodeId)
                ->where('criterion_id', $previousCriterion->id)
                ->whereNotNull('file_bukti')
                ->where('file_bukti', '!=', '')
                ->exists();

            if (!$hasFile) {
                return false;
            }
        }

        return true;
    }

    /**
     * Redirect ke halaman penilaian dengan mempertahankan
     * Sub Area, level, dan periode.
     */
    private function redirectPenilaian(
        SubArea $subArea,
        $level,
        ?int $periodeId
    ) {
        return redirect()->route('Unit.penilaian', [
            'id' => $subArea->id,
            'level' => $level,
            'periode' => $periodeId,
        ]);
    }

    /**
     * Halaman penilaian maturity level.
     */
    public function show(Request $request, $id)
    {
        $user = $this->getUnitUser();

        $subArea = $this->getSubAreaUnit($id, $user);

        $unitId = (int) $user->unit_id;

        // Ambil periode yang sedang dipilih.
        $selectedPeriod = $this->getSelectedPeriod($request);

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

        // Hitung progres berdasarkan periode yang dipilih.
        $progress = $this->hitungProgres(
            $subArea,
            $unitId,
            $periodeId
        );

        $levelTabs = $progress['tabs'];

        // Data sidebar seluruh Sub Area.
        $subAreas = SubArea::query()
            ->orderBy('urutan')
            ->get()
            ->map(function (SubArea $item) use ($unitId, $periodeId) {
                $itemProgress = $this->hitungProgres(
                    $item,
                    $unitId,
                    $periodeId
                );

                return [
                    'id' => $item->id,
                    'nama_sub_area' => $item->nama_sub_area,
                    'score' => $itemProgress['score_ml'],
                ];
            });

        // Pilih level berdasarkan URL.
        $requestedLevel = $request->query('level');

        if ($requestedLevel !== null) {
            $selectedLevel = collect($levelTabs)->firstWhere(
                'level',
                (int) $requestedLevel
            );

            if (!$selectedLevel) {
                return $this->redirectPenilaian(
                    $subArea,
                    1,
                    $periodeId
                )->with(
                    'error',
                    'Level yang dipilih tidak ditemukan.'
                );
            }
        } else {
            // Pilih level pertama yang dapat diakses dan belum selesai.
            $selectedLevel = collect($levelTabs)->first(
                fn ($tab) => $tab['can_access'] && !$tab['complete']
            );

            // Jika semua level selesai, tampilkan level terakhir.
            if (!$selectedLevel) {
                $selectedLevel = collect($levelTabs)->last();
            }
        }

        abort_if(
            !$selectedLevel,
            404,
            'Data level tidak ditemukan.'
        );

        $levelModel = MaturityLevel::findOrFail(
            $selectedLevel['id']
        );

        $levelCanAccess = (bool) $selectedLevel['can_access'];

        // Ambil submission khusus unit, periode, dan level terpilih.
        $criterionIds = $selectedLevel['criteria']->pluck('id');

        $submissions = $this->submissionQuery($unitId, $periodeId)
            ->whereIn('criterion_id', $criterionIds)
            ->get()
            ->keyBy('criterion_id');

        $sequenceComplete = true;

        $kriteria = $selectedLevel['criteria']
            ->sortBy('urutan')
            ->values()
            ->map(function ($criterion) use (
                $submissions,
                &$sequenceComplete,
                $levelCanAccess,
                $canUpload
            ) {
                $submission = $submissions->get($criterion->id);

                $hasFile = $submission
                    && !empty($submission->file_bukti);

                $statusVerifikasi = $hasFile
                    ? $submission->status_verifikasi
                    : null;

                // Kriteria dapat diunggah jika:
                // 1. Periode aktif.
                // 2. Level dapat diakses.
                // 3. Kriteria sebelumnya sudah memiliki dokumen.
                // 4. Belum ada dokumen atau dokumen ditolak.
                $isRejected = $statusVerifikasi === 'tidak_sesuai';

                $canManageExisting = (
                    $canUpload
                    && $levelCanAccess
                    && $hasFile
                    && $isRejected
                );

                $canUploadCriterion = (
                    $canUpload
                    && $levelCanAccess
                    && $sequenceComplete
                    && (!$hasFile || $isRejected)
                );

                $canPreview = $hasFile;

                // Kriteria berikutnya terbuka jika dokumen sebelumnya ada.
                $sequenceComplete = $sequenceComplete && $hasFile;

                return (object) [
                    'id' => $criterion->id,
                    'no' => $criterion->urutan,
                    'nama_kriteria' => $criterion->nama_kriteria,
                    'judul' => $criterion->nama_kriteria,
                    'deskripsi' => $criterion->deskripsi,

                    'status' => $canUploadCriterion
                        ? 'terbuka'
                        : 'terkunci',

                    'can_upload' => $canUploadCriterion,
                    'can_preview' => $canPreview,
                    'can_edit' => $canManageExisting,
                    'can_delete' => $canManageExisting,

                    'indeks_dokumen' => $hasFile ? 1 : 0,

                    'catatan' => $hasFile
                        ? ($submission->catatan_admin ?? '')
                        : '',

                    'file' => $hasFile
                        ? basename($submission->file_bukti)
                        : null,

                    'file_path' => $hasFile
                        ? $submission->file_bukti
                        : null,

                    'status_verifikasi' => $statusVerifikasi,
                ];
            });

        // Data penilaian untuk Blade.
        $penilaian = (object) [
            'sub_area' => $subArea->nama_sub_area,
            'kode' => $subArea->kode_sub_area ?? '',
            'deskripsi' => $subArea->deskripsi ?? '',
            'score_ml' => $progress['score_ml'],
            'nilai_level' => $selectedLevel['value'],
            'jumlah_kriteria' => $selectedLevel['total'],
            'jumlah_terunggah' => $selectedLevel['uploaded'],
            'kriteria' => $kriteria,
            'kriteria_level' => $kriteria,
        ];

        $namaUnit = $user->unit->nama_unit ?? 'Unit Pengguna';

        // Data level untuk Blade.
        $levels = collect($levelTabs)->map(function ($level) {
            $level['jumlah_kriteria'] = $level['total'];
            $level['jumlah_terunggah'] = $level['uploaded'];

            return $level;
        });

        return view('Unit.penilaianLevel', compact(
            'namaUnit',
            'subAreas',
            'penilaian',
            'subArea',
            'levels',
            'levelTabs',
            'selectedLevel',
            'levelModel',
            'selectedPeriod',
            'periodeId',
            'canUpload'
        ));
    }

    /**
     * Upload dokumen baru atau revisi dokumen yang ditolak.
     */
    public function upload(Request $request, $id, $kriteria)
    {
        $user = $this->getUnitUser();

        $subArea = $this->getSubAreaUnit($id, $user);

        $unitId = (int) $user->unit_id;

        // Pastikan periode yang dikirim benar-benar aktif.
        $period = $this->getWritablePeriod($request);

        $periodeId = (int) $period->id;

        // Pastikan kriteria milik Sub Area yang dipilih.
        $criterion = Criterion::query()
            ->where('sub_area_id', $subArea->id)
            ->where('id', $kriteria)
            ->firstOrFail();

        $level = MaturityLevel::findOrFail(
            $criterion->maturity_level_id
        );

        // Hitung progres pada periode yang sama.
        $progress = $this->hitungProgres(
            $subArea,
            $unitId,
            $periodeId
        );

        $levelProgress = collect($progress['tabs'])->firstWhere(
            'id',
            $level->id
        );

        if (!$levelProgress || !$levelProgress['can_access']) {
            return $this->redirectPenilaian(
                $subArea,
                $level->level,
                $periodeId
            )->with(
                'error',
                'Level masih terkunci. Lengkapi seluruh dokumen pada level sebelumnya terlebih dahulu.'
            );
        }

        // Cari submission hanya pada unit dan periode ini.
        $submission = $this->submissionQuery($unitId, $periodeId)
            ->where('criterion_id', $criterion->id)
            ->first();

        $hasExistingFile = $submission
            && !empty($submission->file_bukti);

        // Dokumen yang sudah disetujui atau masih menunggu
        // tidak boleh diganti oleh Unit.
        if ($hasExistingFile) {
            if ($submission->status_verifikasi === 'sesuai') {
                return $this->redirectPenilaian(
                    $subArea,
                    $level->level,
                    $periodeId
                )->with(
                    'error',
                    'Dokumen yang sudah disetujui tidak dapat diganti.'
                );
            }

            if ($submission->status_verifikasi !== 'tidak_sesuai') {
                return $this->redirectPenilaian(
                    $subArea,
                    $level->level,
                    $periodeId
                )->with(
                    'error',
                    'Dokumen sedang menunggu verifikasi dan belum dapat diganti.'
                );
            }
        }

        // Periksa urutan kriteria untuk dokumen baru.
        if (
            !$hasExistingFile
            && !$this->kriteriaSebelumnyaLengkap(
                $subArea,
                $unitId,
                $periodeId,
                $criterion
            )
        ) {
            return $this->redirectPenilaian(
                $subArea,
                $level->level,
                $periodeId
            )->with(
                'error',
                'Unggah dokumen kriteria sebelumnya terlebih dahulu.'
            );
        }

        // Validasi file maksimal 50 MB.
        $request->validate([
            'file_bukti' => [
                'required',
                'file',
                'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png',
                'max:51200',
            ],
        ], [
            'file_bukti.required' => 'Pilih dokumen terlebih dahulu.',
            'file_bukti.file' => 'File yang diunggah tidak valid.',
            'file_bukti.mimes' => 'Format file tidak didukung. Gunakan PDF, Word, Excel, JPG, JPEG, atau PNG.',
            'file_bukti.max' => 'Ukuran file maksimal 50 MB.',
        ]);

        $file = $request->file('file_bukti');

        // Bersihkan nama file.
        $originalName = basename($file->getClientOriginalName());

        $originalName = preg_replace(
            '/[^A-Za-z0-9._ -]/u',
            '_',
            $originalName
        );

        $originalName = trim($originalName);

        if (
            $originalName === ''
            || $originalName === '.'
            || $originalName === '..'
        ) {
            $originalName = 'dokumen.' . $file->getClientOriginalExtension();
        }

        // Folder dipisahkan berdasarkan unit dan periode.
        $folder = 'bukti-kriteria/' . $unitId . '/' . $periodeId;

        $name = pathinfo($originalName, PATHINFO_FILENAME);
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);

        $fileName = $originalName;
        $counter = 1;

        while (Storage::disk('public')->exists($folder . '/' . $fileName)) {
            $fileName = $name . ' (' . $counter . ')';

            if ($extension !== '') {
                $fileName .= '.' . $extension;
            }

            $counter++;
        }

        // Simpan file baru.
        $path = $file->storeAs(
            $folder,
            $fileName,
            'public'
        );

        if (!$path) {
            return $this->redirectPenilaian(
                $subArea,
                $level->level,
                $periodeId
            )->with(
                'error',
                'File gagal disimpan. Silakan coba kembali.'
            );
        }

        $oldPath = $hasExistingFile
            ? $submission->file_bukti
            : null;

        try {
            // Simpan dengan kunci unit + kriteria + periode.
            DB::transaction(function () use (
                $unitId,
                $periodeId,
                $criterion,
                $path
            ) {
                CriterionSubmission::updateOrCreate(
                    [
                        'unit_id' => $unitId,
                        'criterion_id' => $criterion->id,
                        'assessment_period_id' => $periodeId,
                    ],
                    [
                        'file_bukti' => $path,
                        'status_verifikasi' => 'menunggu',
                        'catatan_admin' => null,
                    ]
                );
            });
        } catch (\Throwable $e) {
            // Jika penyimpanan database gagal, hapus file baru.
            Storage::disk('public')->delete($path);

            throw $e;
        }

        // File lama baru dihapus setelah database berhasil diperbarui.
        if ($oldPath && $oldPath !== $path) {
            Storage::disk('public')->delete($oldPath);
        }

        return $this->redirectPenilaian(
            $subArea,
            $level->level,
            $periodeId
        )->with(
            'success',
            'Dokumen berhasil diunggah.'
        );
    }

    /**
     * Menghapus lampiran yang ditolak.
     *
     * Data submission tetap disimpan agar riwayat periode
     * tidak terhapus.
     */
    public function hapus(Request $request, $id, $kriteria)
    {
        $user = $this->getUnitUser();

        $subArea = $this->getSubAreaUnit($id, $user);

        $unitId = (int) $user->unit_id;

        // Penghapusan hanya boleh dilakukan pada periode aktif.
        $period = $this->getWritablePeriod($request);

        $periodeId = (int) $period->id;

        $criterion = Criterion::query()
            ->where('sub_area_id', $subArea->id)
            ->where('id', $kriteria)
            ->firstOrFail();

        $level = MaturityLevel::findOrFail(
            $criterion->maturity_level_id
        );

        $progress = $this->hitungProgres(
            $subArea,
            $unitId,
            $periodeId
        );

        $levelProgress = collect($progress['tabs'])->firstWhere(
            'id',
            $level->id
        );

        if (!$levelProgress || !$levelProgress['can_access']) {
            return $this->redirectPenilaian(
                $subArea,
                $level->level,
                $periodeId
            )->with(
                'error',
                'Level masih terkunci. Lengkapi level sebelumnya terlebih dahulu.'
            );
        }

        // Cari submission khusus unit, kriteria, dan periode.
        $submission = $this->submissionQuery($unitId, $periodeId)
            ->where('criterion_id', $criterion->id)
            ->first();

        if (!$submission || empty($submission->file_bukti)) {
            return $this->redirectPenilaian(
                $subArea,
                $level->level,
                $periodeId
            )->with(
                'error',
                'Dokumen tidak ditemukan.'
            );
        }

        // Hanya dokumen yang ditolak yang boleh dihapus.
        if ($submission->status_verifikasi !== 'tidak_sesuai') {
            return $this->redirectPenilaian(
                $subArea,
                $level->level,
                $periodeId
            )->with(
                'error',
                'Hanya dokumen yang berstatus tidak sesuai yang dapat dihapus atau direvisi.'
            );
        }

        $oldPath = $submission->file_bukti;

        // Kosongkan lampiran tanpa menghapus data submission.
        $submission->update([
            'file_bukti' => null,
            'status_verifikasi' => 'menunggu',
            'catatan_admin' => null,
        ]);

        // Hapus file fisik setelah database berhasil diperbarui.
        Storage::disk('public')->delete($oldPath);

        return $this->redirectPenilaian(
            $subArea,
            $level->level,
            $periodeId
        )->with(
            'success',
            'Dokumen berhasil dihapus.'
        );
    }
}
