<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class PayrollSetting extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id', 'late_deduction_per_minute', 'overtime_rate_divisor', 'bpjs_enabled',
        'bpjs_health_percent', 'bpjs_employment_percent', 'pph21_enabled',
        'auto_checkout_enabled', 'auto_checkout_time',
    ];

    protected $casts = [
        'bpjs_enabled' => 'boolean',
        'pph21_enabled' => 'boolean',
        'auto_checkout_enabled' => 'boolean',
    ];

    public static function current(): self
    {
        return static::firstOrCreate([], [
            'late_deduction_per_minute' => 1000,
            'overtime_rate_divisor' => 173,
            'bpjs_enabled' => false,
            'bpjs_health_percent' => 0,
            'bpjs_employment_percent' => 0,
            'pph21_enabled' => false,
            'auto_checkout_enabled' => false,
        ]);
    }
}
