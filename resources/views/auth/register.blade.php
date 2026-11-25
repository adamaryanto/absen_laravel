<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - Absenku</title>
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
</head>
<body class="min-h-dvh">
<div class="grid min-h-dvh lg:grid-cols-[1.05fr_1fr]">

    <aside class="relative hidden overflow-hidden lg:flex" style="background: linear-gradient(155deg, var(--sidebar-from), var(--sidebar-to)); color: var(--sidebar-text);">
        <div class="relative z-10 flex w-full flex-col justify-between p-12">
            <div class="flex items-center gap-3">
                <span class="brand-mark" aria-hidden="true" style="background: rgba(255,255,255,0.14);">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="8.2"/>
                        <path d="m8.4 12.1 2.4 2.4 4.8-5.2"/>
                    </svg>
                </span>
                <div>
                    <p class="brand-name">Absenku</p>
                    <p class="brand-sub">HR dan kehadiran</p>
                </div>
            </div>

            <div class="max-w-md">
                <h1 class="text-3xl font-bold leading-tight" style="color: #fff;">Mulai perusahaan Anda sendiri dalam satu halaman.</h1>
                <p class="mt-4 text-sm leading-relaxed" style="color: var(--sidebar-muted);">
                    Setiap pendaftaran membuat workspace terpisah. Data karyawan, absensi, cuti, dan payroll Anda tidak tercampur dengan perusahaan lain.
                </p>

                <ul class="mt-8 space-y-3 text-sm" style="color: var(--sidebar-text);">
                    <li class="flex items-center gap-3"><span style="color: var(--accent);"><x-icon name="shield" :size="18" /></span> Data tiap perusahaan terpisah</li>
                    <li class="flex items-center gap-3"><span style="color: var(--accent);"><x-icon name="users" :size="18" /></span> Tambah admin, HR, dan karyawan sendiri</li>
                    <li class="flex items-center gap-3"><span style="color: var(--accent);"><x-icon name="pin" :size="18" /></span> Alamat workspace sesuai nama perusahaan</li>
                </ul>
            </div>

            <p class="text-xs" style="color: var(--sidebar-muted);">Satu akun pendaftar menjadi admin perusahaan tersebut.</p>
        </div>
    </aside>

    <main class="flex items-center justify-center px-4 py-10 sm:px-8">
        <div class="w-full max-w-md">
            <div class="mb-8 flex items-start justify-between gap-4">
                <div>
                    <p class="eyebrow">Buat workspace</p>
                    <h1 class="page-title">Daftar perusahaan</h1>
                    <p class="page-subtitle">Isi data Anda dan nama perusahaan. Workspace dibuat otomatis.</p>
                </div>
                <button type="button" data-theme-toggle class="btn btn-ghost btn-icon theme-toggle" aria-label="Aktifkan tema gelap" aria-pressed="false">
                    <x-icon name="moon" :size="19" class="icon-moon" />
                    <x-icon name="sun" :size="19" class="icon-sun" />
                </button>
            </div>

            @if ($errors->any())
                <div class="alert alert-error mb-5" role="alert">
                    <x-icon name="alert" :size="18" />
                    <div>
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                @csrf
                <x-ui.field label="Nama lengkap" name="name">
                    <input id="name" name="name" type="text" required value="{{ old('name') }}" class="input" autocomplete="name" placeholder="Nama Anda">
                </x-ui.field>
                <x-ui.field label="Email" name="email">
                    <input id="email" name="email" type="email" required value="{{ old('email') }}" class="input" autocomplete="email" placeholder="nama@perusahaan.id">
                </x-ui.field>
                <x-ui.field label="Nomor WhatsApp" name="phone">
                    <input id="phone" name="phone" type="text" required value="{{ old('phone') }}" class="input" autocomplete="tel" placeholder="08xxxxxxxxxx">
                </x-ui.field>
                <x-ui.field label="Nama perusahaan" name="company">
                    <input id="company" name="company" type="text" required value="{{ old('company') }}" class="input" placeholder="PT Nama Perusahaan">
                </x-ui.field>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-ui.field label="Kata sandi" name="password">
                        <input id="password" name="password" type="password" required class="input" autocomplete="new-password" placeholder="Minimal 8 karakter">
                    </x-ui.field>
                    <x-ui.field label="Ulangi kata sandi" name="password_confirmation">
                        <input id="password_confirmation" name="password_confirmation" type="password" required class="input" autocomplete="new-password">
                    </x-ui.field>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Buat akun dan perusahaan</button>
            </form>

            <p class="mt-6 text-[13px] text-muted">
                Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold" style="color: var(--primary);">Masuk</a>
            </p>
        </div>
    </main>
</div>
</body>
</html>
