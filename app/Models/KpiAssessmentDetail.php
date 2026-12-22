<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KpiAssessmentDetail extends Model
{
    protected $fillable = [
        'kpi_assessment_id',
        'kpi_indicator_id',
        'nilai_sub_area',
        'score_kpi',
        'catatan',
        'pic',
    ];

    protected function casts(): array
    {
        return [
            'nilai_sub_area' => 'decimal:2',
            'score_kpi' => 'decimal:2',
        ];
    }

    public function assessment(): BelongsTo
    {
        return $this->belongsTo(KpiAssessment::class, 'kpi_assessment_id');
    }

    public function indicator(): BelongsTo
    {
        return $this->belongsTo(KpiIndicator::class, 'kpi_indicator_id');
    }

    public function selectedCriteria(): HasMany
    {
        return $this->hasMany(
            KpiAssessmentCriterion::class,
            'kpi_assessment_detail_id'
        );
    }
}
