<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with('employee');
        Auth::user()->applyAttendanceScope($query);

        $attendances = $query
            ->when($request->date, fn ($q, $d) => $q->where('date', $d), fn ($q) => $q->where('date', Carbon::today()))
            ->when($request->employee_id, fn ($q, $e) => $q->where('employee_id', $e))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->orderBy('date', 'desc')->orderBy('check_in')->paginate(20)->withQueryString();

        return view('attendance.index', [
            'attendances' => $attendances,
            'employees' => Employee::orderBy('name')->get(),
        ]);
    }

    public function show(Attendance $attendance)
    {
        $attendance->load('employee.shift', 'employee.branch');

        return view('attendance.show', compact('attendance'));
    }

    public function checkInForm()
    {
        $employee = Auth::user()->employee;
        abort_unless($employee, 403, 'Akun ini belum terhubung ke data karyawan.');
        $today = Attendance::where('employee_id', $employee->id)->where('date', Carbon::today())->first();

        return view('attendance.checkin', compact('employee', 'today'));
    }

    public function checkIn(Request $request, AttendanceService $service)
    {
        $employee = Auth::user()->employee;
        abort_unless($employee, 403, 'Akun ini belum terhubung ke data karyawan.');
        $data = $request->validate([
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'accuracy' => ['nullable', 'numeric'],
            'speed' => ['nullable', 'numeric'],
            'recorded_at' => ['nullable', 'string', 'max:50'],
            'device_id' => ['nullable', 'string', 'max:100'],
        ]);
        if (Attendance::where('employee_id', $employee->id)->where('date', Carbon::today())->exists()) {
            return back()->withErrors(['check_in' => 'Anda sudah absen masuk hari ini.']);
        }
        $photoPath = $request->file('photo')?->store('attendance-photos', 'public');
        $att = $service->checkIn(
            $employee,
            Carbon::now(),
            $data['latitude'] ?? null,
            $data['longitude'] ?? null,
            $photoPath,
            [
                'accuracy' => $data['accuracy'] ?? null,
                'speed' => $data['speed'] ?? null,
                'recorded_at' => $data['recorded_at'] ?? null,
                'device_id' => $data['device_id'] ?? null,
            ],
        );

        $msg = $att->within_geofence === false
            ? 'Absen masuk tercatat, tetapi lokasi Anda di luar radius kantor. Admin akan meninjau catatan ini.'
            : 'Absen masuk tercatat.';

        return redirect()->route('attendance.checkin')->with('success', $msg);
    }

    public function checkOut(Request $request, AttendanceService $service)
    {
        $employee = Auth::user()->employee;
        abort_unless($employee, 403, 'Akun ini belum terhubung ke data karyawan.');
        $data = $request->validate([
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'accuracy' => ['nullable', 'numeric'],
            'speed' => ['nullable', 'numeric'],
            'recorded_at' => ['nullable', 'string', 'max:50'],
            'device_id' => ['nullable', 'string', 'max:100'],
        ]);
        $att = Attendance::where('employee_id', $employee->id)->where('date', Carbon::today())->first();
        abort_unless($att && $att->check_in && ! $att->check_out, 422, 'Belum ada absen masuk hari ini atau Anda sudah absen pulang.');
        $photoPath = $request->file('photo')?->store('attendance-photos', 'public');
        $service->checkOut(
            $att,
            Carbon::now(),
            $data['latitude'] ?? null,
            $data['longitude'] ?? null,
            $photoPath,
            [
                'accuracy' => $data['accuracy'] ?? null,
                'speed' => $data['speed'] ?? null,
                'recorded_at' => $data['recorded_at'] ?? null,
                'device_id' => $data['device_id'] ?? null,
            ],
        );

        return redirect()->route('attendance.checkin')->with('success', 'Absen pulang tercatat.');
    }
}
