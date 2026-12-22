<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyTarget extends Model
{
    protected $table = 'company_targets';

    protected $fillable = [
        'metric_key',
        'metric_name',
        'target_value',
        'unit',
        'period_year',
        'semester',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'period_year' => 'integer',
        'target_value' => 'decimal:2',
        'is_active' => 'boolean',
    ];
}
