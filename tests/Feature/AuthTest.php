<?php

namespace Tests\Feature;

class AuthTest extends FeatureTestCase
{
    public function test_admin_can_log_in_and_open_dashboard(): void
    {
        $admin = $this->makeAdmin();
        $this->makeEmployee();

        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($admin);

        $this->get('/dashboard')->assertOk()->assertSee('Belum absen masuk');
    }

    public function test_login_with_wrong_password_fails(): void
    {
        $this->makeAdmin();

        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'salah',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_karyawan_cannot_open_admin_employee_list(): void
    {
        $employee = $this->makeEmployee();

        $this->actingAs($employee->user)->get('/karyawan')->assertForbidden();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }
}
