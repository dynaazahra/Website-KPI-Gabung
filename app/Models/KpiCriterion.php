<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KpiCriterion extends Model
{
    protected $fillable = [
        'kpi_indicator_id',
        'level_number',
        'level_name',
        'level_description',
        'criterion_text',
    ];

    protected function casts(): array
    {
        return [
            'level_number' => 'integer',
        ];
    }

    public function indicator(): BelongsTo
    {
        return $this->belongsTo(KpiIndicator::class, 'kpi_indicator_id');
    }

    public function assessmentCriteria(): HasMany
    {
        return $this->hasMany(
            KpiAssessmentCriterion::class,
            'kpi_criterion_id'
        );
    }
}
