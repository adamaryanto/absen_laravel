<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_root_renders_company_profile(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Absen dari HP.')
            ->assertSee('Absensi, SDM, dan payroll dalam satu workspace.');
    }
}
