<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KpiIndicator extends Model
{
    protected $fillable = [
        'kode_area',
        'nama_indikator',
        'kode_sub_area',
        'nama_sub_area',
        'urutan',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    public function criteria(): HasMany
    {
        return $this->hasMany(KpiCriterion::class);
    }

    public function assessmentDetails(): HasMany
    {
        return $this->hasMany(KpiAssessmentDetail::class);
    }
}
