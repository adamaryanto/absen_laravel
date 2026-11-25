@php
    $platform = auth()->user()->isPlatformAdmin();
@endphp

<x-layouts.app :title="$platform ? 'Kelola Perusahaan' : 'Profil Perusahaan'">
    <x-ui.page-header
        :eyebrow="$platform ? 'Platform' : 'Profil perusahaan'"
        :title="($platform ? 'Kelola ' : '').$tenant->name"
        :subtitle="$platform
            ? 'Anda sedang masuk ke workspace perusahaan ini. Semua menu di bawah bekerja pada data perusahaan yang dipilih.'
            : 'Ringkasan perusahaan Anda. Nama perusahaan bersifat tetap dan tidak dapat diubah.'"
    >
        <x-slot:actions>
            @if ($platform)
                <a href="{{ route('tenants.index') }}" class="btn btn-secondary">
                    <x-icon name="arrow-left" :size="16" />
                    Daftar tenant
                </a>
                <a href="{{ route('tenants.edit', $tenant) }}" class="btn btn-secondary">
                    <x-icon name="settings" :size="16" />
                    Ubah data
                </a>
            @endif
            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                <x-icon name="home" :size="16" />
                Dashboard tenant
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="stat-grid">
        <x-ui.stat label="Total pengguna" :value="$stats['users']" icon="users" hint="Akun di tenant ini" />
        <x-ui.stat label="Total karyawan" :value="$stats['employees']" icon="briefcase" hint="Data kepegawaian" />
        <x-ui.stat label="Cabang" :value="$stats['branches']" icon="pin" hint="Lokasi kantor" />
        <x-ui.stat label="Catatan absensi" :value="$stats['attendances']" icon="clock" hint="Total riwayat" />
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-[1.4fr_1fr]">
        <x-ui.card title="Kelola perusahaan ini">
            <div class="grid gap-2 sm:grid-cols-2">
                <a href="{{ route('tenant-users.index') }}" class="btn btn-secondary" style="justify-content: flex-start;">
                    <x-icon name="users" :size="16" /> Pengguna dan peran
                </a>
                <a href="{{ route('employees.index') }}" class="btn btn-secondary" style="justify-content: flex-start;">
                    <x-icon name="briefcase" :size="16" /> Data karyawan
                </a>
                <a href="{{ route('branches.index') }}" class="btn btn-secondary" style="justify-content: flex-start;">
                    <x-icon name="pin" :size="16" /> Kantor cabang
                </a>
                <a href="{{ route('shifts.index') }}" class="btn btn-secondary" style="justify-content: flex-start;">
                    <x-icon name="refresh" :size="16" /> Shift kerja
                </a>
                <a href="{{ route('holidays.index') }}" class="btn btn-secondary" style="justify-content: flex-start;">
                    <x-icon name="calendar" :size="16" /> Kalender libur
                </a>
                <a href="{{ route('announcements.index') }}" class="btn btn-secondary" style="justify-content: flex-start;">
                    <x-icon name="megaphone" :size="16" /> Pengumuman
                </a>
                <a href="{{ route('payroll.index') }}" class="btn btn-secondary" style="justify-content: flex-start;">
                    <x-icon name="wallet" :size="16" /> Payroll
                </a>
                <a href="{{ route('reports.attendance') }}" class="btn btn-secondary" style="justify-content: flex-start;">
                    <x-icon name="chart" :size="16" /> Laporan kehadiran
                </a>
            </div>
        </x-ui.card>

        <div class="space-y-5">
            <x-ui.card title="Info workspace">
                <dl class="space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-muted">Nama perusahaan</dt>
                        <dd class="font-medium text-right">{{ $tenant->name }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-muted">Alamat</dt>
                        <dd class="num text-right">/{{ $tenant->slug }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-muted">Status</dt>
                        <dd>
                            <span class="badge {{ $tenant->is_active ? 'badge-success' : 'badge-neutral' }}">
                                {{ $tenant->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-muted">Telepon</dt>
                        <dd class="font-medium">{{ $tenant->phone ?? '-' }}</dd>
                    </div>
                </dl>
            </x-ui.card>

            <div class="muted-box">
                <p class="font-semibold" style="color: var(--text);">Sesi aktif</p>
                <p class="mt-1">Perusahaan ini dipakai sebagai konteks sesi Anda sekarang. Bila perlu pindah, gunakan pemilih di sidebar.</p>
            </div>
        </div>
    </div>
</x-layouts.app>
