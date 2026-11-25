<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class EmployeeFormTest extends FeatureTestCase
{
    public function test_employee_can_be_created_with_empty_optional_fields(): void
    {
        $admin = $this->makeAdmin();
        $branch = $this->makeBranch();
        $department = Department::create(['branch_id' => $branch->id, 'name' => 'Produksi']);

        $this->actingAs($admin)->post('/karyawan', [
            'name' => 'Karyawan Baru',
            'employee_no' => '',
            'email' => '',
            'phone' => '',
            'position' => '',
            'branch_id' => $branch->id,
            'department_id' => $department->id,
            'shift_id' => '',
            'supervisor_id' => '',
            'status' => 'aktif',
            'join_date' => '',
            'basic_salary' => '1000000',
            'allowance_transport' => '',
            'allowance_meal' => '',
            'annual_leave_balance' => '',
            'pin' => '',
        ])->assertRedirect(route('employees.index'));

        $employee = Employee::where('name', 'Karyawan Baru')->firstOrFail();

        $this->assertSame(1000000, (int) $employee->basic_salary);
        $this->assertSame(0, (int) $employee->allowance_transport);
        $this->assertSame(0, (int) $employee->allowance_meal);
        $this->assertSame(12, (int) $employee->annual_leave_balance);
        $this->assertNull($employee->shift_id);
        $this->assertNull($employee->supervisor_id);
    }

    public function test_employee_login_password_can_be_set_and_changed(): void
    {
        $admin = $this->makeAdmin();
        $branch = $this->makeBranch();
        $department = Department::create(['branch_id' => $branch->id, 'name' => 'Keuangan']);

        $payload = [
            'name' => 'Karyawan Password',
            'email' => 'password-karyawan@perusahaan.test',
            'phone' => '0817'.random_int(10000000, 99999999),
            'position' => 'Staff',
            'branch_id' => $branch->id,
            'department_id' => $department->id,
            'status' => 'aktif',
            'basic_salary' => '5000000',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ];

        $this->actingAs($admin)->post('/karyawan', $payload)->assertRedirect(route('employees.index'));

        $employee = Employee::where('name', 'Karyawan Password')->firstOrFail();
        $user = User::where('email', 'password-karyawan@perusahaan.test')->firstOrFail();

        $this->assertTrue(Hash::check('rahasia123', $user->password));

        $payload['password'] = 'gantipassword123';
        $payload['password_confirmation'] = 'gantipassword123';

        $this->actingAs($admin)->put('/karyawan/'.$employee->id, $payload)->assertRedirect(route('employees.index'));

        $this->assertTrue(Hash::check('gantipassword123', $user->fresh()->password));
    }
}
