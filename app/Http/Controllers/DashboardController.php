<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\OvertimeRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today();

        if (! $user->isAdmin()) {
            $employee = $user->employee;

            if (! $employee) {
                return view('dashboard.karyawan', [
                    'employee' => null,
                    'today' => null,
                    'monthStats' => null,
                    'pendingLeaves' => 0,
                    'pendingOvertime' => 0,
                    'announcements' => Announcement::latest('published_at')->take(5)->get(),
                ]);
            }

            $todayAtt = Attendance::where('employee_id', $employee->id)->where('date', $today)->first();
            $announcements = Announcement::where(function ($query) use ($employee) {
                $query->whereNull('branch_id')->orWhere('branch_id', $employee->branch_id);
            })->latest('published_at')->take(5)->get();

            $monthAttendances = Attendance::where('employee_id', $employee->id)
                ->where('date', 'like', $today->format('Y-m').'%')
                ->get();

            $monthStats = [
                'hadir' => $monthAttendances->whereIn('status', ['hadir', 'telat'])->count(),
                'telat' => (int) $monthAttendances->sum('late_minutes'),
                'lembur' => (int) $monthAttendances->sum('overtime_minutes'),
                'cuti' => (int) $employee->annual_leave_balance,
            ];

            $pendingLeaves = LeaveRequest::where('employee_id', $employee->id)->where('status', 'menunggu')->count();
            $pendingOvertime = OvertimeRequest::where('employee_id', $employee->id)->where('status', 'menunggu')->count();

            return view('dashboard.karyawan', compact('employee', 'todayAtt', 'monthStats', 'pendingLeaves', 'pendingOvertime', 'announcements'));
        }

        $employeeQuery = Employee::where('status', 'aktif')->with(['shift', 'department']);
        $user->applyDataScope($employeeQuery);
        $employees = $employeeQuery->get();

        $attendanceQuery = Attendance::where('date', $today);
        $user->applyAttendanceScope($attendanceQuery);
        $todayAtts = $attendanceQuery->get()->keyBy('employee_id');
        $notCheckedIn = $employees->filter(fn ($employee) => ! isset($todayAtts[$employee->id]));
        $checkedIn = $todayAtts->filter(fn ($attendance) => $attendance->check_in !== null);
        $lateToday = $todayAtts->filter(fn ($attendance) => $attendance->late_minutes > 0);
        $pendingLeaves = LeaveRequest::with('employee')->where('status', 'menunggu')->latest()->get();
        $pendingOvertime = OvertimeRequest::with('employee')->where('status', 'menunggu')->latest()->get();
        $announcements = Announcement::latest('published_at')->take(5)->get();

        $stats = [
            'aktif' => $employees->count(),
            'hadir' => $checkedIn->count(),
            'belum' => $notCheckedIn->count(),
            'terlambat' => $lateToday->count(),
            'menunggu' => $pendingLeaves->count() + $pendingOvertime->count(),
        ];

        return view('dashboard.admin', compact('employees', 'todayAtts', 'notCheckedIn', 'lateToday', 'pendingLeaves', 'pendingOvertime', 'announcements', 'today', 'stats'));
    }
}
