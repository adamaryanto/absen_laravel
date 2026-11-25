<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Tenant;
use App\Models\TenantRole;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TenantIsolationTest extends FeatureTestCase
{
    private int $phoneCounter = 100;

    public function test_registration_creates_a_tenant_and_its_admin(): void
    {
        $response = $this->post('/daftar', [
            'name' => 'Admin A',
            'email' => 'admin-a@perusahaan.test',
            'phone' => '081200000001',
            'company' => 'Perusahaan A',
            'password' => 'kata-sandi-123',
            'password_confirmation' => 'kata-sandi-123',
        ]);

        $response->assertRedirect(route('tenant.dashboard', 'perusahaan-a'));
        $this->assertAuthenticated();
        $this->get(route('tenant.dashboard', 'perusahaan-a'))->assertSee('data-swal-success');
        $this->get(route('tenant.profile'))->assertOk()->assertSee('Perusahaan A');

        $tenant = Tenant::where('slug', 'perusahaan-a')->firstOrFail();
        $this->assertDatabaseHas('users', [
            'email' => 'admin-a@perusahaan.test',
            'tenant_id' => $tenant->id,
            'is_admin' => 1,
        ]);

        $this->post('/logout');

        $this->post('/daftar', [
            'name' => 'Admin B',
            'email' => 'admin-b@perusahaan.test',
            'phone' => '081200000001',
            'company' => 'Perusahaan B',
            'password' => 'kata-sandi-123',
            'password_confirmation' => 'kata-sandi-123',
        ])->assertSessionHasErrors('phone');
    }

    public function test_each_tenant_only_sees_its_own_data(): void
    {
        $this->registerTenant('Perusahaan Satu', 'satu@perusahaan.test');
        Branch::create(['name' => 'Cabang Satu']);

        $this->get('/cabang')->assertOk()->assertSee('Cabang Satu');

        $this->post('/logout');
        $this->registerTenant('Perusahaan Dua', 'dua@perusahaan.test');

        $this->get('/cabang')->assertOk()->assertDontSee('Cabang Satu');
        Branch::create(['name' => 'Cabang Dua']);
        $this->get('/cabang')->assertOk()->assertSee('Cabang Dua');

        $this->post('/logout');
        $this->post('/login', [
            'email' => 'satu@perusahaan.test',
            'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->get('/cabang')->assertOk()->assertSee('Cabang Satu')->assertDontSee('Cabang Dua');
    }

    public function test_platform_admin_can_switch_between_tenants(): void
    {
        $satu = Tenant::create(['name' => 'Perusahaan Satu', 'slug' => 'perusahaan-satu']);
        $dua = Tenant::create(['name' => 'Perusahaan Dua', 'slug' => 'perusahaan-dua']);

        Branch::create(['name' => 'Cabang Satu', 'tenant_id' => $satu->id]);
        Branch::create(['name' => 'Cabang Dua', 'tenant_id' => $dua->id]);

        $developer = User::create([
            'name' => 'Developer',
            'email' => 'developer@absenku.test',
            'password' => Hash::make('rahasia123'),
            'role' => 'Developer',
            'is_admin' => true,
            'is_platform_admin' => true,
        ]);

        $this->actingAs($developer)->get('/tenant')->assertOk()->assertSee('Perusahaan Satu');
        $this->post('/tenant/pindah', ['tenant_id' => $satu->id])->assertRedirect(route('tenant.manage', $satu->id));
        $this->get('/cabang')->assertOk()->assertSee('Cabang Satu')->assertDontSee('Cabang Dua');

        $this->post('/tenant/pindah', ['tenant_id' => $dua->id])->assertRedirect(route('tenant.manage', $dua->id));
        $this->get('/cabang')->assertOk()->assertSee('Cabang Dua')->assertDontSee('Cabang Satu');

        $this->actingAs($developer)->put('/tenant/'.$satu->id, [
            'name' => 'Nama Paksa',
            'phone' => '0210000000',
            'is_active' => 1,
        ])->assertRedirect(route('tenants.index'));

        $this->assertDatabaseHas('tenants', ['id' => $satu->id, 'name' => 'Perusahaan Satu']);
    }

    public function test_developer_sees_placeholder_when_no_active_tenant(): void
    {
        $developer = User::create([
            'name' => 'Developer',
            'email' => 'developer-kosong@absenku.test',
            'password' => Hash::make('rahasia123'),
            'role' => 'Developer',
            'is_admin' => true,
            'is_platform_admin' => true,
        ]);

        $this->actingAs($developer)->get('/dashboard')
            ->assertOk()
            ->assertSee('Tidak Ada Perusahaan Yang Aktif');
    }

    public function test_role_permissions_can_be_customized_and_enforced(): void
    {
        $this->registerTenant('Perusahaan Peran', 'peran@perusahaan.test');

        $tenant = Tenant::where('slug', 'perusahaan-peran')->firstOrFail();
        $admin = User::where('email', 'peran@perusahaan.test')->firstOrFail();
        $role = TenantRole::where('tenant_id', $tenant->id)->where('name', 'Admin HR')->firstOrFail();

        $this->actingAs($admin)->post('/pengguna', [
            'name' => 'HR Satu',
            'email' => 'hr-satu@perusahaan.test',
            'phone' => '081200000009',
            'role_id' => $role->id,
            'role' => 'Admin HR',
            'is_admin' => 1,
            'permissions' => ['dashboard', 'leaves'],
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('tenant-users.index'));

        $hr = User::where('email', 'hr-satu@perusahaan.test')->firstOrFail();

        $this->actingAs($hr)->get('/dashboard')->assertOk();
        $this->get('/karyawan')->assertForbidden();

        $this->actingAs($admin)->put('/pengguna/'.$hr->id, [
            'name' => 'HR Satu',
            'email' => 'hr-satu@perusahaan.test',
            'phone' => '081200000009',
            'role_id' => $role->id,
            'role' => 'Admin HR',
            'is_admin' => 1,
            'permissions' => ['dashboard', 'employees.view'],
        ])->assertRedirect(route('tenant-users.index'));

        $hr->refresh();
        $hr->unsetRelation('tenantRole');

        $this->actingAs($hr)->get('/karyawan')->assertOk();
    }

    public function test_finance_can_upload_payroll_but_cannot_edit_employees(): void
    {
        $this->registerTenant('Perusahaan Keuangan', 'keuangan@perusahaan.test');

        $tenant = Tenant::where('slug', 'perusahaan-keuangan')->firstOrFail();
        $admin = User::where('email', 'keuangan@perusahaan.test')->firstOrFail();

        foreach (['Admin Finance' => 'finance@perusahaan.test', 'Admin HR' => 'hr@perusahaan.test'] as $roleName => $email) {
            $role = TenantRole::where('tenant_id', $tenant->id)->where('name', $roleName)->firstOrFail();

            $this->actingAs($admin)->post('/pengguna', [
                'name' => $roleName,
                'email' => $email,
                'phone' => '0813'.str_pad((string) $this->phoneCounter++, 8, '0', STR_PAD_LEFT),
                'role_id' => $role->id,
                'role' => $roleName,
                'is_admin' => 1,
                'permissions' => config('permissions.defaults.'.$roleName.'.permissions'),
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])->assertRedirect(route('tenant-users.index'));
        }

        $finance = User::where('email', 'finance@perusahaan.test')->firstOrFail();
        $hr = User::where('email', 'hr@perusahaan.test')->firstOrFail();

        $this->actingAs($finance)->get('/karyawan')->assertOk();
        $this->get('/karyawan/create')->assertForbidden();
        $this->post('/payroll/hitung', ['period' => now()->format('Y-m')])->assertStatus(302);

        $this->actingAs($hr)->get('/karyawan/create')->assertOk();
        $this->post('/payroll/hitung', ['period' => now()->format('Y-m')])->assertForbidden();
    }

    protected function registerTenant(string $company, string $email): void
    {
        $this->post('/daftar', [
            'name' => 'Admin',
            'email' => $email,
            'phone' => '0812'.str_pad((string) $this->phoneCounter++, 8, '0', STR_PAD_LEFT),
            'company' => $company,
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('tenant.dashboard', Str::slug($company)));
    }
}
