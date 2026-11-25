<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenant_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('permissions')->nullable();
            $table->boolean('is_admin')->default(false);
            $table->timestamps();

            $table->unique(['tenant_id', 'name']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('tenant_role_id')->nullable()->after('role')->constrained('tenant_roles')->nullOnDelete();
        });

        $defaults = config('permissions.defaults');

        foreach (DB::table('tenants')->pluck('id') as $tenantId) {
            $ids = [];

            foreach ($defaults as $name => $definition) {
                $ids[$name] = DB::table('tenant_roles')->insertGetId([
                    'tenant_id' => $tenantId,
                    'name' => $name,
                    'permissions' => json_encode($definition['permissions']),
                    'is_admin' => $definition['is_admin'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            foreach (DB::table('users')->where('tenant_id', $tenantId)->get() as $user) {
                $name = match ($user->role) {
                    'admin_hr' => 'Admin',
                    'owner' => 'Owner',
                    default => array_key_exists($user->role, $defaults) ? $user->role : 'Karyawan',
                };

                DB::table('users')->where('id', $user->id)->update([
                    'tenant_role_id' => $ids[$name],
                    'is_admin' => $defaults[$name]['is_admin'],
                    'role' => $name,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('tenant_role_id');
        });

        Schema::dropIfExists('tenant_roles');
    }
};
