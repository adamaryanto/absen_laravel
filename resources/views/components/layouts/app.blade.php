@php
    $user = auth()->user();
    $roleLabel = match ($user?->role) {
        'admin_hr' => 'Admin HR',
        'owner' => 'Owner',
        'karyawan' => 'Karyawan',
        default => $user?->role ? ucfirst($user->role) : 'Karyawan',
    };
    $initials = collect(explode(' ', trim($user?->name ?? 'Pengguna')))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'A';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Dashboard' }} - Absenku</title>
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('absenku-theme');
                var dark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (dark) document.documentElement.classList.add('dark');
            } catch (error) {}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
<a href="#main-content" class="skip-link">Lewati ke konten</a>

<aside id="app-sidebar" class="sidebar" aria-label="Navigasi utama">
    <div class="sidebar-brand">
        <span class="brand-mark" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="8.2"/>
                <path d="m8.4 12.1 2.4 2.4 4.8-5.2"/>
            </svg>
        </span>
        <div>
            <p class="brand-name">Absenku</p>
            <p class="brand-sub">HR dan kehadiran</p>
        </div>
        <button type="button" data-sidebar-close class="btn btn-ghost btn-icon ml-auto lg:hidden" aria-label="Tutup menu" style="color: var(--sidebar-text);">
            <x-icon name="x" :size="18" />
        </button>
    </div>

    @if ($user?->isPlatformAdmin())
        @php
            $activeTenant = \App\Models\Tenant::current();
        @endphp
        <form method="POST" action="{{ route('tenant.switch') }}" class="px-4 pt-3">
            @csrf
            <label class="nav-section-label" for="tenant-switch" style="margin-inline: 0;">Perusahaan aktif</label>
            @php
                $activeTenants = \App\Models\Tenant::where('is_active', true)->orderBy('name')->get();
            @endphp
            <select id="tenant-switch" name="tenant_id" class="select text-[13px]" onchange="this.form.submit()" style="min-height: 38px; background: rgba(255,255,255,0.08); color: var(--sidebar-text); border-color: rgba(255,255,255,0.16);">
                <option value="" disabled @selected(! $activeTenant || ! $activeTenant->is_active)>Tidak Ada Perusahaan Yang Aktif</option>
                @foreach ($activeTenants as $tenant)
                    <option value="{{ $tenant->id }}" @selected($activeTenant?->id === $tenant->id)>{{ $tenant->name }}</option>
                @endforeach
            </select>
        </form>
    @endif

    <nav class="sidebar-nav" aria-label="Menu aplikasi">
        @foreach (config('navigation.groups') as $group)
            @php
                $items = collect($group['items'])->filter(function ($item) use ($user) {
                    if (! empty($item['platform_only']) && ! $user?->isPlatformAdmin()) {
                        return false;
                    }
                    if (! empty($item['permission']) && ! $user?->hasPermission($item['permission'])) {
                        return false;
                    }
                    if (! empty($item['roles'])) {
                        $exact = in_array($user?->role, $item['roles'], true);
                        $admin = $user?->isAdmin() && array_intersect($item['roles'], ['admin_hr', 'owner']) !== [];
                        if (! $exact && ! $admin) {
                            return false;
                        }
                    }
                    if (! empty($item['employee_only']) && ! $user?->employee) {
                        return false;
                    }
                    return true;
                });
            @endphp
            @if ($items->isNotEmpty())
                <p class="nav-section-label">{{ $group['label'] }}</p>
                @foreach ($items as $item)
                    @php
                        $url = ! empty($item['route'])
                            ? route($item['route'])
                            : route('modules.show', $item['module']);
                        $active = false;
                        if (! empty($item['match'])) {
                            $active = request()->routeIs(...explode('|', $item['match']));
                        } elseif (! empty($item['module'])) {
                            $active = request()->routeIs('modules.show') && request()->route('module') === $item['module'];
                        }
                    @endphp
                    <a href="{{ $url }}" class="nav-link" @if ($active) aria-current="page" @endif>
                        <x-icon :name="$item['icon']" :size="18" />
                        <span>{{ $item['label'] }}</span>
                        @if (! empty($item['module']))
                            <span class="nav-tag">Segera</span>
                        @endif
                    </a>
                @endforeach
            @endif
        @endforeach
    </nav>

    <div class="sidebar-foot">
        <p class="text-[11px]" style="color: var(--sidebar-muted);">Absenku v1, data perusahaan Anda.</p>
    </div>
</aside>

<div id="sidebar-backdrop" class="sidebar-backdrop" hidden></div>

<div class="app-main">
    <header class="topbar">
        <button type="button" data-sidebar-toggle class="btn btn-ghost btn-icon lg:hidden" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="app-sidebar">
            <x-icon name="menu" :size="20" />
        </button>

        <span class="topbar-title">{{ $title ?? 'Dashboard' }}</span>
        <span class="topbar-spacer"></span>

        <span class="hidden md:inline text-subtle text-[13px]">{{ now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</span>

        <button type="button" data-theme-toggle class="btn btn-ghost btn-icon theme-toggle" aria-label="Aktifkan tema gelap" aria-pressed="false">
            <x-icon name="moon" :size="19" class="icon-moon" />
            <x-icon name="sun" :size="19" class="icon-sun" />
        </button>

        <details class="user-menu">
            <summary>
                <span class="avatar">{{ $initials }}</span>
                <span class="hidden sm:block text-left leading-tight">
                    <span class="block text-[13px] font-semibold">{{ $user?->name }}</span>
                    <span class="block text-[11px] text-muted">{{ $roleLabel }}</span>
                </span>
                <x-icon name="chevron-down" :size="16" class="text-muted hidden sm:block" />
            </summary>
            <div class="user-panel">
                <div class="user-panel-head">
                    <p class="user-panel-name">{{ $user?->name }}</p>
                    <p class="user-panel-role">{{ $roleLabel }}</p>
                </div>
                <a href="{{ route('account.edit') }}" class="btn btn-ghost btn-sm btn-block" style="justify-content: flex-start;">
                    <x-icon name="settings" :size="16" />
                    Pengaturan akun
                </a>
                @if ($user?->is_platform_admin)
                    <a href="{{ route('tenants.index') }}" class="btn btn-ghost btn-sm btn-block" style="justify-content: flex-start;">
                        <x-icon name="briefcase" :size="16" />
                        Kelola tenant
                    </a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-sm btn-block" style="justify-content: flex-start;">
                        <x-icon name="logout" :size="16" />
                        Keluar
                    </button>
                </form>
            </div>
        </details>
    </header>

    <main id="main-content" class="app-content">
        @if (session('success'))
            <div data-swal-success="{{ session('success') }}" hidden></div>
        @endif

        @if ($errors->any())
            <div data-swal-errors="{{ json_encode($errors->all()) }}" hidden></div>
        @endif

        {{ $slot }}
    </main>
</div>

@livewireScripts
</body>
</html>
