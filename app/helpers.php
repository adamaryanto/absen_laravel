<?php

use App\Models\SiteSetting;
use Illuminate\Support\Str;

if (! function_exists('landing')) {
    function landing(string $key, ?string $default = null): ?string
    {
        $stored = SiteSetting::get($key);
        if ($stored !== null) {
            return $stored;
        }

        foreach (config('landing.groups', []) as $group) {
            if (isset($group['fields'][$key])) {
                return (string) ($group['fields'][$key]['default'] ?? $default ?? '');
            }
        }

        $palette = config('landing.palette', []);
        if (isset($palette[$key])) {
            return (string) ($palette[$key]['default'] ?? $default ?? '');
        }

        return $default;
    }
}

if (! function_exists('landing_lines')) {
    function landing_lines(?string $text): array
    {
        if (! $text) {
            return [];
        }

        return collect(preg_split('/\r\n|\r|\n/', $text))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }
}

if (! function_exists('landing_on')) {
    function landing_on(string $key, bool $default = true): bool
    {
        $value = landing($key);

        if ($value === null || $value === '') {
            return $default;
        }

        return $value !== '0';
    }
}

if (! function_exists('landing_url')) {
    function landing_url(string $key): string
    {
        $value = trim((string) landing($key));

        return $value !== '' ? $value : route('register');
    }
}

if (! function_exists('landing_media')) {
    function landing_media(?string $path): ?string
    {
        if (! $path) {
            return asset('images/brand-mark.png');
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return asset(ltrim($path, '/'));
    }
}
