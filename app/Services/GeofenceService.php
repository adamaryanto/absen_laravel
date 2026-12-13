<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\TrustedDevice;
use Carbon\Carbon;

/**
 * Geofence check for online attendance.
 * Distance is the haversine distance in metres between two GPS points.
 *
 * A browser cannot see a fake-location app directly. This service checks the
 * symptoms instead: weak accuracy, movement while tapping, stale coordinates,
 * impossible travel since the previous check-in, and an unregistered device.
 */
class GeofenceService
{
    public static function distanceMeters(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earth = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 2 * $earth * asin(min(1, sqrt($a)));
    }

    public static function withinRadius(?float $lat, ?float $lng, ?float $officeLat, ?float $officeLng, int $radiusM): ?bool
    {
        if ($lat === null || $lng === null || $officeLat === null || $officeLng === null) {
            return null;
        }

        return static::distanceMeters($lat, $lng, $officeLat, $officeLng) <= $radiusM;
    }

    public static function analyze(Employee $employee, ?float $lat, ?float $lng, array $meta = []): array
    {
        $reasons = [];

        $accuracy = isset($meta['accuracy']) ? (float) $meta['accuracy'] : null;
        if ($accuracy !== null && $accuracy > 100) {
            $reasons[] = 'Akurasi GPS lebih dari 100 meter';
        }

        $speed = isset($meta['speed']) ? (float) $meta['speed'] : null;
        if ($speed !== null && $speed > 3) {
            $reasons[] = 'Perangkat bergerak saat absen';
        }

        if (! empty($meta['recorded_at'])) {
            $diff = abs(now()->diffInSeconds(Carbon::parse($meta['recorded_at'])));
            if ($diff > 180) {
                $reasons[] = 'Waktu titik GPS tidak sesuai dengan waktu absen';
            }
        }

        if ($lat !== null && $lng !== null) {
            $previous = Attendance::where('employee_id', $employee->id)
                ->whereNotNull('check_in_lat')
                ->whereNotNull('check_in_lng')
                ->where('date', '<', now()->toDateString())
                ->latest('date')
                ->first();

            if ($previous) {
                $meters = static::distanceMeters(
                    (float) $previous->check_in_lat,
                    (float) $previous->check_in_lng,
                    $lat,
                    $lng,
                );
                $minutes = max(1, (int) $previous->created_at->diffInMinutes(now()));

                if ($meters > 500 && ($meters / ($minutes * 60)) > 30) {
                    $reasons[] = 'Perpindahan lokasi tidak wajar sejak absen sebelumnya';
                }
            }
        }

        $device = $meta['device_id'] ?? null;
        $user = $employee->user;

        if ($device && $user) {
            $trusted = TrustedDevice::firstOrCreate(
                ['user_id' => $user->id, 'device_id' => $device],
                ['tenant_id' => $user->tenant_id, 'status' => 'menunggu', 'first_seen_at' => now()],
            );

            if (! $user->device_id) {
                $user->update(['device_id' => $device]);
                $trusted->update(['status' => 'disetujui', 'verified_at' => now()]);
            } elseif ($user->device_id !== $device) {
                if ($trusted->status !== 'ditolak') {
                    $trusted->update(['status' => 'menunggu', 'verified_at' => null]);
                }
                $reasons[] = 'Absen dari perangkat yang belum terdaftar';
            }
        }

        return [
            'suspicious' => $reasons !== [],
            'reason' => implode('; ', $reasons) ?: null,
            'device_id' => $device,
        ];
    }
}
