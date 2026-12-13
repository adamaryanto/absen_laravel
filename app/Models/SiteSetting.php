<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function get(string $key): ?string
    {
        $values = Cache::rememberForever('absenku.site_settings', function () {
            try {
                return static::query()->pluck('value', 'key')->all();
            } catch (\Throwable $error) {
                return [];
            }
        });

        return array_key_exists($key, $values) ? $values[$key] : null;
    }

    public static function setMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Cache::forget('absenku.site_settings');
    }
}
