<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UnitNotificationController extends Controller
{
    /**
     * Menampilkan seluruh notifikasi milik pengguna.
     */
    public function index(): View
    {
        $notifications = Auth::user()
            ->notifications()
            ->latest()
            ->paginate(15);

        return view('Unit.notifikasi.index', compact('notifications'));
    }

    /**
     * Menandai satu notifikasi sebagai sudah dibaca
     * kemudian mengarahkan pengguna ke halaman terkait.
     */
    public function markAsRead(string $id): RedirectResponse
    {
        $notification = Auth::user()
            ->notifications()
            ->whereKey($id)
            ->firstOrFail();

        $notification->markAsRead();

        $url = $notification->data['url'] ?? null;

        if (
            is_string($url)
            && $url !== ''
            && str_starts_with($url, url('/'))
        ) {
            return redirect()->to($url);
        }

        return redirect()
            ->route('unit.notifications.index')
            ->with('success', 'Notifikasi berhasil dibaca.');
    }

    /**
     * Menandai seluruh notifikasi sebagai sudah dibaca.
     */
    public function markAllAsRead(): RedirectResponse
    {
        Auth::user()
            ->unreadNotifications()
            ->update([
                'read_at' => now(),
            ]);

        return back()->with(
            'success',
            'Semua notifikasi ditandai sudah dibaca.'
        );
    }
}
