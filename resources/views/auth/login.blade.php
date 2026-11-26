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
                <img src="{{ asset('images/brand-mark.png') }}" alt="" width="24" height="24" class="block h-auto w-6">
                <span class="text-lg font-bold lowercase" style="color: #fff;">absenku</span>
            </div>

            <div class="max-w-md">
                <p class="text-xs font-semibold uppercase tracking-wide" style="color: var(--sidebar-muted);">Sistem internal</p>
                <h1 class="mt-3 text-3xl font-bold leading-tight" style="color: #fff;">Kehadiran dan gaji perusahaan Anda.</h1>
                <p class="mt-4 text-sm leading-relaxed" style="color: var(--sidebar-muted);">
                    Masuk dengan email yang didaftarkan oleh perusahaan. Setiap akun terikat pada satu workspace, jadi data yang Anda lihat hanya milik perusahaan tersebut.
                </p>
            </div>

        </div>
    </aside>

    <main class="flex items-center justify-center px-4 py-10 sm:px-8">
        <div class="w-full max-w-md">
            <div class="mb-8 flex items-center justify-between lg:hidden">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/favicon.png') }}" alt="" width="22" height="22" class="block h-auto w-[22px] dark:hidden">
                    <img src="{{ asset('images/brand-mark.png') }}" alt="" width="22" height="22" class="hidden h-auto w-[22px] dark:block">
                    <span class="brand-name lowercase" style="color: var(--text);">absenku</span>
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
