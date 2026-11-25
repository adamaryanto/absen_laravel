<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\OvertimeRequest;
use App\Models\Payroll;
use App\Models\PayrollSetting;
use App\Services\PayrollCalculator;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->period ?: Carbon::now()->format('Y-m');
        $payrolls = Payroll::with('employee')->where('period', $period)->orderBy('employee_id')->paginate(15)->withQueryString();
        $totals = Payroll::where('period', $period)->selectRaw('COUNT(*) as n, SUM(total_pay) as total')->first();

        return view('payroll.index', compact('payrolls', 'period', 'totals'));
    }

    public function generate(Request $request, PayrollCalculator $calc)
    {
        $period = $request->validate(['period' => ['required', 'date_format:Y-m']])['period'];
        $settings = PayrollSetting::current();
        $calc = new PayrollCalculator($settings);
        foreach (Employee::where('status', 'aktif')->get() as $emp) {
            $atts = Attendance::where('employee_id', $emp->id)->where('date', 'like', $period.'%')->get();
            $ots = OvertimeRequest::where('employee_id', $emp->id)->where('status', 'disetujui')->where('date', 'like', $period.'%')->get();
            Payroll::updateOrCreate(
                ['employee_id' => $emp->id, 'period' => $period],
                $calc->calculate($emp, $period, $atts, $ots)
            );
        }

        return redirect()->route('payroll.index', ['period' => $period])->with('success', "Gaji periode {$period} dihitung ulang dari data absensi dan lembur yang disetujui.");
    }

    public function show(Payroll $payroll)
    {
        $payroll->load('employee.branch', 'employee.department', 'employee.shift');

        return view('payroll.show', compact('payroll'));
    }

    public function approve(Payroll $payroll)
    {
        $payroll->update(['status' => 'disetujui']);

        return back()->with('success', 'Slip disetujui. Angka slip dikunci setelah disetujui.');
    }

    public function markPaid(Payroll $payroll)
    {
        $payroll->update(['status' => 'dibayar', 'paid_at' => now()]);

        return back()->with('success', 'Slip ditandai sudah dibayar.');
    }

    public function exportCsv(Request $request)
    {
        $period = $request->period ?: Carbon::now()->format('Y-m');
        $rows = Payroll::with('employee')->where('period', $period)->orderBy('employee_id')->get();
        $csv = "No,Nama,Jabatan,Hadir (hari),Telat (menit),Lembur (jam),Gaji Pokok,Tunjangan,Lembur (Rp),Potongan Telat (Rp),BPJS Kesehatan,BPJS Ketenagakerjaan,PPh 21,Total Diterima\n";
        foreach ($rows as $i => $r) {
            $csv .= implode(',', [$i + 1, '"'.$r->employee->name.'"', '"'.($r->employee->position ?? '').'"', $r->present_days, $r->late_minutes, $r->overtime_hours, $r->basic_salary, $r->allowances, $r->overtime_pay, $r->late_deduction, $r->bpjs_health, $r->bpjs_employment, $r->pph21, $r->total_pay])."\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"rekap-gaji-{$period}.csv\"",
        ]);
    }

    public function settings()
    {
        return view('payroll.settings', ['settings' => PayrollSetting::current()]);
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'late_deduction_per_minute' => ['required', 'integer', 'min:0'],
            'overtime_rate_divisor' => ['required', 'integer', 'min:1'],
            'bpjs_enabled' => ['boolean'],
            'bpjs_health_percent' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'bpjs_employment_percent' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'pph21_enabled' => ['boolean'],
            'auto_checkout_enabled' => ['boolean'],
            'auto_checkout_time' => ['nullable', 'date_format:H:i'],
        ]);
        PayrollSetting::current()->update($data + [
            'bpjs_enabled' => $request->boolean('bpjs_enabled'),
            'pph21_enabled' => $request->boolean('pph21_enabled'),
            'auto_checkout_enabled' => $request->boolean('auto_checkout_enabled'),
        ]);

        return back()->with('success', 'Pengaturan payroll disimpan. BPJS dan PPh 21 tetap ditandai belum dihitung sampai modulnya dibangun.');
    }
}
