<?php

namespace App\Http\Controllers;

use App\Models\AssessmentPeriod;
use App\Models\SubArea;
use App\Models\Criterion;
use App\Models\CriterionSubmission;
use App\Models\MaturityLevel;
use App\Models\User;
use App\Notifications\UnitActivityNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class PenilaianLevelController extends Controller
{
    /**
     * Mendapatkan user unit yang sedang login.
     */
    private function getUnitUser(): User
    {
        $user = Auth::user();

        abort_unless(
            $user && $user->role === 'unit' && $user->unit_id,
            403,
            'Anda tidak memiliki akses ke halaman ini.'
        );

        return $user;
    }

    /**
     * Mendapatkan sub-area.
     */
    private function getSubAreaUnit(int $id, User $user): SubArea
    {
        return SubArea::findOrFail($id);
    }

    /**
     * Mendapatkan periode yang sedang dipilih.
     *
     * Urutan:
     * 1. Periode dari parameter periode.
     * 2. Periode triwulan yang sedang aktif.
     * 3. Periode triwulan terbaru.
     * 4. Periode arsip.
     */
    private function getSelectedPeriod(Request $request): AssessmentPeriod
    {
        $periodeId = $request->query('periode')
            ?? $request->input('periode')
            ?? $request->query('assessment_period_id')
            ?? $request->input('assessment_period_id');

        if ($periodeId) {
            return AssessmentPeriod::findOrFail($periodeId);
        }

        $periode = AssessmentPeriod::where('jenis', 'triwulan')
            ->where('status', 'aktif')
            ->orderByDesc('tahun')
            ->orderByDesc('triwulan')
            ->first();

        if (!$periode) {
            $periode = AssessmentPeriod::where('jenis', 'triwulan')
                ->orderByDesc('tahun')
                ->orderByDesc('triwulan')
                ->first();
        }

        if (!$periode) {
            $periode = AssessmentPeriod::where('jenis', 'arsip')
                ->latest('id')
                ->first();
        }

        abort_if(!$periode, 404, 'Periode penilaian belum tersedia.');

        return $periode;
    }

    /**
     * Memastikan periode dapat digunakan untuk upload.
     */
    private function getWritablePeriod(Request $request): AssessmentPeriod
    {
        $periodeId = $request->input('periode')
            ?? $request->input('assessment_period_id');

        abort_if(
            !$periodeId,
            422,
            'Periode penilaian tidak ditemukan. Silakan pilih periode terlebih dahulu.'
        );

        $periode = AssessmentPeriod::findOrFail($periodeId);

        abort_unless(
            $periode->jenis === 'triwulan' && $periode->status === 'aktif',
            403,
            'Upload hanya dapat dilakukan pada periode triwulan yang sedang aktif.'
        );

        return $periode;
    }

    /**
     * Query dokumen berdasarkan unit dan periode.
     */
    private function submissionQuery(int $unitId, int $periodeId)
    {
        return CriterionSubmission::where('unit_id', $unitId)
            ->where('assessment_period_id', $periodeId);
    }

    /**
     * Menghitung progres penilaian berdasarkan sub-area dan periode.
     */
    private function hitungProgres(
        int $unitId,
        int $subAreaId,
        int $periodeId
    ): array {
        $totalKriteria = Criterion::where('sub_area_id', $subAreaId)->count();

        $totalTerunggah = $this->submissionQuery($unitId, $periodeId)
            ->whereHas('criterion', function ($query) use ($subAreaId) {
                $query->where('sub_area_id', $subAreaId);
            })
            ->whereNotNull('file_bukti')
            ->count();

        $totalSesuai = $this->submissionQuery($unitId, $periodeId)
            ->whereHas('criterion', function ($query) use ($subAreaId) {
                $query->where('sub_area_id', $subAreaId);
            })
            ->whereNotNull('file_bukti')
            ->where('status_verifikasi', 'sesuai')
            ->count();

        $totalRevisi = $this->submissionQuery($unitId, $periodeId)
            ->whereHas('criterion', function ($query) use ($subAreaId) {
                $query->where('sub_area_id', $subAreaId);
            })
            ->whereNotNull('file_bukti')
            ->where('status_verifikasi', 'tidak_sesuai')
            ->count();

        $persentase = $totalKriteria > 0
            ? round(($totalTerunggah / $totalKriteria) * 100, 2)
            : 0;

        return [
            'totalKriteria' => $totalKriteria,
            'totalTerunggah' => $totalTerunggah,
            'totalSesuai' => $totalSesuai,
            'totalRevisi' => $totalRevisi,
            'persentase' => $persentase,
        ];
    }

    /**
     * Memeriksa apakah seluruh kriteria sebelumnya sudah diunggah.
     */
    private function kriteriaSebelumnyaLengkap(
        int $unitId,
        int $subAreaId,
        int $periodeId,
        Criterion $criterion
    ): bool {
        $kriteriaSebelumnya = Criterion::where('sub_area_id', $subAreaId)
            ->where('maturity_level_id', $criterion->maturity_level_id)
            ->where('id', '<', $criterion->id)
            ->orderBy('id')
            ->get();

        if ($kriteriaSebelumnya->isEmpty()) {
            return true;
        }

        foreach ($kriteriaSebelumnya as $item) {
            $sudahUpload = $this->submissionQuery($unitId, $periodeId)
                ->where('criterion_id', $item->id)
                ->whereNotNull('file_bukti')
                ->exists();

            if (!$sudahUpload) {
                return false;
            }
        }

        return true;
    }

    /**
     * Redirect kembali ke halaman penilaian.
     */
    private function redirectPenilaian(
        int $subAreaId,
        int $periodeId,
        $level = null
    ) {
        $parameter = [
            'id' => $subAreaId,
            'periode' => $periodeId,
        ];

        if ($level) {
            $parameter['level'] = $level;
        }

        return redirect()->route('Unit.penilaian', $parameter);
    }

    /**
     * Menampilkan halaman penilaian maturity level.
     */
    public function show(Request $request, $id)
    {
        $user = $this->getUnitUser();

        $subArea = $this->getSubAreaUnit((int) $id, $user);

        $periode = $this->getSelectedPeriod($request);
        $periodeId = $periode->id;

        $canUpload = (
            $periode->jenis === 'triwulan'
            && $periode->status === 'aktif'
        );

        $levels = MaturityLevel::orderBy('id')->get();

        $selectedLevelId = $request->query('level');

        $selectedLevel = $selectedLevelId
            ? MaturityLevel::find($selectedLevelId)
            : $levels->first();

        if (!$selectedLevel && $levels->isNotEmpty()) {
            $selectedLevel = $levels->first();
        }

        $subAreas = SubArea::orderBy('id')->get();

        $progress = $this->hitungProgres(
            $user->unit_id,
            $subArea->id,
            $periodeId
        );

        $kriteria = collect();

        if ($selectedLevel) {
            $kriteria = Criterion::where('sub_area_id', $subArea->id)
                ->where('maturity_level_id', $selectedLevel->id)
                ->orderBy('id')
                ->get()
                ->map(function ($criterion) use (
                    $user,
                    $periodeId,
                    $canUpload,
                    $subArea
                ) {
                    $submission = $this->submissionQuery(
                        $user->unit_id,
                        $periodeId
                    )
                        ->where('criterion_id', $criterion->id)
                        ->first();

                    $fileExists = $submission
                        && $submission->file_bukti
                        && Storage::disk('public')->exists(
                            $submission->file_bukti
                        );

                    $status = $submission?->status_verifikasi ?? 'belum_upload';

                    $isRevision = $status === 'tidak_sesuai';

                    $isApproved = $status === 'sesuai';

                    $isWaiting = $status === 'menunggu';

                    $previousComplete = $this->kriteriaSebelumnyaLengkap(
                        $user->unit_id,
                        $subArea->id,
                        $periodeId,
                        $criterion
                    );

                    $canUploadCriterion = (
                        $canUpload
                        && $previousComplete
                        && !$isApproved
                        && (!$isWaiting || !$fileExists)
                    );

                    $canEdit = (
                        $canUpload
                        && $isRevision
                        && $fileExists
                    );

                    $canDelete = (
                        $canUpload
                        && $isRevision
                        && $fileExists
                    );

                    $criterion->submission = $submission;
                    $criterion->file_bukti = $submission?->file_bukti;
                    $criterion->catatan_admin = $submission?->catatan_admin;
                    $criterion->status_verifikasi = $status;
                    $criterion->can_upload = $canUploadCriterion;
                    $criterion->can_edit = $canEdit;
                    $criterion->can_delete = $canDelete;
                    $criterion->file_exists = $fileExists;
                    $criterion->is_revision = $isRevision;
                    $criterion->is_approved = $isApproved;
                    $criterion->is_waiting = $isWaiting;

                    return $criterion;
                });
        }

        $totalScore = $progress['totalKriteria'] > 0
            ? round(
                ($progress['totalSesuai'] / $progress['totalKriteria']) * 100,
                2
            )
            : 0;

        return view('Unit.penilaianLevel', [
            'user' => $user,
            'subArea' => $subArea,
            'subAreas' => $subAreas,
            'levels' => $levels,
            'selectedLevel' => $selectedLevel,
            'selectedLevelId' => $selectedLevel?->id,
            'kriteria' => $kriteria,

            'periode' => $periode,
            'selectedPeriod' => $periode,
            'periodeId' => $periodeId,
            'daftarPeriode' => AssessmentPeriod::orderByDesc('tahun')
                ->orderByDesc('triwulan')
                ->get(),

            'canUpload' => $canUpload,

            'totalKriteria' => $progress['totalKriteria'],
            'totalTerunggah' => $progress['totalTerunggah'],
            'totalSesuai' => $progress['totalSesuai'],
            'totalRevisi' => $progress['totalRevisi'],
            'persentaseProgres' => $progress['persentase'],
            'progress' => $progress,
            'totalScore' => $totalScore,
        ]);
    }

    /**
     * Upload bukti atau mengirimkan revisi dokumen maturity level.
     */
    public function upload(
        Request $request,
        $id,
        $kriteria
    ) {
        $user = $this->getUnitUser();

        $subArea = $this->getSubAreaUnit((int) $id, $user);

        $periode = $this->getWritablePeriod($request);

        $validated = $request->validate([
            'file_bukti' => [
                'required',
                'file',
                'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png',
                'max:51200',
            ],
            'periode' => ['required', 'exists:assessment_periods,id'],
        ], [
            'file_bukti.required' => 'Silakan pilih file bukti terlebih dahulu.',
            'file_bukti.file' => 'File yang diunggah tidak valid.',
            'file_bukti.mimes' => 'Format file harus PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, atau PNG.',
            'file_bukti.max' => 'Ukuran file maksimal 50 MB.',
        ]);

        $criterion = Criterion::where('id', $kriteria)
            ->where('sub_area_id', $subArea->id)
            ->firstOrFail();

        $existingSubmission = $this->submissionQuery(
            $user->unit_id,
            $periode->id
        )
            ->where('criterion_id', $criterion->id)
            ->first();

        if ($existingSubmission) {
            if ($existingSubmission->status_verifikasi === 'sesuai') {
                return $this->redirectPenilaian(
                    $subArea->id,
                    $periode->id,
                    $criterion->maturity_level_id
                )->with(
                    'error',
                    'Dokumen yang sudah dinyatakan sesuai tidak dapat diganti.'
                );
            }

            if (
                $existingSubmission->status_verifikasi === 'menunggu'
                && $existingSubmission->file_bukti
            ) {
                return $this->redirectPenilaian(
                    $subArea->id,
                    $periode->id,
                    $criterion->maturity_level_id
                )->with(
                    'error',
                    'Dokumen sedang menunggu verifikasi admin.'
                );
            }
        }

        $previousComplete = $this->kriteriaSebelumnyaLengkap(
            $user->unit_id,
            $subArea->id,
            $periode->id,
            $criterion
        );

        if (!$previousComplete) {
            return $this->redirectPenilaian(
                $subArea->id,
                $periode->id,
                $criterion->maturity_level_id
            )->with(
                'error',
                'Silakan unggah bukti kriteria sebelumnya terlebih dahulu.'
            );
        }

        $oldFile = $existingSubmission?->file_bukti;

        $isResubmission = (
            $existingSubmission
            && $existingSubmission->status_verifikasi === 'tidak_sesuai'
            && $oldFile
        );

        $uploadedFile = $request->file('file_bukti');

        $extension = $uploadedFile->getClientOriginalExtension();

        $fileName = Str::uuid() . '.' . $extension;

        $directory = 'bukti-kriteria/'
            . $user->unit_id . '/'
            . $periode->id;

        $newFilePath = $uploadedFile->storeAs(
            $directory,
            $fileName,
            'public'
        );

        if (!$newFilePath) {
            return $this->redirectPenilaian(
                $subArea->id,
                $periode->id,
                $criterion->maturity_level_id
            )->with('error', 'File gagal disimpan. Silakan coba kembali.');
        }

        try {
            DB::transaction(function () use (
                $user,
                $periode,
                $criterion,
                $newFilePath
            ) {
                $submission = CriterionSubmission::where('unit_id', $user->unit_id)
                    ->where('criterion_id', $criterion->id)
                    ->where('assessment_period_id', $periode->id)
                    ->lockForUpdate()
                    ->first();

                if (!$submission) {
                    $submission = new CriterionSubmission();
                    $submission->unit_id = $user->unit_id;
                    $submission->criterion_id = $criterion->id;
                    $submission->assessment_period_id = $periode->id;
                }

                $submission->file_bukti = $newFilePath;
                $submission->status_verifikasi = 'menunggu';
                $submission->catatan_admin = null;
                $submission->save();
            });
        } catch (Throwable $e) {
            Storage::disk('public')->delete($newFilePath);

            report($e);

            return $this->redirectPenilaian(
                $subArea->id,
                $periode->id,
                $criterion->maturity_level_id
            )->with(
                'error',
                'Terjadi kesalahan saat menyimpan data. Silakan coba kembali.'
            );
        }

        /*
         * Hapus file sebelumnya setelah penyimpanan data berhasil.
         */
        if (
            $oldFile
            && $oldFile !== $newFilePath
            && Storage::disk('public')->exists($oldFile)
        ) {
            Storage::disk('public')->delete($oldFile);
        }

        /*
         * Kirim notifikasi kepada seluruh pengguna pada unit terkait.
         */
        try {
            $unitUsers = User::where('role', 'unit')
                ->where('unit_id', $user->unit_id)
                ->get();

            $url = route('Unit.penilaian', [
                'id' => $subArea->id,
                'level' => $criterion->maturity_level_id,
                'periode' => $periode->id,
            ]) . '#kriteria-' . $criterion->id;

            $payload = [
                'title' => $isResubmission
                    ? 'Revisi Maturity Level Berhasil Dikirim'
                    : 'Bukti Maturity Level Berhasil Diunggah',

                'message' => $isResubmission
                    ? 'Revisi bukti penilaian berhasil dikirim dan sedang menunggu verifikasi admin pada periode ' . $periode->nama_periode . '.'
                    : 'Bukti penilaian Maturity Level berhasil diunggah dan sedang menunggu verifikasi admin pada periode ' . $periode->nama_periode . '.',

                'type' => $isResubmission ? 'resubmitted' : 'submitted',
                'category' => 'maturity_level',

                'assessment_period_id' => $periode->id,
                'period_name' => $periode->nama_periode,

                'sub_area_id' => $subArea->id,
                'criterion_id' => $criterion->id,
                'level' => $criterion->maturity_level_id,

                'url' => $url,
            ];

            foreach ($unitUsers as $unitUser) {
                $unitUser->notify(
                    new UnitActivityNotification($payload)
                );
            }
        } catch (Throwable $e) {
            /*
             * Kegagalan notifikasi tidak membatalkan upload dokumen.
             */
            report($e);
        }

        return $this->redirectPenilaian(
            $subArea->id,
            $periode->id,
            $criterion->maturity_level_id
        )->with(
            'success',
            $isResubmission
                ? 'Revisi bukti berhasil dikirim dan menunggu verifikasi admin.'
                : 'Bukti penilaian berhasil diunggah dan menunggu verifikasi admin.'
        );
    }

    /**
     * Menghapus dokumen yang diminta untuk direvisi.
     */
    public function hapus(
        Request $request,
        $id,
        $kriteria
    ) {
        $user = $this->getUnitUser();

        $subArea = $this->getSubAreaUnit((int) $id, $user);

        $periode = $this->getWritablePeriod($request);

        $criterion = Criterion::where('id', $kriteria)
            ->where('sub_area_id', $subArea->id)
            ->firstOrFail();

        $submission = $this->submissionQuery(
            $user->unit_id,
            $periode->id
        )
            ->where('criterion_id', $criterion->id)
            ->first();

        if (!$submission || !$submission->file_bukti) {
            return $this->redirectPenilaian(
                $subArea->id,
                $periode->id,
                $criterion->maturity_level_id
            )->with('error', 'Dokumen bukti tidak ditemukan.');
        }

        if ($submission->status_verifikasi === 'sesuai') {
            return $this->redirectPenilaian(
                $subArea->id,
                $periode->id,
                $criterion->maturity_level_id
            )->with(
                'error',
                'Dokumen yang sudah dinyatakan sesuai tidak dapat dihapus.'
            );
        }

        if ($submission->status_verifikasi !== 'tidak_sesuai') {
            return $this->redirectPenilaian(
                $subArea->id,
                $periode->id,
                $criterion->maturity_level_id
            )->with(
                'error',
                'Dokumen hanya dapat dihapus apabila diminta untuk direvisi oleh admin.'
            );
        }

        $oldFile = $submission->file_bukti;

        try {
            DB::transaction(function () use ($submission) {
                $submission->file_bukti = null;
                $submission->status_verifikasi = 'menunggu';
                $submission->catatan_admin = null;
                $submission->save();
            });

            if (Storage::disk('public')->exists($oldFile)) {
                Storage::disk('public')->delete($oldFile);
            }
        } catch (Throwable $e) {
            report($e);

            return $this->redirectPenilaian(
                $subArea->id,
                $periode->id,
                $criterion->maturity_level_id
            )->with(
                'error',
                'Terjadi kesalahan saat menghapus dokumen.'
            );
        }

        return $this->redirectPenilaian(
            $subArea->id,
            $periode->id,
            $criterion->maturity_level_id
        )->with(
            'success',
            'Dokumen berhasil dihapus. Silakan unggah kembali dokumen revisi.'
        );
    }
}