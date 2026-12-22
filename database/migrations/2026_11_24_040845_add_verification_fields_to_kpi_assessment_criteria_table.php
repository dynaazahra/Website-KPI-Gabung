<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kpi_assessment_criteria', function (Blueprint $table) {
            $table->string('file_bukti')->nullable()->after('nilai');

            $table->string('status_verifikasi')
                ->default('menunggu')
                ->after('file_bukti');

            $table->text('catatan_admin')
                ->nullable()
                ->after('status_verifikasi');
        });
    }

    public function down(): void
    {
        Schema::table('kpi_assessment_criteria', function (Blueprint $table) {
            $table->dropColumn([
                'file_bukti',
                'status_verifikasi',
                'catatan_admin',
            ]);
        });
    }
};