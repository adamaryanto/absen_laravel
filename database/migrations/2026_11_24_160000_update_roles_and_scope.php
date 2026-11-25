<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('scope_type')->nullable()->default('all')->after('tenant_role_id');
            $table->unsignedBigInteger('scope_id')->nullable()->after('scope_type');
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->foreignId('supervisor_id')->nullable()->after('shift_id')->constrained('employees')->nullOnDelete();
        });

        $renames = [
            'Admin' => 'Super Admin',
            'Karyawan' => 'Staff',
            'HR' => 'Admin HR',
            'Manager' => 'Kepala Cabang',
        ];

        foreach (DB::table('tenants')->pluck('id') as $tenantId) {
            foreach ($renames as $old => $new) {
                $oldRole = DB::table('tenant_roles')->where('tenant_id', $tenantId)->where('name', $old)->first();
                $newRole = DB::table('tenant_roles')->where('tenant_id', $tenantId)->where('name', $new)->first();

                if ($oldRole && ! $newRole) {
                    DB::table('tenant_roles')->where('id', $oldRole->id)->update(['name' => $new]);
                    DB::table('users')->where('tenant_role_id', $oldRole->id)->update(['role' => $new]);
                } elseif ($oldRole && $newRole) {
                    DB::table('users')->where('tenant_role_id', $oldRole->id)->update([
                        'tenant_role_id' => $newRole->id,
                        'role' => $new,
                    ]);
                    $oldRole = null;
                    DB::table('tenant_roles')->where('name', $old)->where('tenant_id', $tenantId)->where('id', '!=', $newRole->id)->delete();
                }
            }

            foreach (config('permissions.defaults') as $name => $definition) {
                $role = DB::table('tenant_roles')->where('tenant_id', $tenantId)->where('name', $name)->first();

                if ($role) {
                    DB::table('tenant_roles')->where('id', $role->id)->update([
                        'permissions' => json_encode($definition['permissions']),
                        'is_admin' => $definition['is_admin'],
                    ]);
                } else {
                    DB::table('tenant_roles')->insert([
                        'tenant_id' => $tenantId,
                        'name' => $name,
                        'permissions' => json_encode($definition['permissions']),
                        'is_admin' => $definition['is_admin'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('supervisor_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['scope_type', 'scope_id']);
        });
    }
};
