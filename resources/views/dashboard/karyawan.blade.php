<x-layouts.app title="Dashboard">
    @if (! $employee)
        <x-ui.card>
            <x-ui.empty
                icon="user"
                title="Akun Anda belum terhubung ke data karyawan"
                description="Minta Admin HR menghubungkan akun ini ke data karyawan Anda. Setelah terhubung, absensi, cuti, slip gaji, dan profil akan muncul di sini."
            />
        </x-ui.card>
    @else
        @php
            $firstName = Str::of($employee->name)->explode(' ')->first();
        @endphp

        <x-ui.page-header
            eyebrow="Ruang kerja"
            :title="'Halo, '.$firstName"
            :subtitle="$employee->position ?? 'Karyawan'"
        >
            <x-slot:actions>
                <a href="{{ route('ess.attendance') }}" class="btn btn-secondary">
                    <x-icon name="list" :size="16" />
                    Riwayat absensi
                </a>
                <a href="{{ route('attendance.checkin') }}" class="btn btn-primary">
                    <x-icon name="clock" :size="16" />
                    Buka absensi
                </a>
            </x-slot:actions>
        </x-ui.page-header>

        <div class="hero-band">
            <div class="grid gap-6 lg:grid-cols-[1fr_320px] lg:items-center">
                <div>
                    <p class="eyebrow" style="color: var(--text-subtle);">Status kehadiran hari ini</p>
                    <h2 class="mt-1 text-lg font-bold">{{ now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</h2>
                    <p class="mt-3 text-[13px] text-muted">{{ $employee->department?->name ?? 'Tanpa bagian' }} &middot; {{ $employee->branch?->name ?? 'Tanpa cabang' }}</p>
                    <p class="mt-1 text-[13px] text-muted">
                        Shift {{ $employee->shift?->name ?? 'belum diatur' }}
                        @if ($employee->shift)
                            &middot; <span class="num">{{ \Carbon\Carbon::parse($employee->shift->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($employee->shift->end_time)->format('H:i') }}</span>
                        @endif
                    </p>

                    <div class="mt-4 flex flex-wrap items-center gap-2">
                        @if ($todayAtt && $todayAtt->check_in && ! $todayAtt->check_out)
                            <span class="badge badge-success">Sudah absen masuk</span>
                            <span class="text-[13px] text-muted">pukul <span class="num">{{ \Carbon\Carbon::parse($todayAtt->check_in)->format('H:i') }}</span></span>
                        @elseif ($todayAtt && $todayAtt->check_out)
                            <span class="badge badge-success">Absensi lengkap</span>
                            <span class="text-[13px] text-muted">
                                <span class="num">{{ \Carbon\Carbon::parse($todayAtt->check_in)->format('H:i') }}</span> sampai
                                <span class="num">{{ \Carbon\Carbon::parse($todayAtt->check_out)->format('H:i') }}</span>
                            </span>
                        @else
                            <span class="badge badge-warning">Belum absen masuk</span>
                            <span class="text-[13px] text-muted">Catat kehadiran hari ini.</span>
                        @endif
                    </div>
                </div>

                <div class="w-full max-w-[320px] justify-self-end rounded-2xl border p-4" style="background: var(--surface); border-color: var(--border);">
                    @if ($todayAtt && $todayAtt->check_in && ! $todayAtt->check_out)
                        <p class="text-[13px] text-muted">Anda sudah absen masuk. Jangan lupa absen pulang saat selesai kerja.</p>
                        <a href="{{ route('attendance.checkin') }}" class="btn btn-success btn-block mt-3">Absen pulang</a>
                    @elseif ($todayAtt && $todayAtt->check_out)
                        <p class="text-[13px] text-muted">Absensi hari ini sudah lengkap.</p>
                        @if ($todayAtt->overtime_minutes > 0)
                            <p class="mt-2 text-[13px]">Lembur tercatat <span class="num font-semibold">{{ $todayAtt->overtime_minutes }} menit</span></p>
                        @endif
                        <a href="{{ route('ess.slips') }}" class="btn btn-secondary btn-block mt-3">Lihat slip gaji</a>
                    @else
                        <p class="text-[13px] text-muted">Absen masuk belum tercatat hari ini.</p>
                        <a href="{{ route('attendance.checkin') }}" class="btn btn-success btn-block mt-3">Absen masuk sekarang</a>
                    @endif
                    @if ($todayAtt && $todayAtt->late_minutes > 0)
                        <p class="mt-2 text-[12px]" style="color: var(--warning);">Telat {{ $todayAtt->late_minutes }} menit dari toleransi shift.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="stat-grid mt-5">
            <x-ui.stat label="Hadir bulan ini" :value="$monthStats['hadir'].' hari'" icon="check-circle" tone="success" />
            <x-ui.stat label="Total telat" :value="$monthStats['telat'].' mnt'" icon="alert" tone="warning" />
            <x-ui.stat label="Lembur" :value="$monthStats['lembur'].' mnt'" icon="timer" />
            <x-ui.stat label="Sisa cuti" :value="$monthStats['cuti'].' hari'" icon="calendar" />
        </div>

        <div class="mt-5 grid gap-5 lg:grid-cols-[1.5fr_1fr]">
            <x-ui.card title="Pengumuman untuk Anda" :padded="false">
                <x-slot:actions>
                    <a href="{{ route('ess.announcements') }}" class="row-link text-[13px]">Semua</a>
                </x-slot:actions>

                @if ($announcements->isEmpty())
                    <x-ui.empty icon="megaphone" title="Belum ada pengumuman" description="Pengumuman dari HR akan muncul di sini." />
                @else
                    <div class="list-divide">
                        @foreach ($announcements as $announcement)
                            <article class="px-5 py-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="cell-title">{{ $announcement->title }}</p>
                                    <span class="text-[11.5px] text-subtle">{{ $announcement->published_at?->translatedFormat('d M Y') }}</span>
                                </div>
                                <p class="mt-1 text-[13px] text-muted">{{ $announcement->body }}</p>
                            </article>
                        @endforeach
                    </div>
                @endif
            </x-ui.card>

            <x-ui.card title="Aksi cepat">
                <div class="grid gap-2">
                    <a href="{{ route('leaves.create') }}" class="btn btn-secondary" style="justify-content: flex-start;">
                        <x-icon name="calendar" :size="16" /> Ajukan cuti atau izin
                        @if ($pendingLeaves > 0)<span class="badge badge-warning ml-auto">{{ $pendingLeaves }}</span>@endif
                    </a>
                    <a href="{{ route('overtime.create') }}" class="btn btn-secondary" style="justify-content: flex-start;">
                        <x-icon name="timer" :size="16" /> Ajukan lembur
                        @if ($pendingOvertime > 0)<span class="badge badge-warning ml-auto">{{ $pendingOvertime }}</span>@endif
                    </a>
                    <a href="{{ route('ess.slips') }}" class="btn btn-secondary" style="justify-content: flex-start;">
                        <x-icon name="file" :size="16" /> Slip gaji saya
                    </a>
                    <a href="{{ route('ess.profile') }}" class="btn btn-secondary" style="justify-content: flex-start;">
                        <x-icon name="user" :size="16" /> Profil saya
                    </a>
                </div>
            </x-ui.card>
        </div>
    @endif
</x-layouts.app>
