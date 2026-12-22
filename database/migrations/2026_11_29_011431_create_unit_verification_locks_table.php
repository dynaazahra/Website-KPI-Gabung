<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_verification_locks', function (Blueprint $table) {
            $table->id();

            // Satu unit hanya boleh memiliki satu lock aktif.
            $table->foreignId('unit_id')
                ->unique()
                ->constrained('units')
                ->cascadeOnDelete();

            // Admin yang sedang memverifikasi.
            $table->foreignId('admin_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Token untuk validasi kepemilikan lock.
            $table->uuid('lock_token')->unique();

            $table->timestamp('locked_at');
            $table->timestamp('expires_at')->index();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_verification_locks');
    }
};
