<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SemesterScoreSnapshot extends Model
{
    protected $table = 'semester_score_snapshots';

    protected $fillable = [
        'unit_id',
        'tahun',
        'semester',
        'nilai_ml',
        'nilai_kpi',
        'detail_ml',
        'detail_kpi',
        'created_by',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'semester' => 'integer',
        'nilai_ml' => 'decimal:2',
        'nilai_kpi' => 'decimal:2',
        'detail_ml' => 'array',
        'detail_kpi' => 'array',
    ];

    /**
     * Relasi ke tabel units.
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    /**
     * Relasi ke admin yang melakukan rekap.
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
