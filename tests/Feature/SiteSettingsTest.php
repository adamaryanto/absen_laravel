<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\TenantRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_platform_admin_can_edit_landing_content(): void
    {
        $developer = User::create([
            'name' => 'Developer',
            'email' => 'developer-situs@absenku.test',
            'password' => Hash::make('rahasia123'),
            'role' => 'Developer',
            'is_admin' => true,
            'is_platform_admin' => true,
        ]);

        $this->actingAs($developer)->get(route('site.settings'))->assertOk();

        $this->actingAs($developer)->put(route('site.settings.update'), [
            'settings' => ['hero_title' => 'Judul landing baru'],
        ])->assertRedirect();

        $this->assertSame('Judul landing baru', landing('hero_title'));
        $this->get('/')->assertSee('Judul landing baru');
    }

    public function test_platform_admin_can_upload_brand_mark(): void
    {
        $developer = User::create([
            'name' => 'Developer',
            'email' => 'developer-gambar@absenku.test',
            'password' => Hash::make('rahasia123'),
            'role' => 'Developer',
            'is_admin' => true,
            'is_platform_admin' => true,
        ]);

        $this->actingAs($developer)->put(route('site.settings.update'), [
            'settings' => ['hero_title' => 'Judul'],
            'brand_mark' => UploadedFile::fake()->image('mark.png', 64, 64),
        ])->assertRedirect();

        $path = landing('brand_mark_path');
        $this->assertStringStartsWith('uploads/site/', (string) $path);
        $this->assertFileExists(public_path($path));
        unlink(public_path($path));
    }

    public function test_tenant_admin_cannot_open_site_settings(): void
    {
        $tenant = Tenant::create(['name' => 'Perusahaan Uji', 'slug' => 'perusahaan-uji']);
        $role = TenantRole::create([
            'tenant_id' => $tenant->id,
            'name' => 'Super Admin',
            'permissions' => ['*'],
            'is_admin' => true,
        ]);

        $admin = User::create([
            'tenant_id' => $tenant->id,
            'tenant_role_id' => $role->id,
            'name' => 'Admin Tenant',
            'email' => 'admin-tenant-situs@absenku.test',
            'password' => Hash::make('rahasia123'),
            'role' => 'Super Admin',
            'is_admin' => true,
        ]);

        $this->actingAs($admin)->get(route('site.settings'))->assertForbidden();
    }
}
