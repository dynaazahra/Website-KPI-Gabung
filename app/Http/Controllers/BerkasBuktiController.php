<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BerkasBuktiController extends Controller
{
    /**
     * Melayani /storage/... setelah login. Admin boleh membuka semua berkas, Unit hanya miliknya.
     * Jangan jalankan `php artisan storage:link` di server: tautan itu melewati pemeriksaan ini.
     */
    public function __invoke(Request $request, string $path)
    {
        abort_unless(
            preg_match('#^(?:lampiran-kpi|bukti-kriteria)/(\d+)/#', $path, $cocok) && !str_contains($path, '..'),
            404
        );

        $user = $request->user();

        abort_unless(
            $user->role === 'admin'
                || ($user->role === 'unit' && $user->unit_id && (int) $cocok[1] === (int) $user->unit_id),
            403,
            'Akses ditolak.'
        );

        abort_unless(Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->response($path, null, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
