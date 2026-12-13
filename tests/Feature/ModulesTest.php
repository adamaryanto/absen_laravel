<?php

namespace Tests\Feature;

use App\Models\ActivityReport;
use App\Models\Position;
use App\Models\Reimbursement;
use App\Models\TrustedDevice;
use Carbon\Carbon;

class ModulesTest extends FeatureTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow();
    }

    public function test_reimbursement_can_be_submitted_and_approved(): void
    {
        $employee = $this->makeEmployee();
        $admin = $this->makeAdmin();

        $this->actingAs($employee->user)->post(route('reimbursements.store'), [
            'category' => 'transport',
            'amount' => 50000,
            'expense_date' => '2026-12-01',
            'description' => 'Kunjungan ke cabang',
        ])->assertRedirect(route('reimbursements.index'));

        $row = Reimbursement::firstOrFail();
        $this->assertSame('menunggu', $row->status);
        $this->assertSame($employee->id, $row->employee_id);

        $this->actingAs($employee->user)->post(route('reimbursements.approve', $row))->assertForbidden();

        $this->actingAs($admin)->post(route('reimbursements.approve', $row))->assertRedirect();

        $this->assertSame('disetujui', $row->fresh()->status);
        $this->assertSame($admin->id, $row->fresh()->approver_id);
    }

    public function test_activity_report_is_visible_to_admin_and_scoped_to_owner(): void
    {
        $employee = $this->makeEmployee();
        $admin = $this->makeAdmin();

        $this->actingAs($employee->user)->post(route('activity-reports.store'), [
            'activity_date' => '2026-12-10',
            'title' => 'Menyiapkan laporan stok',
            'description' => 'Stok cabang diperiksa dan dicatat.',
            'minutes' => 90,
        ])->assertRedirect(route('activity-reports.index'));

        $report = ActivityReport::firstOrFail();
        $this->assertSame($employee->id, $report->employee_id);

        $this->actingAs($admin)->get(route('activity-reports.index', ['from' => '2026-12-01', 'to' => '2026-12-31']))
            ->assertOk()
            ->assertSee('Menyiapkan laporan stok');
    }

    public function test_kpi_percentage_comes_from_recorded_target_and_sales(): void
    {
        $employee = $this->makeEmployee();
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(route('kpi-sales.target.store'), [
            'employee_id' => $employee->id,
            'period' => '2026-12',
            'target_amount' => 1000000,
        ])->assertRedirect();

        $this->actingAs($employee->user)->post(route('kpi-sales.sale.store'), [
            'date' => '2026-12-05',
            'amount' => 250000,
            'description' => 'Proyek A',
        ])->assertRedirect();

        $this->actingAs($admin)->get(route('kpi-sales.index', ['period' => '2026-12']))
            ->assertOk()
            ->assertSee('Rp 1.000.000')
            ->assertSee('Rp 250.000')
            ->assertSee('25%');
    }

    public function test_position_cannot_be_deleted_while_assigned_to_employee(): void
    {
        $employee = $this->makeEmployee();
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(route('positions.store'), [
            'name' => 'Kepala Produksi',
            'level' => 2,
        ])->assertRedirect(route('positions.index'));

        $position = Position::firstOrFail();
        $employee->update(['position_id' => $position->id]);

        $this->actingAs($admin)->delete(route('positions.destroy', $position))->assertStatus(422);

        $employee->update(['position_id' => null]);

        $this->actingAs($admin)->delete(route('positions.destroy', $position))->assertRedirect(route('positions.index'));
        $this->assertDatabaseMissing('positions', ['id' => $position->id]);
    }

    public function test_all_module_pages_render(): void
    {
        $employee = $this->makeEmployee();
        $admin = $this->makeAdmin();

        foreach ([
            'reimbursements.index', 'activity-reports.index', 'kpi-sales.index',
            'positions.index', 'positions.create', 'device-security.index',
        ] as $route) {
            $this->actingAs($admin)->get(route($route))->assertOk()->assertDontSee('Segera hadir');
        }

        $this->actingAs($employee->user)->get(route('reimbursements.create'))->assertOk();
        $this->actingAs($employee->user)->get(route('activity-reports.create'))->assertOk();
        $this->actingAs($employee->user)->get(route('kpi-sales.index'))->assertOk();
    }

    public function test_device_security_lists_pending_devices_and_suspicious_attendance(): void
    {
        $employee = $this->makeEmployee();
        $admin = $this->makeAdmin();

        Carbon::setTestNow(Carbon::create(2026, 12, 1, 8, 5, 0));
        $this->actingAs($employee->user)->post('/absensi/masuk', [
            'latitude' => -6.2088,
            'longitude' => 106.8456,
            'device_id' => 'device-utama',
        ]);

        $this->assertDatabaseHas('trusted_devices', [
            'user_id' => $employee->user_id,
            'device_id' => 'device-utama',
            'status' => 'disetujui',
        ]);

        Carbon::setTestNow(Carbon::create(2026, 12, 2, 8, 5, 0));
        $this->actingAs($employee->user)->post('/absensi/masuk', [
            'latitude' => -6.2088,
            'longitude' => 106.8456,
            'accuracy' => 250,
            'device_id' => 'device-baru',
        ]);

        $pending = TrustedDevice::where('device_id', 'device-baru')->firstOrFail();
        $this->assertSame('menunggu', $pending->status);

        $this->actingAs($admin)->get(route('device-security.index'))
            ->assertOk()
            ->assertSee('Akurasi GPS')
            ->assertSee('Menunggu');

        $this->actingAs($admin)->post(route('device-security.approve', $pending))->assertRedirect();
        $this->assertSame('device-baru', $employee->user->fresh()->device_id);
    }
}
