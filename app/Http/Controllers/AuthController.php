<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    /**
     * LOGIN
     */
    public function login(Request $request)
    {
        // Validasi input login
        $validated = $request->validate([
            'login_id' => ['required', 'email'],
            'password' => ['required', 'string'],
            'role' => ['required', 'in:unit,admin'],
            'unit' => ['nullable', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        // Cari akun berdasarkan email
        $user = User::where('email', $validated['login_id'])->first();

        // Periksa keberadaan akun dan password
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return back()
                ->withErrors([
                    'login_id' => 'Email atau password tidak sesuai.',
                ])
                ->withInput($request->only('login_id', 'role', 'unit'));
        }

        // Pastikan workspace sesuai dengan role akun
        if ($user->role !== $validated['role']) {
            return back()
                ->withErrors([
                    'login_id' => 'Akun tidak memiliki akses ke workspace tersebut.',
                ])
                ->withInput($request->only('login_id', 'role', 'unit'));
        }

        // Validasi khusus akun unit
        if ($user->role === 'unit') {

            // Pastikan akun memiliki unit_id dan relasi unit
            if (!$user->unit_id || !$user->unit) {
                return back()
                    ->withErrors([
                        'login_id' => 'Akun unit belum terhubung dengan data unit kerja.',
                    ])
                    ->withInput($request->only('login_id', 'role', 'unit'));
            }

            // Normalisasi nama unit yang dipilih
            $namaUnitDipilih = trim((string) $request->input('unit'));

            // Hilangkan awalan "Unit " jika ada
            $namaUnitDipilih = preg_replace(
                '/^Unit\s+/i',
                '',
                $namaUnitDipilih
            );

            $namaUnitAkun = trim((string) $user->unit->nama_unit);

            // Cocokkan nama unit
            if (
                $namaUnitDipilih === '' ||
                strcasecmp(trim($namaUnitDipilih), $namaUnitAkun) !== 0
            ) {
                return back()
                    ->withErrors([
                        'login_id' => 'Unit kerja tidak sesuai dengan akun.',
                    ])
                    ->withInput($request->only('login_id', 'role', 'unit'));
            }
        }

        // Login pengguna
        Auth::login(
            $user,
            $request->boolean('remember')
        );

        // Regenerasi session untuk keamanan
        $request->session()->regenerate();

        // Redirect berdasarkan role
        if ($user->role === 'admin') {
            return redirect()->route('dashboardAdminNew');
        }

        if ($user->role === 'unit') {
            return redirect()->route('dashboardUnit');
        }

        // Pengamanan jika role tidak dikenali
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return back()
            ->withErrors([
                'login_id' => 'Role akun tidak dikenali.',
            ])
            ->withInput($request->only('login_id', 'role', 'unit'));
    }

    /**
     * LOGOUT
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Hapus session pengguna
        $request->session()->invalidate();

        // Buat token CSRF baru
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
