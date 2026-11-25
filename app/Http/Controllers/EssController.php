<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\Payroll;
use Illuminate\Support\Facades\Auth;

class EssController extends Controller
{
    public function profile()
    {
        $employee = Auth::user()->employee;
        abort_unless($employee, 403, 'Akun ini belum terhubung ke data karyawan.');
        $employee->load('branch', 'department', 'shift');

        return view('ess.profile', compact('employee'));
    }

    public function attendance()
    {
        $employee = Auth::user()->employee;
        abort_unless($employee, 403, 'Akun ini belum terhubung ke data karyawan.');
        $rows = Attendance::where('employee_id', $employee->id)->orderBy('date', 'desc')->paginate(20);

        return view('ess.attendance', compact('employee', 'rows'));
    }

    public function slips()
    {
        $employee = Auth::user()->employee;
        abort_unless($employee, 403, 'Akun ini belum terhubung ke data karyawan.');
        $payrolls = $employee->payrolls()->orderBy('period', 'desc')->paginate(12);

        return view('ess.slips', compact('employee', 'payrolls'));
    }

    public function slip(Payroll $payroll)
    {
        $employee = Auth::user()->employee;
        abort_unless($employee && $payroll->employee_id === $employee->id, 403, 'Slip ini bukan milik Anda.');
        $payroll->load('employee.branch', 'employee.department', 'employee.shift');

        return view('payroll.show', compact('payroll'));
    }

    public function announcements()
    {
        $employee = Auth::user()->employee;
        $items = Announcement::where(function ($q) use ($employee) {
            $q->whereNull('branch_id');
            if ($employee) {
                $q->orWhere('branch_id', $employee->branch_id);
            }
        })->latest('published_at')->paginate(15);

        return view('ess.announcements', compact('items'));
    }
}
