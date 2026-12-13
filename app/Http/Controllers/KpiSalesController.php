<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\SalesRecord;
use App\Models\SalesTarget;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class KpiSalesController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->period ?: Carbon::today()->format('Y-m');
        abort_unless(preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $period), 422, 'Periode tidak valid.');

        return view('kpi-sales.index', [
            'period' => $period,
            'rows' => $this->rowsFor($period, $request->employee_id),
            'employees' => Auth::user()->isAdmin() ? Employee::orderBy('name')->get() : collect(),
            'canManage' => Auth::user()->isAdmin(),
            'records' => SalesRecord::with('employee')
                ->when(! Auth::user()->isAdmin(), fn ($q) => $q->where('employee_id', Auth::user()->employee?->id ?? 0))
                ->when($request->employee_id, fn ($q, $id) => $q->where('employee_id', $id))
                ->whereBetween('date', $this->periodRange($period))
                ->latest('date')
                ->take(20)
                ->get(),
        ]);
    }

    public function storeTarget(Request $request)
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'period' => ['required', 'string', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'target_amount' => ['required', 'integer', 'min:0'],
        ]);

        SalesTarget::updateOrCreate(
            ['employee_id' => $data['employee_id'], 'period' => $data['period']],
            ['target_amount' => $data['target_amount']],
        );

        return redirect()->route('kpi-sales.index', ['period' => $data['period']])->with('success', 'Target penjualan disimpan.');
    }

    public function storeSale(Request $request)
    {
        $data = $request->validate([
            'employee_id' => ['nullable', 'exists:employees,id'],
            'date' => ['required', 'date'],
            'amount' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        SalesRecord::create([
            'employee_id' => $this->employeeFor($request)->id,
            'date' => $data['date'],
            'amount' => $data['amount'],
            'description' => $data['description'] ?: null,
        ]);

        return redirect()->route('kpi-sales.index', ['period' => Carbon::parse($data['date'])->format('Y-m')])
            ->with('success', 'Penjualan dicatat.');
    }

    public function destroySale(SalesRecord $record)
    {
        abort_unless(
            Auth::user()->isAdmin() || $record->employee?->user_id === Auth::id(),
            403,
        );

        $record->delete();

        return redirect()->route('kpi-sales.index')->with('success', 'Catatan penjualan dihapus.');
    }

    public function exportCsv(Request $request)
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $period = $request->period ?: Carbon::today()->format('Y-m');
        abort_unless(preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $period), 422, 'Periode tidak valid.');

        $csv = "Periode,No,Nama,Target,Capaian,Pencapaian (%)\n";
        foreach ($this->rowsFor($period, $request->employee_id) as $row) {
            $csv .= implode(',', [
                $period,
                '"'.$row['employee']->employee_no.'"',
                '"'.$row['employee']->name.'"',
                $row['target'],
                $row['achieved'],
                $row['percentage'] ?? '',
            ])."\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"kpi-sales-{$period}.csv\"",
        ]);
    }

    private function rowsFor(string $period, ?int $employeeId = null): Collection
    {
        $admin = Auth::user()->isAdmin();

        $employees = Employee::query();
        Auth::user()->applyDataScope($employees);

        if (! $admin) {
            $employees->whereKey(Auth::user()->employee?->id ?? 0);
        }

        if ($employeeId) {
            $employees->whereKey($employeeId);
        }

        $employees = $employees->orderBy('name')->get();
        $ids = $employees->pluck('id');

        $targets = SalesTarget::where('period', $period)
            ->whereIn('employee_id', $ids)
            ->get()
            ->keyBy('employee_id');

        $totals = SalesRecord::whereIn('employee_id', $ids)
            ->whereBetween('date', $this->periodRange($period))
            ->selectRaw('employee_id, SUM(amount) as achieved')
            ->groupBy('employee_id')
            ->pluck('achieved', 'employee_id');

        return $employees->map(function (Employee $employee) use ($targets, $totals) {
            $target = (int) ($targets->get($employee->id)?->target_amount ?? 0);
            $achieved = (int) ($totals->get($employee->id) ?? 0);

            return [
                'employee' => $employee,
                'target' => $target,
                'achieved' => $achieved,
                'percentage' => $target > 0 ? round($achieved / $target * 100, 1) : null,
            ];
        })->sortByDesc(fn (array $row) => $row['percentage'] ?? -1)->values();
    }

    private function periodRange(string $period): array
    {
        $start = Carbon::createFromFormat('Y-m', $period)->startOfMonth();

        return [$start->toDateString(), $start->copy()->endOfMonth()->toDateString()];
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
