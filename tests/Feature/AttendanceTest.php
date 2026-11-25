<?php

namespace Tests\Feature;

use App\Models\Attendance;
use Carbon\Carbon;

class AttendanceTest extends FeatureTestCase
{
    public function test_karyawan_check_in_creates_attendance_record(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 24, 8, 5, 0));
        $employee = $this->makeEmployee();

        $response = $this->actingAs($employee->user)->post('/absensi/masuk', [
            'latitude' => -6.2088,
            'longitude' => 106.8456,
        ]);

        $response->assertRedirect(route('attendance.checkin'));
        $att = Attendance::where('employee_id', $employee->id)->first();
        $this->assertNotNull($att);
        $this->assertSame('2026-11-24', $att->date->toDateString());
        $this->assertSame('08:05:00', $att->check_in);
        $this->assertSame('hadir', $att->status);
        $this->assertTrue((bool) $att->within_geofence);
    }

    public function test_suspicious_gps_is_flagged_and_device_is_bound(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 24, 8, 5, 0));
        $employee = $this->makeEmployee();

        $this->actingAs($employee->user)->post('/absensi/masuk', [
            'latitude' => -6.2088,
            'longitude' => 106.8456,
            'accuracy' => 250,
            'speed' => 8,
            'recorded_at' => now()->subMinutes(10)->toIso8601String(),
            'device_id' => 'device-abc',
        ]);

        $att = Attendance::where('employee_id', $employee->id)->firstOrFail();

        $this->assertTrue((bool) $att->suspicious);
        $this->assertStringContainsString('Akurasi GPS', $att->suspicious_reason);
        $this->assertSame('device-abc', $employee->user->fresh()->device_id);
    }

    public function test_check_in_after_grace_period_is_marked_late(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 24, 8, 30, 0));
        $employee = $this->makeEmployee();

        $this->actingAs($employee->user)->post('/absensi/masuk', []);

        $this->assertDatabaseHas('attendances', [
            'employee_id' => $employee->id,
            'status' => 'telat',
            'late_minutes' => 20,
        ]);
    }

    public function test_check_out_records_overtime_after_shift_end(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 24, 8, 0, 0));
        $employee = $this->makeEmployee();
        $this->actingAs($employee->user)->post('/absensi/masuk', []);

        Carbon::setTestNow(Carbon::create(2026, 11, 24, 19, 30, 0));
        $response = $this->actingAs($employee->user)->post('/absensi/pulang', []);

        $response->assertRedirect(route('attendance.checkin'));
        $att = Attendance::where('employee_id', $employee->id)->first();
        $this->assertSame('19:30:00', $att->check_out);
        $this->assertSame(150, $att->overtime_minutes);
    }

    public function test_check_in_far_from_office_is_flagged_outside_geofence(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 24, 8, 0, 0));
        $employee = $this->makeEmployee();

        // Bandung, about 120 km from the Jakarta office.
        $this->actingAs($employee->user)->post('/absensi/masuk', [
            'latitude' => -6.9175,
            'longitude' => 107.6191,
        ]);

        $this->assertDatabaseHas('attendances', [
            'employee_id' => $employee->id,
            'within_geofence' => false,
        ]);
    }
}
