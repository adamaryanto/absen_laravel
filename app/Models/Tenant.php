<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    protected $fillable = ['name', 'slug', 'phone', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    private static ?int $activeId = null;

    public static function current(): ?self
    {
        $id = static::currentId();

        return $id ? static::find($id) : null;
    }

    public static function currentId(): ?int
    {
        return static::$activeId;
    }

    public static function set(?int $id): void
    {
        static::$activeId = $id;

        try {
            if (app()->bound('session')) {
                session(['tenant_id' => $id]);
            }
        } catch (\Throwable $error) {
            // Session is not available in console contexts.
        }
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
}
