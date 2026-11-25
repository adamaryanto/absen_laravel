<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Payroll;
use App\Models\PayrollSetting;
use App\Models\User;
use App\Services\PayrollCalculator;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class PayrollTest extends FeatureTestCase
{
    public function test_payroll_total_matches_seeded_attendance(): void
    {
        $employee = $this->makeEmployee(['basic_salary' => 5200000]);
        $settings = PayrollSetting::current();
        $settings->update(['bpjs_enabled' => false, 'pph21_enabled' => false]);

        // 5 hadir days, one 20 minutes late, one day with 120 overtime minutes.
        foreach (['2026-11-02', '2026-11-03', '2026-11-04', '2026-11-05', '2026-11-06'] as $i => $date) {
            Attendance::create([
                'employee_id' => $employee->id,
                'date' => $date,
                'check_in' => '08:00:00',
                'check_out' => '17:00:00',
                'late_minutes' => $i === 0 ? 20 : 0,
                'overtime_minutes' => $i === 4 ? 120 : 0,
                'status' => $i === 0 ? 'telat' : 'hadir',
                'source' => 'web',
            ]);
        }

        $calc = new PayrollCalculator($settings);
        $atts = Attendance::where('employee_id', $employee->id)->where('date', 'like', '2026-11%')->get();
        $result = $calc->calculate($employee, '2026-11', $atts, new Collection);

        // basic 5.200.000 + allowances 550.000 + lembur 2 jam x (5.200.000/173 = 30.057,80)
        // = 60.116 (rounded) - telat 20 mnt x 1.000 = 20.000  => 5.790.116
        $this->assertSame(5, $result['present_days']);
        $this->assertSame(20, $result['late_minutes']);
        $this->assertSame(2.0, $result['overtime_hours']);
        $this->assertSame(60116, $result['overtime_pay']);
        $this->assertSame(20000, $result['late_deduction']);
        $this->assertSame(5790116, $result['total_pay']);
    }

    public function test_generate_endpoint_recalculates_all_payroll_from_attendance(): void
    {
        $this->makeAdmin();
        $employee = $this->makeEmployee();
        Attendance::create([
            'employee_id' => $employee->id,
            'date' => Carbon::now()->toDateString(),
            'check_in' => '08:00:00',
            'check_out' => '17:00:00',
            'late_minutes' => 0,
            'overtime_minutes' => 0,
            'status' => 'hadir',
            'source' => 'web',
        ]);

        $period = Carbon::now()->format('Y-m');
        $response = $this->actingAs(User::where('email', 'admin@example.com')->first())
            ->post('/payroll/hitung', ['period' => $period]);

        $response->assertRedirect(route('payroll.index', ['period' => $period]));
        $payroll = Payroll::where('employee_id', $employee->id)->where('period', $period)->first();
        $this->assertNotNull($payroll);
        $this->assertSame(1, $payroll->present_days);
        $this->assertSame(5200000 + 550000, $payroll->total_pay);
    }

    public function test_karyawan_cannot_generate_payroll(): void
    {
        $employee = $this->makeEmployee();
        $this->actingAs($employee->user)
            ->post('/payroll/hitung', ['period' => Carbon::now()->format('Y-m')])
            ->assertForbidden();
    }
}
