<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CriterionSubmission extends Model
{
    protected $table = 'criterion_submissions';

    protected $fillable = [
        'unit_id',
        'criterion_id',
        'assessment_period_id',
        'file_bukti',
        'status_verifikasi',
        'catatan_admin',
    ];

    /**
     * Relasi ke unit pemilik dokumen.
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    /**
     * Relasi ke kriteria Maturity Level.
     */
    public function criterion(): BelongsTo
    {
        return $this->belongsTo(Criterion::class, 'criterion_id');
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
