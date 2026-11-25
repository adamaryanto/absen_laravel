<?php

namespace App\Services;

/**
 * DHK daily payroll rules (Rencana RKK / Realisasi), kept as a separate
 * module so it can be added later without rewriting PayrollCalculator.
 *
 * This class is a documented stub in v1: the rules below are the real DHK
 * rules from the native app, but they are NOT wired to any route or view
 * yet. Wiring them is the "Realisasi Upah Harian" module in README.md.
 *
 * Rules to implement when the module lands:
 *  1. Rencana (RKK) is the wage benchmark. Sync order:
 *     Digantikan = 0, then upah RKK, then upah master, then old r_upah.
 *     Total absence keeps r_upah = 0.
 *  2. Overtime is per minute with a 10-minute threshold: 10 minutes or
 *     less = 0; above 10 minutes every minute counts. Rate per minute =
 *     ceil(tarif per jam / 60, 1 decimal). Example: 5000/60 = 83,4/menit.
 *     Overtime minutes are floored to whole minutes.
 *  3. Borongan: wage follows the borongan total (SUM qty x tarif), not
 *     the base salary. Late and early-leave deductions still apply.
 *  4. Ganti Karyawan: a replaced row (id_pengganti > 0) is flexible, no
 *     late/early/break deductions, but the incomplete-attendance
 *     deduction still applies. The replaced row is paid 0 and skipped on
 *     slips; the replacement is paid on their own KARYAWAN TAMBAHAN row.
 *  5. UPAH POKOK 0 means total 0: setting it to 0 must also zero all
 *     deductions (telat, pulang awal, istirahat, tidak lengkap).
 *  6. No cross-OS leak: an OS role only sees its own OS rows.
 *  7. A check-out tap on the same date is never dropped by the 16-hour
 *     limit; the limit only applies to taps on another date.
 *  8. A deleted employee's name stays visible via the snapshot taken at
 *     sync/create time (nama_karyawan_manual + no_absen_manual).
 */
class DhkDailyPayrollCalculator
{
    /**
     * Overtime minutes actually paid under the DHK rule.
     * 10 minutes or less pays nothing; above that, every minute counts.
     */
    public static function paidOvertimeMinutes(int $overtimeMinutes): int
    {
        return $overtimeMinutes <= 10 ? 0 : $overtimeMinutes;
    }

    /** Per-minute overtime rate, rounded UP to 1 decimal place. */
    public static function ratePerMinute(int $ratePerHour): float
    {
        return ceil(($ratePerHour / 60) * 10) / 10;
    }

    public static function overtimePay(int $overtimeMinutes, int $ratePerHour): int
    {
        return (int) round(static::paidOvertimeMinutes($overtimeMinutes) * static::ratePerMinute($ratePerHour));
    }
}
