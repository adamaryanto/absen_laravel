<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\TenantRole;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TenantRoleTest extends FeatureTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Tenant::set(null);
    }

    public function test_admin_can_create_edit_and_delete_role(): void
    {
        $tenant = Tenant::create(['name' => 'PT Peran', 'slug' => 'pt-peran', 'phone' => '0210000001']);
        $admin = $this->makeAdmin();
        $admin->update(['tenant_id' => $tenant->id]);
        Tenant::set($tenant->id);

        $this->actingAs($admin)->post(route('tenant-roles.store'), [
            'name' => 'Admin Operasional',
            'is_admin' => 1,
            'permissions' => ['dashboard', 'employees.view'],
        ])->assertRedirect(route('tenant-roles.index'));

        $role = TenantRole::where('name', 'Admin Operasional')->firstOrFail();
        $this->assertTrue($role->is_admin);
        $this->assertSame(['dashboard', 'employees.view'], $role->permissions);

        $this->actingAs($admin)->put(route('tenant-roles.update', $role), [
            'name' => 'Admin Ops',
            'permissions' => ['dashboard'],
        ])->assertRedirect(route('tenant-roles.index'));

        $role->refresh();
        $this->assertSame('Admin Ops', $role->name);
        $this->assertFalse($role->is_admin);
        $this->assertSame(['dashboard'], $role->permissions);

        $this->actingAs($admin)->delete(route('tenant-roles.destroy', $role))
            ->assertRedirect(route('tenant-roles.index'));
        $this->assertDatabaseMissing('tenant_roles', ['id' => $role->id]);
    }

    public function test_role_used_by_user_cannot_be_deleted(): void
    {
        $tenant = Tenant::create(['name' => 'PT Terpakai', 'slug' => 'pt-terpakai', 'phone' => '0210000002']);
        $admin = $this->makeAdmin();
        $admin->update(['tenant_id' => $tenant->id]);
        Tenant::set($tenant->id);

        $role = TenantRole::create([
            'tenant_id' => $tenant->id,
            'name' => 'Admin HR',
            'permissions' => ['dashboard'],
            'is_admin' => true,
        ]);

        User::create([
            'tenant_id' => $tenant->id,
            'tenant_role_id' => $role->id,
            'role' => $role->name,
            'is_admin' => true,
            'name' => 'Pemakai Peran',
            'email' => 'pemakai@perusahaan.test',
            'password' => Hash::make('password'),
        ]);

        $this->actingAs($admin)->delete(route('tenant-roles.destroy', $role))->assertStatus(422);
        $this->assertDatabaseHas('tenant_roles', ['id' => $role->id]);
    }

    public function test_user_without_permission_cannot_open_role_page(): void
    {
        $tenant = Tenant::create(['name' => 'PT Terbatas', 'slug' => 'pt-terbatas', 'phone' => '0210000003']);

        $role = TenantRole::create([
            'tenant_id' => $tenant->id,
            'name' => 'Admin Finance',
            'permissions' => ['dashboard', 'employees.view'],
            'is_admin' => true,
        ]);

        $user = User::create([
            'tenant_id' => $tenant->id,
            'tenant_role_id' => $role->id,
            'role' => $role->name,
            'is_admin' => true,
            'name' => 'Admin Terbatas',
            'email' => 'terbatas@perusahaan.test',
            'password' => Hash::make('password'),
        ]);

        $this->actingAs($user)->get(route('tenant-roles.index'))->assertForbidden();
    }
}
