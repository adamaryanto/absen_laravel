<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $added = [
        'reimbursement',
        'reimbursement_approve',
        'activity_reports',
        'kpi_sales',
        'positions',
        'device_security',
    ];

    public function up(): void
    {
        foreach (DB::table('tenant_roles')->get() as $role) {
            $defaults = config('permissions.defaults.'.$role->name.'.permissions', []);
            $current = json_decode($role->permissions ?? '[]', true) ?: [];

            if (in_array('*', $current, true)) {
                continue;
            }

            $grant = array_values(array_intersect($this->added, $defaults));

            DB::table('tenant_roles')->where('id', $role->id)->update([
                'permissions' => json_encode(array_values(array_unique(array_merge($current, $grant)))),
            ]);
        }
    }

    public function down(): void
    {
        foreach (DB::table('tenant_roles')->get() as $role) {
            $current = json_decode($role->permissions ?? '[]', true) ?: [];

            DB::table('tenant_roles')->where('id', $role->id)->update([
                'permissions' => json_encode(array_values(array_diff($current, $this->added))),
            ]);
        }
    }
};
