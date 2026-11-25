<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'tenant_id',
        'name',
        'email',
        'phone',
        'device_id',
        'password',
        'role',
        'tenant_role_id',
        'scope_type',
        'scope_id',
        'is_admin',
        'is_platform_admin',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function tenantRole(): BelongsTo
    {
        return $this->belongsTo(TenantRole::class, 'tenant_role_id');
    }

    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class);
    }

    public function applyDataScope($query)
    {
        if (! $this->scope_id) {
            return $query;
        }

        return match ($this->scope_type) {
            'branch' => $query->where('branch_id', $this->scope_id),
            'department' => $query->where('department_id', $this->scope_id),
            'supervisor' => $query->where('supervisor_id', $this->scope_id),
            default => $query,
        };
    }

    public function applyAttendanceScope($query)
    {
        if (! $this->scope_id) {
            return $query;
        }

        return $query->whereHas('employee', function ($employeeQuery) {
            match ($this->scope_type) {
                'branch' => $employeeQuery->where('branch_id', $this->scope_id),
                'department' => $employeeQuery->where('department_id', $this->scope_id),
                'supervisor' => $employeeQuery->where('supervisor_id', $this->scope_id),
                default => null,
            };
        });
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->isPlatformAdmin()) {
            return true;
        }

        $permissions = $this->tenantRole?->permissions;

        if ($permissions === null) {
            return $this->tenant_id === null || $this->isAdmin();
        }

        return in_array('*', $permissions, true) || in_array($permission, $permissions, true);
    }

    public function isAdmin(): bool
    {
        return $this->is_admin
            || $this->is_platform_admin
            || in_array($this->role, ['admin_hr', 'owner'], true);
    }

    public function isPlatformAdmin(): bool
    {
        return (bool) $this->is_platform_admin;
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_platform_admin' => 'boolean',
        ];
    }
}
