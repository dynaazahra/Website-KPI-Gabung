<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KpiAssessmentDetailUnit extends Model
{
    protected $table = 'kpi_assessment_details_unit';

    protected $fillable = [
        'kpi_assessment_unit_id',
        'kpi_assessment_criterion_unit_id',
        'status',
        'catatan',
    ];

    /**
     * Relasi ke penilaian KPI unit.
     */
    public function assessment(): BelongsTo
    {
        return $this->belongsTo(
            KpiAssessmentUnit::class,
            'kpi_assessment_unit_id'
        );
    }

    /**
     * Relasi ke kriteria KPI.
     */
    public function criterion(): BelongsTo
    {
        return $this->belongsTo(
            KpiAssessmentCriterionUnit::class,
            'kpi_assessment_criterion_unit_id'
        );
    }
}
