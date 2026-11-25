<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TenantRole extends Model
{
    use BelongsToTenant;

    protected $fillable = ['tenant_id', 'name', 'permissions', 'is_admin'];

    protected $casts = [
        'permissions' => 'array',
        'is_admin' => 'boolean',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'tenant_role_id');
    }
}
