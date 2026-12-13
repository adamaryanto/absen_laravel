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
    <main class="flex min-h-dvh items-center justify-center px-4 py-10 sm:px-6">
        <div class="w-full max-w-[420px] card card-pad">
            <div class="mb-6">
                <a href="{{ route('home') }}" class="btn btn-ghost w-fit">
                    <x-icon name="arrow-left" :size="16" />
                    Kembali
                </a>
            </div>

            <div class="mb-7 flex items-start justify-between gap-3">
                <div class="flex items-center">
                    <img src="{{ asset('images/absenku-logo.png') }}" alt="Absenku" width="176" height="59" class="block h-auto w-44 max-w-full dark:hidden">
                    <img src="{{ asset('images/absenku-logo-light.png') }}" alt="Absenku" width="176" height="59" class="hidden h-auto w-44 max-w-full dark:block">
                </div>
                <button type="button" data-theme-toggle class="btn btn-ghost btn-icon theme-toggle" aria-label="Aktifkan tema gelap" aria-pressed="false">
                    <x-icon name="moon" :size="19" class="icon-moon" />
                    <x-icon name="sun" :size="19" class="icon-sun" />
                </button>
            </div>

            <div class="mb-6">
                <h1 class="page-title">Daftar</h1>
                <p class="page-subtitle">Buat workspace perusahaan Anda. Satu akun pendaftar menjadi admin.</p>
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
                    <input id="name" name="name" type="text" required value="{{ old('name') }}" class="input" autocomplete="name" placeholder="Nama Anda" aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}">
                </x-ui.field>

                <x-ui.field label="Email" name="email">
                    <input id="email" name="email" type="email" required value="{{ old('email') }}" class="input" autocomplete="email" placeholder="nama@perusahaan.id" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
                </x-ui.field>

                <x-ui.field label="Nomor WhatsApp" name="phone">
                    <input id="phone" name="phone" type="text" required value="{{ old('phone') }}" class="input" autocomplete="tel" placeholder="08xxxxxxxxxx" aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}">
                </x-ui.field>

                <x-ui.field label="Nama perusahaan" name="company">
                    <input id="company" name="company" type="text" required value="{{ old('company') }}" class="input" placeholder="PT Nama Perusahaan" aria-invalid="{{ $errors->has('company') ? 'true' : 'false' }}">
                </x-ui.field>

                <x-ui.field label="Kata sandi" name="password">
                    <div class="relative">
                        <input id="password" name="password" type="password" required minlength="8" class="input pr-12" autocomplete="new-password" placeholder="Minimal 8 karakter" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}">
                        <button type="button" data-password-toggle class="btn btn-ghost btn-icon absolute right-1 top-1/2 -translate-y-1/2" aria-controls="password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                            <x-icon name="eye" :size="18" />
                            <span class="sr-only">Tampilkan kata sandi</span>
                        </button>
                    </div>
                </x-ui.field>

                <x-ui.field label="Ulangi kata sandi" name="password_confirmation">
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" class="input" autocomplete="new-password" aria-invalid="{{ $errors->has('password_confirmation') ? 'true' : 'false' }}">
                </x-ui.field>

                <button type="submit" class="btn btn-primary btn-block">Buat akun dan perusahaan</button>
            </form>

            <p class="mt-6 text-[13px] text-muted">
                Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold" style="color: var(--primary);">Masuk</a>
            </p>
        </div>
    </main>

    <script>
        (function () {
            var button = document.querySelector('[data-password-toggle]');
            var input = document.getElementById('password');
            if (! button || ! input) {
                return;
            }

            button.addEventListener('click', function () {
                var showing = input.type === 'text';
                var label = showing ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi';

                input.type = showing ? 'password' : 'text';
                button.setAttribute('aria-pressed', showing ? 'false' : 'true');
                button.setAttribute('aria-label', label);
                button.querySelector('span').textContent = label;
            });
        })();
    </script>
</body>
</html>
