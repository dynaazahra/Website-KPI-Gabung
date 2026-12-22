<?php

namespace App\Http\Controllers;

use App\Models\KpiAttachment;
use App\Models\Unit;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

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
        ]);
    }

    /**
     * Memperbarui status verifikasi dokumen KPI.
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status_verifikasi' => [
                'required',
                'in:sesuai,tidak_sesuai',
            ],
        ]);

        // Mengambil lampiran KPI berdasarkan ID lampiran.
        $lampiran = KpiAttachment::whereHas('unit', function ($query) {
            $query->where('aktif', true);
        })->findOrFail($id);

        // Dokumen harus tersedia sebelum diverifikasi.
        if (empty($lampiran->file_path)) {
            return back()->with(
                'error',
                'Dokumen bukti KPI belum tersedia.'
            );
        }

        // Memperbarui status verifikasi.
        $lampiran->update([
            'status_verifikasi' => $validated['status_verifikasi'],
        ]);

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
        ]);

        // Mengambil lampiran KPI berdasarkan ID lampiran.
        $lampiran = KpiAttachment::whereHas('unit', function ($query) {
            $query->where('aktif', true);
        })->findOrFail($id);

        // Catatan hanya dapat disimpan jika dokumen tersedia.
        if (empty($lampiran->file_path)) {
            return back()->with(
                'error',
                'Dokumen bukti KPI belum tersedia. Catatan belum dapat disimpan.'
            );
        }

        // Menyimpan catatan Admin.
        $lampiran->update([
            'catatan_admin' => $validated['catatan_admin'] ?? null,
        ]);

        return back()->with(
            'success',
            'Catatan Admin KPI berhasil disimpan.'
        );
    }

    public function download($id)
{
    $lampiran = KpiAttachment::whereHas('unit', function ($query) {
        $query->where('aktif', true);
    })->findOrFail($id);

    if (
        empty($lampiran->file_path) ||
        !Storage::disk('public')->exists($lampiran->file_path)
    ) {
        return back()->with('error', 'File dokumen KPI tidak ditemukan.');
    }

    return Storage::disk('public')->download($lampiran->file_path);
}
}
