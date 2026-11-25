<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;

/**
 * Check-in / check-out rules, shared by the web form and the Livewire
 * component so both paths behave the same way.
 */
class AttendanceService
{
    public function checkIn(
        Employee $employee,
        Carbon $now,
        ?float $lat,
        ?float $lng,
        ?string $photoPath,
        array $meta = [],
    ): Attendance {
        $branch = $employee->branch;
        $within = GeofenceService::withinRadius(
            $lat,
            $lng,
            $branch?->latitude !== null ? (float) $branch->latitude : null,
            $branch?->longitude !== null ? (float) $branch->longitude : null,
            (int) ($branch?->geofence_radius_m ?? 200),
        );

        $late = 0;
        $status = 'hadir';
        if ($employee->shift) {
            $late = $employee->shift->lateMinutes($now->format('H:i:s'));
            if ($late > 0) {
                $status = 'telat';
            }
        }

        $analysis = GeofenceService::analyze($employee, $lat, $lng, $meta);

        return Attendance::create([
            'employee_id' => $employee->id,
            'date' => $now->toDateString(),
            'check_in' => $now->format('H:i:s'),
            'check_in_lat' => $lat,
            'check_in_lng' => $lng,
            'check_in_photo_path' => $photoPath,
            'within_geofence' => $within,
            'gps_accuracy_m' => $this->number($meta, 'accuracy'),
            'gps_speed_mps' => $this->number($meta, 'speed'),
            'gps_recorded_at' => ! empty($meta['recorded_at']) ? Carbon::parse($meta['recorded_at']) : null,
            'device_id' => $analysis['device_id'],
            'suspicious' => $analysis['suspicious'],
            'suspicious_reason' => $analysis['reason'],
            'late_minutes' => $late,
            'status' => $status,
            'source' => 'web',
        ]);
    }

    public function checkOut(
        Attendance $attendance,
        Carbon $now,
        ?float $lat,
        ?float $lng,
        ?string $photoPath,
        array $meta = [],
    ): Attendance {
        $employee = $attendance->employee;
        $overtime = 0;
        if ($employee->shift) {
            $overtime = $employee->shift->overtimeMinutes($now->format('H:i:s'));
        }
        $branch = $employee->branch;
        $within = GeofenceService::withinRadius(
            $lat,
            $lng,
            $branch?->latitude !== null ? (float) $branch->latitude : null,
            $branch?->longitude !== null ? (float) $branch->longitude : null,
            (int) ($branch?->geofence_radius_m ?? 200),
        );

        $analysis = GeofenceService::analyze($employee, $lat, $lng, $meta);

        $attendance->update([
            'check_out' => $now->format('H:i:s'),
            'check_out_lat' => $lat,
            'check_out_lng' => $lng,
            'check_out_photo_path' => $photoPath,
            'gps_accuracy_m' => $this->number($meta, 'accuracy') ?? $attendance->gps_accuracy_m,
            'gps_speed_mps' => $this->number($meta, 'speed') ?? $attendance->gps_speed_mps,
            'device_id' => $analysis['device_id'] ?? $attendance->device_id,
            'suspicious' => $attendance->suspicious || $analysis['suspicious'],
            'suspicious_reason' => $analysis['reason'] ?: $attendance->suspicious_reason,
            'overtime_minutes' => $overtime,
            'within_geofence' => $attendance->within_geofence ?? $within,
        ]);

        return $attendance->fresh();
    }

    private function number(array $meta, string $key): ?float
    {
        return isset($meta[$key]) && $meta[$key] !== '' ? (float) $meta[$key] : null;
    }
}
