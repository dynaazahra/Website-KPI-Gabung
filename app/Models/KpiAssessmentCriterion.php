<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KpiAssessmentCriterion extends Model
{
    use HasFactory;

    protected $table = 'kpi_assessment_criteria_unit';

    protected $fillable = [
        'kpi_sub_area_id',
        'level',
        'urutan',
        'nama_kriteria',
        'deskripsi',
        'bobot',
    ];

    protected $guarded = ['id'];

    // Relasi ke Sub Area KPI
    public function subArea(): BelongsTo
    {
        return $this->belongsTo(
            KpiSubArea::class,
            'kpi_sub_area_id'
        );
    }

    // Relasi ke detail penilaian unit
    public function details(): HasMany
    {
        return $this->hasMany(
            KpiAssessmentDetailUnit::class,
            'kpi_assessment_criterion_unit_id'
        );
    }
}