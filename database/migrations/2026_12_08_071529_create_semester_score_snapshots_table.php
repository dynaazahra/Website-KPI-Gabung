
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semester_score_snapshots', function (Blueprint $table) {
            $table->id();

            // Unit yang direkap
            $table->foreignId('unit_id')
                ->constrained('units')
                ->cascadeOnDelete();

            // Periode penilaian
            $table->year('tahun');
            $table->unsignedTinyInteger('semester');

            // Nilai akhir ML dan KPI
            $table->decimal('nilai_ml', 5, 2)->default(0);
            $table->decimal('nilai_kpi', 5, 2)->default(0);

            // Rincian nilai setiap Sub Area dalam format JSON
            $table->json('detail_ml')->nullable();
            $table->json('detail_kpi')->nullable();

            // Admin yang melakukan rekap
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            // Satu unit hanya boleh memiliki satu rekap
            // untuk tahun dan semester yang sama
            $table->unique(
                ['unit_id', 'tahun', 'semester'],
                'unique_unit_semester_snapshot'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('semester_score_snapshots');
    }
};
