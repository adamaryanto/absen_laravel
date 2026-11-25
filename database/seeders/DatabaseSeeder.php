<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@absenku.id'],
            [
                'name' => 'Developer Absenku',
                'password' => Hash::make('Admin#2026'),
                'role' => 'Developer',
                'is_admin' => true,
                'is_platform_admin' => true,
                'tenant_id' => null,
            ],
        );
    }
}
