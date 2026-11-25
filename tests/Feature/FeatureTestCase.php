<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

abstract class FeatureTestCase extends TestCase
{
    use RefreshDatabase;

    protected function makeBranch(array $overrides = []): Branch
    {
        return Branch::create(array_merge([
            'name' => 'Kantor Pusat',
            'address' => 'Jl. Contoh No. 1',
            'latitude' => -6.2088,
            'longitude' => 106.8456,
            'geofence_radius_m' => 200,
        ], $overrides));
    }

    protected function makeShift(array $overrides = []): Shift
    {
        return Shift::create(array_merge([
            'name' => 'Pagi',
            'start_time' => '08:00:00',
            'break_start' => '12:00:00',
            'break_end' => '13:00:00',
            'end_time' => '17:00:00',
            'is_night' => false,
            'grace_late_minutes' => 10,
        ], $overrides));
    }

    protected function makeEmployee(array $overrides = []): Employee
    {
        $branch = $overrides['branch'] ?? $this->makeBranch();
        $shift = $overrides['shift'] ?? $this->makeShift();
        $department = Department::create(['name' => 'Produksi', 'branch_id' => $branch->id]);
        $user = User::create([
            'name' => $overrides['name'] ?? 'Budi Santoso',
            'email' => $overrides['email'] ?? 'budi@contoh.id',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
        ]);

        return Employee::create([
            'user_id' => $user->id,
            'branch_id' => $branch->id,
            'department_id' => $department->id,
            'shift_id' => $shift->id,
            'employee_no' => $overrides['employee_no'] ?? 'EMP-001',
            'name' => $overrides['name'] ?? 'Budi Santoso',
            'email' => $overrides['email'] ?? 'budi@contoh.id',
            'position' => 'Operator',
            'status' => 'aktif',
            'basic_salary' => $overrides['basic_salary'] ?? 5200000,
            'allowance_transport' => 300000,
            'allowance_meal' => 250000,
            'annual_leave_balance' => 12,
        ]);
    }

    protected function makeAdmin(): User
    {
        return User::create([
            'name' => 'Admin HR Demo',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin_hr',
        ]);
    }
}
