<?php

namespace App\Support;

use App\Models\TenantRole;

class RoleSeeder
{
    public static function forTenant(int $tenantId): array
    {
        $roles = [];

        foreach (config('permissions.defaults') as $name => $definition) {
            $roles[$name] = TenantRole::firstOrCreate(
                ['tenant_id' => $tenantId, 'name' => $name],
                [
                    'permissions' => $definition['permissions'],
                    'is_admin' => $definition['is_admin'],
                ],
            );
        }

        return $roles;
    }
}
