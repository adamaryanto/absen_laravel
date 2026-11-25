<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Absenku</title>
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
                <h1 class="text-3xl font-bold leading-tight" style="color: #fff;">Kehadiran, cuti, lembur, dan payroll dalam satu tempat.</h1>
                <p class="mt-4 text-sm leading-relaxed" style="color: var(--sidebar-muted);">
                    HR dan karyawan memakai data yang sama. Absensi dari ponsel langsung masuk rekap, dan rekap itu dipakai untuk menghitung gaji tanpa input ulang.
                </p>

                <ul class="mt-8 space-y-3 text-sm" style="color: var(--sidebar-text);">
                    <li class="flex items-center gap-3"><span style="color: var(--accent);"><x-icon name="clock" :size="18" /></span> Absensi dengan lokasi dan foto</li>
                    <li class="flex items-center gap-3"><span style="color: var(--accent);"><x-icon name="wallet" :size="18" /></span> Payroll dari data kehadiran</li>
                    <li class="flex items-center gap-3"><span style="color: var(--accent);"><x-icon name="users" :size="18" /></span> Data karyawan, cuti, dan shift</li>
                    <li class="flex items-center gap-3"><span style="color: var(--accent);"><x-icon name="chart" :size="18" /></span> Laporan per cabang dan departemen</li>
                </ul>
            </div>

            <p class="text-xs" style="color: var(--sidebar-muted);">Satu akun untuk HR, atasan, dan karyawan.</p>
        </div>
    </aside>

    <main class="flex items-center justify-center px-4 py-10 sm:px-8">
        <div class="w-full max-w-md">
            <div class="mb-8 flex items-center justify-between lg:hidden">
                <div class="flex items-center gap-3">
                    <span class="brand-mark" aria-hidden="true" style="background: var(--primary); color: var(--on-primary);">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="8.2"/>
                            <path d="m8.4 12.1 2.4 2.4 4.8-5.2"/>
                        </svg>
                    </span>
                    <div>
                        <p class="brand-name" style="color: var(--text);">Absenku</p>
                        <p class="brand-sub" style="color: var(--text-muted);">HR dan kehadiran</p>
                    </div>
                </div>
            </div>

            <div class="mb-8 flex items-start justify-between gap-4">
                <div>
                    <p class="eyebrow">Masuk ke akun</p>
                    <h1 class="page-title">Selamat datang kembali</h1>
                    <p class="page-subtitle">Pakai email kantor yang terdaftar. Hubungi Admin HR jika belum punya akses.</p>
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

            <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                @csrf
                <x-ui.field label="Email" name="email">
                    <input id="email" name="email" type="email" required autocomplete="email" value="{{ old('email') }}" class="input" placeholder="nama@perusahaan.id" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
                </x-ui.field>

                <x-ui.field label="Kata sandi" name="password">
                    <input id="password" name="password" type="password" required autocomplete="current-password" class="input" placeholder="Masukkan kata sandi" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}">
                </x-ui.field>

                <label class="checkbox-row">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                    Ingat saya di perangkat ini
                </label>

                <button type="submit" class="btn btn-primary btn-block">Masuk</button>
            </form>

            <p class="mt-6 text-[13px] text-muted">
                Belum punya perusahaan di sini? <a href="{{ route('register') }}" class="font-semibold" style="color: var(--primary);">Daftar sekarang</a>
            </p>

            <p class="mt-6 text-xs text-subtle">
                Aplikasi ini menyimpan data kehadiran dan penggajian. Jangan bagikan kata sandi Anda.
            </p>
        </div>
    </main>
</div>
</body>
</html>
