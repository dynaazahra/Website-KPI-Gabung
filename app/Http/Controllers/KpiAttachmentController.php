<?php

namespace App\Http\Controllers;

use App\Models\AssessmentPeriod;
use App\Models\KpiAttachment;
use App\Models\KpiAssessmentCriterionUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KpiAttachmentController extends Controller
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
            'Akses ditolak.'
        );

        return $user;
    }

    /**
     * Mengambil periode yang boleh digunakan untuk upload.
     */
    private function getWritablePeriod(Request $request): AssessmentPeriod
    {
        $periodeId = $request->input('periode');

        abort_unless(
            $periodeId !== null
                && ctype_digit((string) $periodeId),
            403,
            'Periode penilaian tidak ditemukan.'
        );

        $periode = AssessmentPeriod::query()
            ->where('id', (int) $periodeId)
            ->where('jenis', 'triwulan')
            ->where('status', 'aktif')
            ->first();

        abort_unless(
            $periode,
            403,
            'Periode tidak aktif. Upload dan perubahan dokumen tidak diperbolehkan.'
        );

        return $periode;
    }

    /**
     * Upload dokumen baru atau revisi dokumen yang ditolak.
     */
    public function store(Request $request, $subAreaId, $criterionId)
    {
        $user = $this->getUnitUser();

        $periode = $this->getWritablePeriod($request);

        $request->validate([
            'file' => [
                'required',
                'file',
                'max:51200',
                'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png',
            ],
        ], [
            'file.required' => 'Silakan pilih dokumen.',
            'file.file' => 'File yang diunggah tidak valid.',
            'file.max' => 'Ukuran file maksimal 50 MB.',
            'file.mimes' => 'Format file tidak didukung.',
        ]);

        // Pastikan kriteria milik sub-area yang dipilih.
        $criterion = KpiAssessmentCriterionUnit::query()
            ->where('kpi_sub_area_id', $subAreaId)
            ->findOrFail($criterionId);

        // Cari dokumen khusus unit, kriteria, dan periode.
        $old = KpiAttachment::query()
            ->where('unit_id', $user->unit_id)
            ->where('kpi_assessment_criterion_unit_id', $criterion->id)
            ->where('assessment_period_id', $periode->id)
            ->first();

        // Hanya dokumen yang ditolak yang boleh direvisi.
        if ($old && !empty($old->file_path)) {
            if ($old->status_verifikasi !== 'tidak_sesuai') {
                return back()->with(
                    'error',
                    'Dokumen hanya dapat diganti setelah dinyatakan tidak sesuai oleh admin.'
                );
            }
        }

        $file = $request->file('file');

        $extension = strtolower(
            $file->getClientOriginalExtension()
        );

        $fileName = Str::slug(
            $user->unit_id . '-'
            . $periode->id . '-'
            . $subAreaId . '-'
            . $criterion->id . '-'
            . Str::random(12)
        ) . '.' . $extension;

        // Folder dipisahkan berdasarkan unit dan periode.
        $folder = 'lampiran-kpi/'
            . $user->unit_id . '/'
            . $periode->id;

        $path = $file->storeAs(
            $folder,
            $fileName,
            'public'
        );

        if (!$path) {
            return back()->with(
                'error',
                'Dokumen gagal disimpan. Silakan coba kembali.'
            );
        }

        $oldPath = $old?->file_path;

        try {
            DB::transaction(function () use (
                $user,
                $periode,
                $subAreaId,
                $criterion,
                $path
            ) {
                $existing = KpiAttachment::query()
                    ->where('unit_id', $user->unit_id)
                    ->where(
                        'kpi_assessment_criterion_unit_id',
                        $criterion->id
                    )
                    ->where('assessment_period_id', $periode->id)
                    ->lockForUpdate()
                    ->first();

                // Pemeriksaan ulang untuk mencegah perubahan
                // dokumen yang sudah disetujui atau masih menunggu.
                if (
                    $existing
                    && !empty($existing->file_path)
                    && $existing->status_verifikasi !== 'tidak_sesuai'
                ) {
                    throw new \RuntimeException(
                        'Dokumen hanya dapat diganti setelah dinyatakan tidak sesuai oleh admin.'
                    );
                }

                KpiAttachment::updateOrCreate(
                    [
                        'unit_id' => $user->unit_id,
                        'kpi_assessment_criterion_unit_id' => $criterion->id,
                        'assessment_period_id' => $periode->id,
                    ],
                    [
                        'kpi_sub_area_id' => $subAreaId,
                        'file_path' => $path,
                        'status_verifikasi' => 'menunggu',
                        'catatan_admin' => null,
                    ]
                );
            });
        } catch (\Throwable $e) {
            // File baru dibersihkan jika penyimpanan database gagal.
            Storage::disk('public')->delete($path);

            if ($e instanceof \RuntimeException) {
                return back()->with(
                    'error',
                    $e->getMessage()
                );
            }

            throw $e;
        }

        // File lama dihapus setelah file baru berhasil disimpan.
        if ($oldPath && $oldPath !== $path) {
            Storage::disk('public')->delete($oldPath);
        }

        return back()->with(
            'success',
            'Dokumen KPI berhasil diunggah untuk '
            . $periode->nama_periode . '.'
        );
    }

    /**
     * Menghapus lampiran KPI yang berstatus tidak sesuai.
     */
    public function hapus(Request $request, $subAreaId, $criterionId)
    {
        $user = $this->getUnitUser();

        $periode = $this->getWritablePeriod($request);

        // Pastikan kriteria sesuai dengan sub-area.
        KpiAssessmentCriterionUnit::query()
            ->where('kpi_sub_area_id', $subAreaId)
            ->findOrFail($criterionId);

        $attachment = KpiAttachment::query()
            ->where('unit_id', $user->unit_id)
            ->where(
                'kpi_assessment_criterion_unit_id',
                $criterionId
            )
            ->where('assessment_period_id', $periode->id)
            ->first();

        if (!$attachment || empty($attachment->file_path)) {
            return back()->with(
                'error',
                'Dokumen tidak ditemukan pada periode yang dipilih.'
            );
        }

        if ($attachment->status_verifikasi !== 'tidak_sesuai') {
            return back()->with(
                'error',
                'Dokumen hanya dapat dihapus setelah dinyatakan tidak sesuai oleh admin.'
            );
        }

        $filePath = $attachment->file_path;

        // Hapus record lampiran sesuai perilaku controller sebelumnya.
        $attachment->delete();

        if ($filePath) {
            Storage::disk('public')->delete($filePath);
        }

        return back()->with(
            'success',
            'Dokumen KPI berhasil dihapus.'
        );
    }
}
