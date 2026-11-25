<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payroll extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id', 'employee_id', 'period', 'present_days', 'late_minutes', 'overtime_hours',
        'basic_salary', 'allowances', 'overtime_pay', 'late_deduction',
        'other_deduction', 'bpjs_health', 'bpjs_employment', 'pph21',
        'total_pay', 'status', 'paid_at',
    ];

    protected $casts = ['paid_at' => 'datetime', 'overtime_hours' => 'decimal:2'];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
