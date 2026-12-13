<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\TrustedDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeviceSecurityController extends Controller
{
    public function index(Request $request)
    {
        $devices = TrustedDevice::with('user.employee');
        $this->applyScope($devices, 'user.employee');
        $devices = $devices->latest('first_seen_at')->take(100)->get();

        $flags = Attendance::with('employee')->where('suspicious', true);
        Auth::user()->applyAttendanceScope($flags);
        $flags = $flags->when($request->reviewed === '0', fn ($q) => $q->whereNull('suspicious_reviewed_at'))
            ->latest('date')
            ->take(20)
            ->get();

        return view('device-security.index', [
            'devices' => $devices,
            'flags' => $flags,
            'showReviewed' => $request->reviewed === '1',
        ]);
    }

    public function approve(TrustedDevice $device)
    {
        TrustedDevice::where('user_id', $device->user_id)
            ->where('status', 'disetujui')
            ->where('id', '!=', $device->id)
            ->update(['status' => 'dicabut', 'verified_at' => now()]);

        $device->update(['status' => 'disetujui', 'verified_at' => now()]);
        $device->user->update(['device_id' => $device->device_id]);

        return redirect()->route('device-security.index')->with('success', 'Perangkat disetujui dan terikat ke akun.');
    }

    public function reject(TrustedDevice $device)
    {
        $device->update(['status' => 'ditolak', 'verified_at' => null]);

        return redirect()->route('device-security.index')->with('success', 'Perangkat ditolak.');
    }

    public function revoke(TrustedDevice $device)
    {
        $device->update(['status' => 'dicabut', 'verified_at' => null]);

        if ($device->user->device_id === $device->device_id) {
            $device->user->update(['device_id' => null]);
        }

        return redirect()->route('device-security.index')->with('success', 'Ikatan perangkat dicabut.');
    }

    public function review(Request $request, Attendance $attendance)
    {
        $data = $request->validate([
            'suspicious_review_note' => ['nullable', 'string', 'max:500'],
        ]);

        $attendance->update([
            'suspicious_reviewed_at' => now(),
            'suspicious_review_note' => $data['suspicious_review_note'] ?: null,
        ]);

        return redirect()->route('device-security.index')->with('success', 'Tinjauan absensi disimpan.');
    }

    private function applyScope($query, string $relation): void
    {
        $user = Auth::user();

        if (! $user->scope_id) {
            return;
        }

        match ($user->scope_type) {
            'branch' => $query->whereHas($relation, fn ($q) => $q->where('branch_id', $user->scope_id)),
            'department' => $query->whereHas($relation, fn ($q) => $q->where('department_id', $user->scope_id)),
            'supervisor' => $query->whereHas($relation, fn ($q) => $q->where('supervisor_id', $user->scope_id)),
            default => null,
        };
    }
}
