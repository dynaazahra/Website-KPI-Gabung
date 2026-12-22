<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ManajemenUnitController extends Controller
{
    /**
     * Menampilkan halaman manajemen unit.
     */
    public function index(Request $request)
    {
        $query = Unit::query();

        // Pencarian berdasarkan kode atau nama unit
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('kode_unit', 'like', "%{$search}%")
                    ->orWhere('nama_unit', 'like', "%{$search}%");
            });
        }

        // Filter status unit
        if ($request->status === 'aktif') {
            $query->where('aktif', true);
        } elseif ($request->status === 'nonaktif') {
            $query->where('aktif', false);
        }

        $units = $query
            ->orderBy('nama_unit')
            ->paginate(10)
            ->withQueryString();

        // Ringkasan jumlah unit
        $totalUnit = Unit::count();
        $totalAktif = Unit::where('aktif', true)->count();
        $totalNonaktif = Unit::where('aktif', false)->count();

        return view('Admin.manajemenUnit', compact(
            'units',
            'totalUnit',
            'totalAktif',
            'totalNonaktif'
        ));
    }

    /**
     * Menyimpan unit baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_unit' => [
                'required',
                'string',
                'max:255',
                'unique:units,kode_unit',
            ],
            'nama_unit' => [
                'required',
                'string',
                'max:255',
            ],
            'lokasi' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        Unit::create($validated + ['aktif' => true]);

        return redirect()
            ->route('manajemenUnit.index')
            ->with('success', 'Unit berhasil ditambahkan.');
    }

    /**
     * Memperbarui data unit.
     */
    public function update(Request $request, Unit $unit)
    {
        $validated = $request->validate([
            'kode_unit' => [
                'required',
                'string',
                'max:255',
                Rule::unique('units', 'kode_unit')->ignore($unit->id),
            ],
            'nama_unit' => [
                'required',
                'string',
                'max:255',
            ],
            'lokasi' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $unit->update($validated);

        return redirect()
            ->route('manajemenUnit.index')
            ->with('success', 'Data unit berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan unit.
     */
    public function toggleStatus(Unit $unit)
    {
        $unit->update([
            'aktif' => !$unit->aktif,
        ]);

        $pesan = $unit->aktif
            ? 'Unit berhasil diaktifkan.'
            : 'Unit berhasil dinonaktifkan.';

        return redirect()
            ->route('manajemenUnit.index')
            ->with('success', $pesan);
    }
}
