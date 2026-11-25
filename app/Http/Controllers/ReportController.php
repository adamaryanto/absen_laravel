<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function attendance(Request $request)
    {
        $from = $request->from ?: Carbon::today()->subDays(6)->toDateString();
        $to = $request->to ?: Carbon::today()->toDateString();
        $query = Attendance::with('employee.department');
        Auth::user()->applyAttendanceScope($query);

        $rows = $query
            ->whereBetween('date', [$from, $to])
            ->when($request->employee_id, fn ($q, $e) => $q->where('employee_id', $e))
            ->when($request->department_id, fn ($q, $d) => $q->whereHas('employee', fn ($e) => $e->where('department_id', $d)))
            ->orderBy('date', 'desc')->orderBy('check_in')
            ->paginate(25)->withQueryString();

        return view('reports.attendance', [
            'rows' => $rows, 'from' => $from, 'to' => $to,
            'employees' => Employee::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function attendanceCsv(Request $request)
    {
        $from = $request->from ?: Carbon::today()->subDays(6)->toDateString();
        $to = $request->to ?: Carbon::today()->toDateString();
        $query = Attendance::with('employee.department');
        Auth::user()->applyAttendanceScope($query);

        $rows = $query
            ->whereBetween('date', [$from, $to])
            ->when($request->employee_id, fn ($q, $e) => $q->where('employee_id', $e))
            ->orderBy('date')->orderBy('check_in')->get();
        $csv = "Tanggal,No,Nama,Bagian,Masuk,Pulang,Telat (menit),Lembur (menit),Status,Di Dalam Radius\n";
        foreach ($rows as $r) {
            $csv .= implode(',', [
                $r->date->toDateString(), '"'.$r->employee->employee_no.'"', '"'.$r->employee->name.'"',
                '"'.($r->employee->department->name ?? '').'"', $r->check_in ?? '', $r->check_out ?? '',
                $r->late_minutes, $r->overtime_minutes, $r->status,
                $r->within_geofence === null ? 'tidak ada GPS' : ($r->within_geofence ? 'ya' : 'tidak'),
            ])."\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"laporan-kehadiran-{$from}-{$to}.csv\"",
        ]);
    }
}
