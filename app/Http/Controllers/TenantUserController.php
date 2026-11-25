<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Tenant;
use App\Models\TenantRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class TenantUserController extends Controller
{
    public function index()
    {
        $users = User::where('tenant_id', Tenant::currentId())
            ->with('tenantRole')
            ->orderBy('name')
            ->paginate(20);

        $roles = $this->roles();

        return view('tenant-users.index', compact('users', 'roles'));
    }

    public function create()
    {
        return view('tenant-users.form', [
            'user' => new User,
            'roles' => $this->roles(),
            'permissions' => config('permissions.items'),
            'branches' => Branch::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
            'supervisors' => Employee::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['scope_type'] = $data['scope_type'] ?? 'all';
        $data['scope_id'] = $data['scope_type'] === 'all' ? null : ($data['scope_id'] ?? null);
        $role = $this->resolveRole($data);

        $password = $data['password'];
        unset($data['password']);

        User::create($data + [
            'tenant_id' => Tenant::currentId(),
            'tenant_role_id' => $role->id,
            'role' => $role->name,
            'is_admin' => $role->is_admin,
            'password' => Hash::make($password),
        ]);

        return redirect()->route('tenant-users.index')->with('success', 'Pengguna tenant ditambahkan.');
    }

    public function edit(User $user)
    {
        abort_unless($user->tenant_id === Tenant::currentId(), 403);

        return view('tenant-users.form', [
            'user' => $user,
            'roles' => $this->roles(),
            'permissions' => config('permissions.items'),
            'branches' => Branch::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
            'supervisors' => Employee::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        abort_unless($user->tenant_id === Tenant::currentId(), 403);

        $data = $this->validated($request, $user);
        $data['scope_type'] = $data['scope_type'] ?? 'all';
        $data['scope_id'] = $data['scope_type'] === 'all' ? null : ($data['scope_id'] ?? null);
        $role = $this->resolveRole($data);

        $password = $data['password'] ?? null;
        unset($data['password']);

        if ($user->id === Auth::id()) {
            $role = $this->ensureSelfAccess($role);
        }

        $data['tenant_role_id'] = $role->id;
        $data['role'] = $role->name;
        $data['is_admin'] = $role->is_admin;

        if ($password) {
            $data['password'] = Hash::make($password);
        }

        $user->update($data);

        return redirect()->route('tenant-users.index')->with('success', 'Pengguna tenant diperbarui.');
    }

    public function destroy(User $user)
    {
        abort_unless($user->tenant_id === Tenant::currentId(), 403);

        if ($user->id === Auth::id()) {
            return back()->withErrors(['user' => 'Akun sendiri tidak bisa dihapus.']);
        }

        $user->delete();

        return redirect()->route('tenant-users.index')->with('success', 'Pengguna tenant dihapus.');
    }

    private function roles()
    {
        return TenantRole::where('tenant_id', Tenant::currentId())->orderBy('name')->get();
    }

    private function resolveRole(array $data): TenantRole
    {
        if ($data['role_id'] === '__custom__') {
            return TenantRole::create([
                'tenant_id' => Tenant::currentId(),
                'name' => $data['role'],
                'permissions' => array_values($data['permissions'] ?? []),
                'is_admin' => (bool) ($data['is_admin'] ?? false),
            ]);
        }

        $role = TenantRole::where('tenant_id', Tenant::currentId())->findOrFail($data['role_id']);

        $role->update([
            'is_admin' => (bool) ($data['is_admin'] ?? false),
            'permissions' => array_values($data['permissions'] ?? []),
        ]);

        return $role;
    }

    private function ensureSelfAccess(TenantRole $role): TenantRole
    {
        if ($role->is_admin) {
            return $role;
        }

        $role->update(['is_admin' => true, 'permissions' => ['*']]);

        return $role->fresh();
    }

    protected function validated(Request $request, ?User $user = null): array
    {
        $emailRule = Rule::unique('users', 'email');
        $phoneRule = Rule::unique('users', 'phone');

        if ($user) {
            $emailRule->ignore($user->id);
            $phoneRule->ignore($user->id);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', $emailRule],
            'phone' => ['nullable', 'string', 'max:50', $phoneRule],
            'role_id' => ['required'],
            'role' => ['required', 'string', 'max:100'],
            'is_admin' => ['boolean'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(array_keys(config('permissions.items')))],
            'scope_type' => ['nullable', 'string', Rule::in(['all', 'branch', 'department', 'supervisor'])],
            'scope_id' => ['nullable', 'integer'],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ]);
    }
}
