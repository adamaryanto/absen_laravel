<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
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
            'positions' => Position::orderBy('level')->orderBy('name')->get(),
            'roles' => $this->assignableRoles(),
            'scopeTypes' => $this->scopeTypes(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $chosenPassword = $data['password'] ?? null;
        unset($data['password']);

        $roleId = $data['role_id'] ?? null;
        $scopeType = $data['scope_type'] ?? 'all';
        $scopeId = $data['scope_id'] ?? null;
        unset($data['role_id'], $data['scope_type'], $data['scope_id']);

        [$scopeType, $scopeId] = $this->resolveScope($scopeType, $scopeId);

        $user = null;
        $initialPassword = $chosenPassword ?: Str::password(12);
        $existingUser = ! empty($data['email']) ? User::where('email', $data['email'])->first() : null;

        if ($existingUser) {
            abort_unless(! $existingUser->employee, 422, 'Akun ini sudah terhubung ke data karyawan lain.');
            $user = $existingUser;
        } elseif (! empty($data['email'])) {
            $user = $this->createUser($data, $roleId, $scopeType, $scopeId, $initialPassword);
        }
        $data['user_id'] = $user?->id;
        $data['employee_no'] = ($data['employee_no'] ?? null) ?: 'EMP-'.str_pad((string) (Employee::max('id') + 1), 3, '0', STR_PAD_LEFT);
        Employee::create($data);

        if ($existingUser) {
            $message = 'Karyawan ditambahkan. Akun yang sudah ada dihubungkan tanpa mengubah perannya.';
        } elseif (! $user) {
            $message = 'Karyawan ditambahkan.';
        } elseif ($chosenPassword) {
            $message = 'Karyawan ditambahkan. Akun login siap dipakai dengan kata sandi yang Anda tentukan.';
        } else {
            $message = 'Karyawan ditambahkan. Kata sandi awal akun login: '.$initialPassword.'. Simpan sekarang karena tidak ditampilkan lagi.';
        }

        return redirect()->route('employees.index')->with('success', $message);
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
            'positions' => Position::orderBy('level')->orderBy('name')->get(),
            'roles' => $this->assignableRoles(),
            'scopeTypes' => $this->scopeTypes(),
        ]);
    }

    public function update(Request $request, Employee $employee)
    {
        $this->ensureInScope($employee);

        $data = $this->validated($request, $employee);
        $password = $data['password'] ?? null;
        unset($data['password']);

        $hasRole = array_key_exists('role_id', $data) && $data['role_id'] !== null;
        $roleId = $data['role_id'] ?? null;
        $hasScope = array_key_exists('scope_type', $data) && $data['scope_type'] !== null;
        $scopeType = $data['scope_type'] ?? null;
        $scopeId = $data['scope_id'] ?? null;
        unset($data['role_id'], $data['scope_type'], $data['scope_id']);

        if ($hasScope) {
            [$scopeType, $scopeId] = $this->resolveScope($scopeType, $scopeId);
        }

        $employee->update($data);

        if (! $employee->user && ! empty($data['email'])) {
            $this->createUser($data, $roleId, $scopeType ?: 'all', $scopeId, $password ?: Str::password(12));
        } elseif ($employee->user) {
            $sync = ['name' => $data['name'], 'phone' => $data['phone'] ?? null];
            if (! empty($data['email'])) {
                $sync['email'] = $data['email'];
            }
            if ($password) {
                $sync['password'] = Hash::make($password);
            }
            if ($hasRole) {
                $role = $this->resolveRole($roleId);
                $sync['tenant_role_id'] = $role?->id;
                $sync['role'] = $role?->name ?? 'Staff';
                $sync['is_admin'] = $role?->is_admin ?? false;
            }
            if ($hasScope) {
                $sync['scope_type'] = $scopeType;
                $sync['scope_id'] = $scopeId;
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

    private function assignableRoles()
    {
        $roles = TenantRole::where('tenant_id', Tenant::currentId())->orderBy('name')->get();

        if (Auth::user()->hasPermission('tenant_users')) {
            return $roles;
        }

        return $roles->where('is_admin', false)->values();
    }

    private function scopeTypes(): array
    {
        return [
            'all' => 'Semua data',
            'branch' => 'Cabang tertentu',
            'department' => 'Bagian tertentu',
            'supervisor' => 'Bawahan atasan tertentu',
        ];
    }

    private function resolveRole(?int $roleId): ?TenantRole
    {
        if ($roleId) {
            return $this->assignableRoles()->first(fn (TenantRole $role) => $role->id === $roleId);
        }

        return TenantRole::where('tenant_id', Tenant::currentId())->where('name', 'Staff')->first();
    }

    private function resolveScope(?string $scopeType, ?int $scopeId): array
    {
        if ($scopeType === null || $scopeType === 'all') {
            return ['all', null];
        }

        $exists = match ($scopeType) {
            'branch' => Branch::whereKey($scopeId)->exists(),
            'department' => Department::whereKey($scopeId)->exists(),
            'supervisor' => Employee::whereKey($scopeId)->exists(),
        };
        abort_unless($exists, 422, 'Batasan data yang dipilih tidak ditemukan.');

        return [$scopeType, $scopeId];
    }

    private function createUser(array $data, ?int $roleId, string $scopeType, ?int $scopeId, ?string $password): User
    {
        $role = $this->resolveRole($roleId);

        return User::create([
            'tenant_id' => Tenant::currentId(),
            'tenant_role_id' => $role?->id,
            'role' => $role?->name ?? 'Staff',
            'is_admin' => $role?->is_admin ?? false,
            'scope_type' => $scopeType,
            'scope_id' => $scopeId,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($password ?: Str::password(12)),
        ]);
    }

    protected function validated(Request $request, ?Employee $employee = null): array
    {
        $emailRule = Rule::unique('users', 'email');
        $phoneRule = Rule::unique('users', 'phone');
        if ($employee?->user_id) {
            $emailRule->ignore($employee->user_id);
            $phoneRule->ignore($employee->user_id);
        }

        $existingUser = ! $employee && $request->filled('email')
            ? User::where('email', $request->input('email'))->first()
            : null;

        if ($existingUser) {
            $emailRule->ignore($existingUser->id);
            $phoneRule->ignore($existingUser->id);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'employee_no' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255', $emailRule],
            'phone' => ['nullable', 'string', 'max:50', $phoneRule],
            'position' => ['nullable', 'string', 'max:255'],
            'position_id' => ['nullable', 'exists:positions,id'],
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
            'role_id' => ['nullable', Rule::in($this->assignableRoles()->pluck('id')->all())],
            'scope_type' => ['nullable', Rule::in(array_keys($this->scopeTypes()))],
            'scope_id' => ['nullable', 'integer', 'required_if:scope_type,branch,department,supervisor'],
        ]);

        foreach (['basic_salary', 'allowance_transport', 'allowance_meal', 'annual_leave_balance'] as $numberField) {
            $data[$numberField] = (int) ($data[$numberField] ?? 0);
        }

        if ($data['annual_leave_balance'] === 0) {
            $data['annual_leave_balance'] = 12;
        }

        foreach (['employee_no', 'email', 'phone', 'position', 'position_id', 'shift_id', 'supervisor_id', 'join_date', 'pin'] as $nullableField) {
            if (($data[$nullableField] ?? null) === '') {
                $data[$nullableField] = null;
            }
        }

        return $data;
    }
}
