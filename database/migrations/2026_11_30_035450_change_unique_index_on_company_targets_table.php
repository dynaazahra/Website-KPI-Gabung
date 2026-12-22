<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // SEMENTARA: kosongkan dulu agar migrasi lewat.
        // Index unik bisa ditambahkan nanti setelah nama kolom dipastikan.
    }

    public function down(): void
    {
        //
    }
};