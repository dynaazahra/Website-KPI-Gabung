<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Percobaan login: 5 per menit untuk satu akun, 30 per menit untuk satu alamat.
        RateLimiter::for('login', fn (Request $request) => [
            Limit::perMinute(5)->by('akun:' . mb_strtolower((string) $request->input('login_id')) . '|' . $request->ip()),
            Limit::perMinute(30)->by('ip:' . $request->ip()),
        ]);
    }
}
