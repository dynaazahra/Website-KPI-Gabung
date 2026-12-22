<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KpiSubArea extends Model
{
    protected $table = 'kpi_sub_areas';

    protected $fillable = [
        'nama_sub_area',
        'kode_sub_area',
        'urutan',
    ];

    public function lampiranKpi(): HasMany
    {
        return $this->hasMany(
            KpiAttachment::class,
            'kpi_sub_area_id'
        );
    }

    public function assessmentCriteria(): HasMany
    {
        return $this->hasMany(
            KpiAssessmentCriterionUnit::class,
            'kpi_sub_area_id'
        )->orderBy('level');
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(
            KpiAssessmentUnit::class,
            'kpi_sub_area_id'
        );
    }
}