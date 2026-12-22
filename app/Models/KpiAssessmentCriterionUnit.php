<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KpiAssessmentCriterionUnit extends Model
{
    protected $table = 'kpi_assessment_criteria_unit';

    protected $fillable = [
        'kpi_sub_area_id',
        'level',
        'indikator',
        'uraian',
        'target',
        'urutan',
    ];

    public function subArea(): BelongsTo
    {
        return $this->belongsTo(
            KpiSubArea::class,
            'kpi_sub_area_id'
        );
    }

    public function details(): HasMany
    {
        return $this->hasMany(
            KpiAssessmentDetailUnit::class,
            'kpi_assessment_criterion_unit_id'
        );
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(
            KpiAttachment::class,
            'kpi_assessment_criterion_unit_id'
        );
    }
}