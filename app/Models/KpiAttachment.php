<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KpiAttachment extends Model
{
    protected $table = 'kpi_attachments';

    protected $fillable = [
        'unit_id',
        'kpi_sub_area_id',
        'kpi_assessment_criterion_unit_id',
        'assessment_period_id',
        'file_path',
        'status_verifikasi',
        'catatan_admin',
    ];

    /**
     * Relasi ke subarea KPI.
     */
    public function subArea(): BelongsTo
    {
        return $this->belongsTo(
            KpiSubArea::class,
            'kpi_sub_area_id'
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

    /**
     * Relasi ke unit.
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(
            Unit::class,
            'unit_id'
        );
    }

    /**
     * Relasi ke periode penilaian.
     */
    public function assessmentPeriod(): BelongsTo
    {
        return $this->belongsTo(
            AssessmentPeriod::class,
            'assessment_period_id'
        );
    }
}