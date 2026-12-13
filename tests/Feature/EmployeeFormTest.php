<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Tenant;
use App\Models\TenantRole;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class EmployeeFormTest extends FeatureTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Tenant::set(null);
    }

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

    public function test_existing_account_can_be_linked_without_changing_its_role(): void
    {
        $admin = $this->makeAdmin();
        $branch = $this->makeBranch();
        $department = Department::create(['branch_id' => $branch->id, 'name' => 'Umum']);

        $this->actingAs($admin)->post('/karyawan', [
            'name' => 'Admin Terhubung',
            'email' => $admin->email,
            'branch_id' => $branch->id,
            'department_id' => $department->id,
            'status' => 'aktif',
            'basic_salary' => '0',
        ])->assertRedirect(route('employees.index'));

        $employee = Employee::where('email', $admin->email)->firstOrFail();

        $this->assertSame($admin->id, $employee->user_id);
        $this->assertSame('admin_hr', $admin->fresh()->role);
        $this->assertSame((int) $admin->is_admin, (int) $admin->fresh()->is_admin);
    }

    public function test_role_management_link_only_appears_with_permission(): void
    {
        $admin = $this->makeAdmin();
        $this->actingAs($admin)->get(route('employees.index'))
            ->assertOk()
            ->assertSee('Kelola peran');

        $tenant = Tenant::create(['name' => 'PT Tanpa Akses', 'slug' => 'pt-tanpa-akses', 'phone' => '0211111111']);
        $role = TenantRole::create([
            'tenant_id' => $tenant->id,
            'name' => 'Admin Finance',
            'permissions' => ['dashboard', 'employees.view'],
            'is_admin' => true,
        ]);
        $staff = User::create([
            'tenant_id' => $tenant->id,
            'tenant_role_id' => $role->id,
            'role' => 'Admin Finance',
            'is_admin' => true,
            'name' => 'Admin Tanpa Akses',
            'email' => 'admin-tanpa-akses@perusahaan.test',
            'password' => Hash::make('password'),
        ]);

        $this->actingAs($staff)->get(route('employees.index'))
            ->assertOk()
            ->assertDontSee('Kelola peran');
    }

    public function test_employee_creation_can_choose_role_and_data_scope(): void
    {
        $tenant = Tenant::create(['name' => 'PT Contoh', 'slug' => 'pt-contoh', 'phone' => '0210000000']);
        $admin = $this->makeAdmin();
        $admin->update(['tenant_id' => $tenant->id]);
        Tenant::set($tenant->id);

        $role = TenantRole::create([
            'tenant_id' => $tenant->id,
            'name' => 'Supervisi',
            'permissions' => ['dashboard'],
            'is_admin' => true,
        ]);

        $branch = $this->makeBranch();
        $department = Department::create(['branch_id' => $branch->id, 'name' => 'Produksi']);

        $this->actingAs($admin)->get(route('employees.create'))
            ->assertOk()
            ->assertSee('Batasan data')
            ->assertSee($role->name);

        $this->actingAs($admin)->post('/karyawan', [
            'name' => 'Karyawan Terikat',
            'email' => 'scope@perusahaan.test',
            'branch_id' => $branch->id,
            'department_id' => $department->id,
            'status' => 'aktif',
            'basic_salary' => '1000000',
            'role_id' => $role->id,
            'scope_type' => 'branch',
            'scope_id' => $branch->id,
        ])->assertRedirect(route('employees.index'));

        $user = User::where('email', 'scope@perusahaan.test')->firstOrFail();

        $this->assertSame($role->id, $user->tenant_role_id);
        $this->assertSame('Supervisi', $user->role);
        $this->assertTrue($user->is_admin);
        $this->assertSame('branch', $user->scope_type);
        $this->assertSame($branch->id, $user->scope_id);

        $employee = $user->employee;
        $otherRole = TenantRole::create([
            'tenant_id' => $tenant->id,
            'name' => 'Admin HR',
            'permissions' => ['dashboard'],
            'is_admin' => true,
        ]);
        $otherDepartment = Department::create(['branch_id' => $branch->id, 'name' => 'Keuangan']);

        $this->actingAs($admin)->get(route('employees.edit', $employee))
            ->assertOk()
            ->assertSee('Batasan data');

        $this->actingAs($admin)->put(route('employees.update', $employee), [
            'name' => 'Karyawan Terikat',
            'email' => 'scope@perusahaan.test',
            'branch_id' => $branch->id,
            'department_id' => $otherDepartment->id,
            'status' => 'aktif',
            'basic_salary' => '1000000',
            'role_id' => $otherRole->id,
            'scope_type' => 'department',
            'scope_id' => $otherDepartment->id,
        ])->assertRedirect(route('employees.index'));

        $user->refresh();

        $this->assertSame($otherRole->id, $user->tenant_role_id);
        $this->assertSame('Admin HR', $user->role);
        $this->assertSame('department', $user->scope_type);
        $this->assertSame($otherDepartment->id, $user->scope_id);
    }
}
