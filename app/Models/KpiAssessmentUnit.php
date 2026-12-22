<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KpiAssessmentUnit extends Model
{
    protected $table = 'kpi_assessments_unit';

    protected $fillable = [
        'unit_id',
        'assessment_period_id',
        'kpi_sub_area_id',
        'catatan',
        'pic',
        'nilai_sub_area',
        'score_ml',
    ];

    protected $casts = [
        'nilai_sub_area' => 'decimal:2',
        'score_ml' => 'decimal:2',
    ];

    public function details(): HasMany
    {
        return $this->hasMany(
            KpiAssessmentDetailUnit::class,
            'kpi_assessment_unit_id'
        );
    }

    public function subArea(): BelongsTo
    {
        return $this->belongsTo(
            KpiSubArea::class,
            'kpi_sub_area_id'
        );
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(
            Unit::class,
            'unit_id'
        );
    }

    public function assessmentPeriod(): BelongsTo
    {
        return $this->belongsTo(
            AssessmentPeriod::class,
            'assessment_period_id'
        );
    }
}
