<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cek dulu, kalau kolom belum ada baru tambahkan
        if (!Schema::hasColumn('company_targets', 'semester')) {
            Schema::table('company_targets', function (Blueprint $table) {
                $table->string('semester', 20)->nullable();
            });
        }
    }

    public function down(): void
    {
        // Hapus kolom hanya jika ada
        if (Schema::hasColumn('company_targets', 'semester')) {
            Schema::table('company_targets', function (Blueprint $table) {
                $table->dropColumn('semester');
            });
        }
    }
};