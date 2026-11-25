<x-layouts.app title="Pengaturan Akun">
    <x-ui.page-header
        eyebrow="Akun"
        title="Pengaturan Akun"
        subtitle="Ubah nama, email, nomor WhatsApp, dan kata sandi akun Anda."
    >
        <x-slot:actions>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <x-icon name="arrow-left" :size="16" />
                Kembali
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <form method="POST" action="{{ route('account.update') }}" class="max-w-2xl">
        @csrf
        @method('PUT')

        <x-ui.card title="Data akun">
            <div class="grid gap-4">
                <x-ui.field label="Nama lengkap" name="name">
                    <input id="name" name="name" required value="{{ old('name', $user->name) }}" class="input">
                </x-ui.field>
                <x-ui.field label="Email" name="email">
                    <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}" class="input">
                </x-ui.field>
                <x-ui.field label="Nomor WhatsApp" name="phone" hint="Dipakai untuk pengingat absen bila notifikasi diaktifkan.">
                    <input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="input" placeholder="08xxxxxxxxxx">
                </x-ui.field>
            </div>

            <div class="divider"></div>

            <p class="section-title">Ganti kata sandi</p>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-ui.field label="Kata sandi baru" name="password" hint="Kosongkan jika tidak ingin mengganti.">
                    <input id="password" name="password" type="password" autocomplete="new-password" class="input">
                </x-ui.field>
                <x-ui.field label="Ulangi kata sandi" name="password_confirmation">
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="input">
                </x-ui.field>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-2">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="check" :size="16" />
                    Simpan pengaturan
                </button>
                <a href="{{ route('dashboard') }}" class="btn btn-ghost">Batal</a>
            </div>
        </x-ui.card>
    </form>
</x-layouts.app>
