<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\TenantRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TenantRoleController extends Controller
{
    public function index()
    {
        $roles = TenantRole::withCount('users')->orderBy('name')->get();

        return view('tenant-roles.index', ['roles' => $roles]);
    }

    public function create()
    {
        return view('tenant-roles.form', [
            'item' => new TenantRole,
            'permissions' => config('permissions.items'),
        ]);
    }

    public function store(Request $request)
    {
        TenantRole::create($this->validated($request));

        return redirect()->route('tenant-roles.index')->with('success', 'Peran ditambahkan.');
    }

    public function edit(TenantRole $role)
    {
        return view('tenant-roles.form', [
            'item' => $role,
            'permissions' => config('permissions.items'),
        ]);
    }

    public function update(Request $request, TenantRole $role)
    {
        $role->update($this->validated($request, $role));

        return redirect()->route('tenant-roles.index')->with('success', 'Peran diperbarui.');
    }

    public function destroy(TenantRole $role)
    {
        $users = User::where('tenant_role_id', $role->id)->count();
        abort_if($users > 0, 422, 'Peran masih dipakai '.$users.' akun. Pindahkan akun tersebut ke peran lain sebelum menghapus.');

        $role->delete();

        return redirect()->route('tenant-roles.index')->with('success', 'Peran dihapus.');
    }

    private function validated(Request $request, ?TenantRole $role = null): array
    {
        $nameRule = Rule::unique('tenant_roles', 'name')->where('tenant_id', Tenant::currentId());
        if ($role) {
            $nameRule->ignore($role->id);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', $nameRule],
            'is_admin' => ['boolean'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(array_keys(config('permissions.items')))],
        ]);

        return [
            'name' => $data['name'],
            'is_admin' => $request->boolean('is_admin'),
            'permissions' => array_values($data['permissions'] ?? []),
        ];
    }
}
