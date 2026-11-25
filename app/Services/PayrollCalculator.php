<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\OvertimeRequest;
use App\Models\PayrollSetting;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Monthly payroll calculator, Absenku-style.
 *
 * Formula (documented, so it can be audited against a slip):
 *   allowances   = transport + meal (full month, as stored on the employee)
 *   overtimePay  = overtime hours x (basic salary / divisor), divisor default 173
 *   lateDeduction = late minutes x late_deduction_per_minute
 *   total        = basic + allowances + overtimePay - lateDeduction - otherDeduction
 *                  - bpjsHealth - bpjsEmployment - pph21
 * BPJS and PPh 21 are NOT calculated in v1: their columns exist, the
 * settings exist, but the amounts stay 0 and are labelled "belum dihitung"
 * in the payroll view until the Fase berikutnya implementation lands.
 *
 * This is deliberately a separate service from DhkDailyPayrollCalculator:
 * monthly payroll for office staff vs the DHK daily RKK/Realisasi rules
 * (per-minute overtime with a 10-minute threshold, borongan, Ganti
 * Karyawan). A second calculator can be added without touching this one.
 */
class PayrollCalculator
{
    public function __construct(protected PayrollSetting $settings) {}

    /**
     * @param  Collection<int, Attendance>  $attendances  This period, this employee
     * @param  Collection<int, OvertimeRequest>  $approvedOvertimes  Approved only
     */
    public function calculate(Employee $employee, string $period, Collection $attendances, Collection $approvedOvertimes = new Collection, int $otherDeduction = 0): array
    {
        $presentDays = $attendances->whereIn('status', ['hadir', 'telat'])->count();
        $lateMinutes = (int) $attendances->sum('late_minutes');
        $overtimeMinutes = (int) $attendances->sum('overtime_minutes');
        $overtimeMinutes += $approvedOvertimes->sum(fn ($o) => $o->minutes());
        $overtimeHours = round($overtimeMinutes / 60, 2);

        $basic = (int) $employee->basic_salary;
        $allowances = $employee->monthlyAllowances();
        $hourlyRate = $this->settings->overtime_rate_divisor > 0
            ? $basic / $this->settings->overtime_rate_divisor
            : 0;
        $overtimePay = (int) round($overtimeHours * $hourlyRate);
        $lateDeduction = $lateMinutes * (int) $this->settings->late_deduction_per_minute;

        $bpjsHealth = $this->settings->bpjs_enabled
            ? (int) round($basic * $this->settings->bpjs_health_percent / 100)
            : 0;
        $bpjsEmployment = $this->settings->bpjs_enabled
            ? (int) round($basic * $this->settings->bpjs_employment_percent / 100)
            : 0;
        $pph21 = 0; // Not calculated in v1. See class docblock.

        $total = $basic + $allowances + $overtimePay - $lateDeduction - $otherDeduction - $bpjsHealth - $bpjsEmployment - $pph21;

        return [
            'employee_id' => $employee->id,
            'period' => $period,
            'present_days' => $presentDays,
            'late_minutes' => $lateMinutes,
            'overtime_hours' => $overtimeHours,
            'basic_salary' => $basic,
            'allowances' => $allowances,
            'overtime_pay' => $overtimePay,
            'late_deduction' => $lateDeduction,
            'other_deduction' => $otherDeduction,
            'bpjs_health' => $bpjsHealth,
            'bpjs_employment' => $bpjsEmployment,
            'pph21' => $pph21,
            'total_pay' => max(0, $total),
            'status' => 'draft',
        ];
    }

    public static function periodFor(Carbon $date): string
    {
        return $date->format('Y-m');
    }
}
