<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssessmentPeriod extends Model
{
    protected $table = 'assessment_periods';

    protected $fillable = [
        'kode',
        'nama_periode',
        'jenis',
        'tahun',
        'triwulan',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'triwulan' => 'integer',
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    public function criterionSubmissions(): HasMany
    {
        return $this->hasMany(
            CriterionSubmission::class,
            'assessment_period_id'
        );
    }

    public function kpiAttachments(): HasMany
    {
        return $this->hasMany(
            KpiAttachment::class,
            'assessment_period_id'
        );
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    public function scopeTriwulan($query)
    {
        return $query->where('jenis', 'triwulan');
    }

    public function scopeArsip($query)
    {
        return $query->where('jenis', 'arsip');
    }
}
