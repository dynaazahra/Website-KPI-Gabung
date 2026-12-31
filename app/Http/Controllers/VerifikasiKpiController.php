<?php

namespace App\Http\Controllers;

use App\Models\KpiAttachment;
use App\Models\Unit;
use App\Models\AssessmentPeriod;
use App\Models\User;
use App\Notifications\UnitActivityNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VerifikasiKpiController extends Controller
{
    /**
     * Mengarahkan Admin ke halaman verifikasi gabungan ML dan KPI.
     */
    public function show($unitId)
    {
        $unit = Unit::where('aktif', true)->findOrFail($unitId);

        return redirect()->route('verifikasiMLUnit', [
            'unit_id' => $unit->id,
            'periode' => request('periode'),
        ]);
    }

    /**
     * Mengambil lampiran KPI yang akan diverifikasi.
     * Membatasi akses berdasarkan unit dan periode jika dikirim.
     */
    private function getLampiran(Request $request, $id): KpiAttachment
    {
        $query = KpiAttachment::whereHas('unit', function ($query) {
            $query->where('aktif', true);
        })->whereKey($id);

        // Pembatasan unit jika unit_id dikirim dari form Admin.
        if ($request->filled('unit_id')) {
            $query->where('unit_id', $request->input('unit_id'));
        }

        // Pembatasan periode jika periode dikirim dari form Admin.
        $periodId = $request->input('periode')
            ?? $request->input('assessment_period_id');

        if ($periodId) {
            $query->where('assessment_period_id', $periodId);
        }

        return $query->firstOrFail();
    }

    /**
     * Memperbarui status verifikasi dokumen KPI
     * sekaligus mengirim notifikasi kepada Unit.
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status_verifikasi' => [
                'required',
                'in:sesuai,tidak_sesuai',
            ],
            'unit_id' => [
                'nullable',
                'integer',
                'exists:units,id',
            ],
            'periode' => [
                'nullable',
                'integer',
                'exists:assessment_periods,id',
            ],
            'assessment_period_id' => [
                'nullable',
                'integer',
                'exists:assessment_periods,id',
            ],
        ]);

        $lampiran = $this->getLampiran($request, $id);

        if (empty($lampiran->file_path)) {
            return back()->with(
                'error',
                'Dokumen bukti KPI belum tersedia.'
            );
        }

        if (!Storage::disk('public')->exists($lampiran->file_path)) {
            return back()->with(
                'error',
                'File dokumen KPI tidak ditemukan.'
            );
        }

        $statusSebelumnya = $lampiran->status_verifikasi;
        $statusBaru = $validated['status_verifikasi'];

        // Memperbarui status verifikasi.
        $lampiran->update([
            'status_verifikasi' => $statusBaru,
        ]);

        // Notifikasi hanya dikirim jika status benar-benar berubah.
        if ($statusSebelumnya !== $statusBaru) {

            $unit = Unit::where('aktif', true)
                ->findOrFail($lampiran->unit_id);

            $periode = $lampiran->assessment_period_id
                ? AssessmentPeriod::find($lampiran->assessment_period_id)
                : null;

            $namaPeriode = $periode?->nama_periode
                ?? 'periode penilaian';

            $isSesuai = $statusBaru === 'sesuai';

            // Mengarahkan Unit ke halaman penilaian KPI terkait.
            $url = route('Unit.penilaianKpi', [
                'id' => $lampiran->kpi_sub_area_id,
                'periode' => $lampiran->assessment_period_id,
            ]) . '#kriteria-' . $lampiran->kpi_assessment_criterion_unit_id;

            $payload = [
                'title' => $isSesuai
                    ? 'Laporan KPI Diterima'
                    : 'Laporan KPI Memerlukan Revisi',

                'message' => $isSesuai
                    ? "Dokumen KPI telah dinyatakan sesuai oleh Admin untuk periode {$namaPeriode}."
                    : "Dokumen KPI perlu diperbaiki. Silakan periksa catatan Admin dan unggah kembali dokumen revisi untuk periode {$namaPeriode}.",

                'type' => $isSesuai ? 'approved' : 'revision',
                'category' => 'kpi',
                'assessment_period_id' => $lampiran->assessment_period_id,
                'period_name' => $namaPeriode,
                'kpi_sub_area_id' => $lampiran->kpi_sub_area_id,
                'kpi_assessment_criterion_unit_id' => $lampiran->kpi_assessment_criterion_unit_id,
                'url' => $url,
            ];

            // Mengirim notifikasi kepada seluruh akun Unit terkait.
            User::where('role', 'unit')
                ->where('unit_id', $unit->id)
                ->get()
                ->each(function ($user) use ($payload) {
                    $user->notify(
                        new UnitActivityNotification($payload)
                    );
                });
        }

        return back()->with(
            'success',
            'Status verifikasi dokumen KPI berhasil diperbarui.'
        );
    }

    /**
     * Menyimpan atau memperbarui catatan Admin KPI.
     */
    public function updateCatatan(Request $request, $id)
    {
        $validated = $request->validate([
            'catatan_admin' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'unit_id' => [
                'nullable',
                'integer',
                'exists:units,id',
            ],
            'periode' => [
                'nullable',
                'integer',
                'exists:assessment_periods,id',
            ],
            'assessment_period_id' => [
                'nullable',
                'integer',
                'exists:assessment_periods,id',
            ],
        ]);

        $lampiran = $this->getLampiran($request, $id);

        if (empty($lampiran->file_path)) {
            return back()->with(
                'error',
                'Dokumen bukti KPI belum tersedia. Catatan belum dapat disimpan.'
            );
        }

        $lampiran->update([
            'catatan_admin' => $validated['catatan_admin'] ?? null,
        ]);

        return back()->with(
            'success',
            'Catatan Admin KPI berhasil disimpan.'
        );
    }

    /**
     * Download dokumen KPI.
     */
    public function download(Request $request, $id)
    {
        $validated = $request->validate([
            'unit_id' => [
                'nullable',
                'integer',
                'exists:units,id',
            ],
            'periode' => [
                'nullable',
                'integer',
                'exists:assessment_periods,id',
            ],
            'assessment_period_id' => [
                'nullable',
                'integer',
                'exists:assessment_periods,id',
            ],
        ]);

        $lampiran = $this->getLampiran($request, $id);

        if (
            empty($lampiran->file_path) ||
            !Storage::disk('public')->exists($lampiran->file_path)
        ) {
            return back()->with(
                'error',
                'File dokumen KPI tidak ditemukan.'
            );
        }

        return Storage::disk('public')->download(
            $lampiran->file_path
        );
    }
}
