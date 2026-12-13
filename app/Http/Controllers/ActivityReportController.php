<?php

namespace App\Http\Controllers;

use App\Models\ActivityReport;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->from ?: Carbon::today()->subDays(6)->toDateString();
        $to = $request->to ?: Carbon::today()->toDateString();

        $query = ActivityReport::with('employee');
        Auth::user()->applyAttendanceScope($query);

        if (! Auth::user()->isAdmin()) {
            $query->whereHas('employee', fn ($q) => $q->where('user_id', Auth::id()));
        }

        $rows = $query
            ->whereBetween('activity_date', [$from, $to])
            ->when($request->employee_id, fn ($q, $id) => $q->where('employee_id', $id))
            ->latest('activity_date')
            ->paginate(15)
            ->withQueryString();

        return view('activity-reports.index', [
            'rows' => $rows,
            'from' => $from,
            'to' => $to,
            'employees' => Auth::user()->isAdmin() ? Employee::orderBy('name')->get() : collect(),
        ]);
    }

    public function create()
    {
        return view('activity-reports.form', [
            'item' => new ActivityReport,
            'employees' => Auth::user()->isAdmin() ? Employee::orderBy('name')->get() : collect(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => ['nullable', 'exists:employees,id'],
            'activity_date' => ['required', 'date'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'minutes' => ['nullable', 'integer', 'min:0', 'max:1440'],
        ]);

        ActivityReport::create([
            'employee_id' => $this->employeeFor($request)->id,
            'activity_date' => $data['activity_date'],
            'title' => $data['title'],
            'description' => $data['description'],
            'minutes' => $data['minutes'] ?: null,
        ]);

        return redirect()->route('activity-reports.index')->with('success', 'Laporan aktivitas disimpan.');
    }

    public function destroy(ActivityReport $report)
    {
        abort_unless(
            Auth::user()->isAdmin() || $report->employee?->user_id === Auth::id(),
            403,
        );

        $report->delete();

        return redirect()->route('activity-reports.index')->with('success', 'Laporan aktivitas dihapus.');
    }

    public function exportCsv(Request $request)
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $from = $request->from ?: Carbon::today()->subDays(6)->toDateString();
        $to = $request->to ?: Carbon::today()->toDateString();

        $rows = ActivityReport::with('employee')
            ->whereBetween('activity_date', [$from, $to])
            ->when($request->employee_id, fn ($q, $id) => $q->where('employee_id', $id))
            ->orderBy('activity_date')
            ->get();

        $csv = "Tanggal,No,Nama,Aktivitas,Menit,Keterangan\n";
        foreach ($rows as $row) {
            $csv .= implode(',', [
                $row->activity_date->toDateString(),
                '"'.$row->employee->employee_no.'"',
                '"'.$row->employee->name.'"',
                '"'.str_replace('"', '""', $row->title).'"',
                $row->minutes ?? '',
                '"'.str_replace('"', '""', $row->description).'"',
            ])."\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"laporan-aktivitas-{$from}-{$to}.csv\"",
        ]);
    }

    private function employeeFor(Request $request): Employee
    {
        if (Auth::user()->isAdmin() && $request->employee_id) {
            return Employee::findOrFail($request->employee_id);
        }

        $employee = Auth::user()->employee;
        abort_unless($employee, 403, 'Akun Anda belum terhubung ke data karyawan.');

        return $employee;
    }
}
