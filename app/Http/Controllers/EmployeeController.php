<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\Tenant;
use App\Models\TenantRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with(['branch', 'department', 'shift']);
        Auth::user()->applyDataScope($query);

        $employees = $query
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")->orWhere('employee_no', 'like', "%{$s}%"))
            ->when($request->department_id, fn ($q, $d) => $q->where('department_id', $d))
            ->when($request->branch_id, fn ($q, $b) => $q->where('branch_id', $b))
            ->orderBy('name')->paginate(15)->withQueryString();

        return view('employees.index', [
            'employees' => $employees,
            'departments' => Department::orderBy('name')->get(),
            'branches' => Branch::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('employees.form', [
            'employee' => new Employee,
            'branches' => Branch::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
            'shifts' => Shift::orderBy('name')->get(),
            'supervisors' => Employee::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $chosenPassword = $data['password'] ?? null;
        unset($data['password']);

        $user = null;
        $initialPassword = $chosenPassword ?: Str::password(12);
        if (! empty($data['email'])) {
            $employeeRole = TenantRole::where('tenant_id', Tenant::currentId())
                ->where('name', 'Staff')
                ->first();

            $user = User::create([
                'tenant_id' => Tenant::currentId(),
                'tenant_role_id' => $employeeRole?->id,
                'role' => 'Staff',
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make($initialPassword),
                'is_admin' => false,
            ]);
        }
        $data['user_id'] = $user?->id;
        $data['employee_no'] = ($data['employee_no'] ?? null) ?: 'EMP-'.str_pad((string) (Employee::max('id') + 1), 3, '0', STR_PAD_LEFT);
        Employee::create($data);

        return redirect()->route('employees.index')->with('success', empty($data['email'])
            ? 'Karyawan ditambahkan.'
            : ($chosenPassword
                ? 'Karyawan ditambahkan. Akun login siap dipakai dengan kata sandi yang Anda tentukan.'
                : 'Karyawan ditambahkan. Kata sandi awal akun login: '.$initialPassword.'. Simpan sekarang karena tidak ditampilkan lagi.'));
    }

    public function show(Employee $employee)
    {
        $this->ensureInScope($employee);

        $employee->load(['branch', 'department', 'shift', 'attendances' => fn ($q) => $q->latest('date')->take(10)]);
        $payrolls = $employee->payrolls()->latest('period')->take(6)->get();

        return view('employees.show', compact('employee', 'payrolls'));
    }

    public function edit(Employee $employee)
    {
        $this->ensureInScope($employee);

        return view('employees.form', [
            'employee' => $employee,
            'branches' => Branch::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
            'shifts' => Shift::orderBy('name')->get(),
            'supervisors' => Employee::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Employee $employee)
    {
        $this->ensureInScope($employee);

        $data = $this->validated($request, $employee);
        $password = $data['password'] ?? null;
        unset($data['password']);

        $employee->update($data);

        if ($employee->user) {
            $sync = ['name' => $data['name'], 'phone' => $data['phone'] ?? null];
            if (! empty($data['email'])) {
                $sync['email'] = $data['email'];
            }
            if ($password) {
                $sync['password'] = Hash::make($password);
            }
            $employee->user->update($sync);
        }

        return redirect()->route('employees.index')->with('success', $password
            ? 'Data karyawan dan kata sandi login diperbarui.'
            : 'Data karyawan diperbarui.');
    }

    public function destroy(Employee $employee)
    {
        $this->ensureInScope($employee);

        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Karyawan dihapus. Riwayat absensi dan gaji yang sudah ada tetap tersimpan di laporan.');
    }

    private function ensureInScope(Employee $employee): void
    {
        $query = Auth::user()->applyDataScope(Employee::whereKey($employee->id));
        abort_unless($query->exists(), 403, 'Karyawan ini di luar batasan akses Anda.');
    }

    protected function validated(Request $request, ?Employee $employee = null): array
    {
        $emailRule = Rule::unique('users', 'email');
        $phoneRule = Rule::unique('users', 'phone');
        if ($employee?->user_id) {
            $emailRule->ignore($employee->user_id);
            $phoneRule->ignore($employee->user_id);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'employee_no' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255', $emailRule],
            'phone' => ['nullable', 'string', 'max:50', $phoneRule],
            'position' => ['nullable', 'string', 'max:255'],
            'branch_id' => ['required', 'exists:branches,id'],
            'department_id' => ['required', 'exists:departments,id'],
            'shift_id' => ['nullable', 'exists:shifts,id'],
            'supervisor_id' => ['nullable', 'exists:employees,id'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'join_date' => ['nullable', 'date'],
            'basic_salary' => ['required', 'integer', 'min:0'],
            'allowance_transport' => ['nullable', 'integer', 'min:0'],
            'allowance_meal' => ['nullable', 'integer', 'min:0'],
            'annual_leave_balance' => ['nullable', 'integer', 'min:0'],
            'pin' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        foreach (['basic_salary', 'allowance_transport', 'allowance_meal', 'annual_leave_balance'] as $numberField) {
            $data[$numberField] = (int) ($data[$numberField] ?? 0);
        }

        if ($data['annual_leave_balance'] === 0) {
            $data['annual_leave_balance'] = 12;
        }

        foreach (['employee_no', 'email', 'phone', 'position', 'shift_id', 'supervisor_id', 'join_date', 'pin'] as $nullableField) {
            if (($data[$nullableField] ?? null) === '') {
                $data[$nullableField] = null;
            }
        }

        return $data;
    }
}
