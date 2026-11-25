<x-layouts.app title="Dashboard">
    <x-ui.page-header
        eyebrow="Ringkasan hari ini"
        title="Dashboard"
        :subtitle="$today->locale('id')->isoFormat('dddd, D MMMM YYYY').'. Angka di bawah diambil langsung dari data kehadiran, cuti, dan lembur.'"
    >
        <x-slot:actions>
            <a href="{{ route('attendance.index') }}" class="btn btn-secondary">
                <x-icon name="check" :size="16" />
                Validasi kehadiran
            </a>
            <a href="{{ route('payroll.index') }}" class="btn btn-primary">
                <x-icon name="wallet" :size="16" />
                Payroll
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="stat-grid">
        <x-ui.stat label="Karyawan aktif" :value="$stats['aktif']" icon="users" hint="Status aktif" />
        <x-ui.stat label="Sudah absen" :value="$stats['hadir']" icon="check-circle" tone="success" hint="Ada absen masuk" />
        <x-ui.stat label="Belum absen" :value="$stats['belum']" icon="clock" tone="warning" hint="Belum ada catatan" />
        <x-ui.stat label="Terlambat" :value="$stats['terlambat']" icon="alert" tone="danger" hint="Lewat toleransi" />
        <x-ui.stat label="Menunggu persetujuan" :value="$stats['menunggu']" icon="inbox" hint="Cuti dan lembur" />
    </div>

    @if ($stats['aktif'] === 0)
        <x-ui.card class="mt-5" title="Mulai dari sini">
            <p class="text-muted text-sm">Belum ada karyawan aktif. Urutan yang disarankan: buat kantor cabang dan bagian, atur shift, lalu tambahkan karyawan.</p>
            <div class="mt-4 flex flex-wrap gap-2">
                <a href="{{ route('branches.create') }}" class="btn btn-secondary"><x-icon name="pin" :size="16" /> Tambah cabang</a>
                <a href="{{ route('departments.index') }}" class="btn btn-secondary"><x-icon name="list" :size="16" /> Kelola bagian</a>
                <a href="{{ route('shifts.create') }}" class="btn btn-secondary"><x-icon name="refresh" :size="16" /> Tambah shift</a>
                <a href="{{ route('employees.create') }}" class="btn btn-primary"><x-icon name="plus" :size="16" /> Tambah karyawan</a>
            </div>
        </x-ui.card>
    @endif

    <div class="mt-5 grid gap-5 lg:grid-cols-[1.5fr_1fr]">
        <div class="space-y-5">
            <x-ui.card title="Belum absen masuk" :padded="false">
                <x-slot:actions>
                    <span class="badge {{ $notCheckedIn->isEmpty() ? 'badge-success' : 'badge-warning' }}">
                        {{ $notCheckedIn->count() }} orang
                    </span>
                </x-slot:actions>

                @if ($notCheckedIn->isEmpty())
                    <x-ui.empty
                        icon="check-circle"
                        title="Semua karyawan aktif sudah absen masuk"
                        description="Tidak ada yang perlu ditindaklanjuti untuk absen masuk hari ini."
                    />
                @else
                    <div class="list-divide">
                        @foreach ($notCheckedIn as $employee)
                            <div class="list-row">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="avatar">{{ mb_strtoupper(mb_substr($employee->name, 0, 1)) }}</span>
                                    <div class="min-w-0">
                                        <p class="cell-title truncate">{{ $employee->name }}</p>
                                        <p class="text-[12.5px] text-muted truncate">
                                            {{ $employee->department?->name ?? 'Tanpa bagian' }}
                                            &middot; {{ $employee->shift?->name ?? 'Shift belum diatur' }}
                                            @if ($employee->shift)
                                                &middot; masuk <span class="num">{{ \Carbon\Carbon::parse($employee->shift->start_time)->format('H:i') }}</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <a href="{{ route('employees.show', $employee) }}" class="row-link text-[13px]">Lihat profil</a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-ui.card>

            @if ($lateToday->isNotEmpty())
                <x-ui.card title="Terlambat hari ini" :padded="false">
                    <x-slot:actions>
                        <span class="badge badge-danger">{{ $lateToday->count() }} orang</span>
                    </x-slot:actions>
                    <div class="list-divide">
                        @foreach ($lateToday as $attendance)
                            <div class="list-row">
                                <div>
                                    <p class="cell-title">{{ $attendance->employee->name }}</p>
                                    <p class="text-[12.5px] text-muted">
                                        Masuk <span class="num">{{ \Carbon\Carbon::parse($attendance->check_in)->format('H:i') }}</span>
                                    </p>
                                </div>
                                <span class="badge badge-danger">Telat {{ $attendance->late_minutes }} menit</span>
                            </div>
                        @endforeach
                    </div>
                </x-ui.card>
            @endif

            <x-ui.card title="Pengajuan menunggu" :padded="false">
                <x-slot:actions>
                    <a href="{{ route('leaves.index') }}" class="row-link text-[13px]">Cuti</a>
                    <a href="{{ route('overtime.index') }}" class="row-link text-[13px]">Lembur</a>
                </x-slot:actions>

                @if ($pendingLeaves->isEmpty() && $pendingOvertime->isEmpty())
                    <x-ui.empty
                        icon="inbox"
                        title="Tidak ada pengajuan yang menunggu"
                        description="Pengajuan cuti dan lembur baru akan muncul di sini."
                    />
                @else
                    <div class="list-divide">
                        @foreach ($pendingLeaves as $leave)
                            <div class="list-row">
                                <div>
                                    <p class="cell-title">{{ $leave->employee->name }}</p>
                                    <p class="text-[12.5px] text-muted">
                                        Cuti {{ $leave->start_date->translatedFormat('d M') }} sampai {{ $leave->end_date->translatedFormat('d M Y') }}
                                        ({{ $leave->days() }} hari)
                                    </p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="badge badge-warning">Cuti</span>
                                    <a href="{{ route('leaves.index') }}" class="row-link text-[13px]">Tinjau</a>
                                </div>
                            </div>
                        @endforeach
                        @foreach ($pendingOvertime as $overtime)
                            <div class="list-row">
                                <div>
                                    <p class="cell-title">{{ $overtime->employee->name }}</p>
                                    <p class="text-[12.5px] text-muted">
                                        Lembur {{ $overtime->date->translatedFormat('d M Y') }},
                                        <span class="num">{{ \Carbon\Carbon::parse($overtime->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($overtime->end_time)->format('H:i') }}</span>
                                    </p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="badge badge-info">Lembur</span>
                                    <a href="{{ route('overtime.index') }}" class="row-link text-[13px]">Tinjau</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-ui.card>
        </div>

        <div class="space-y-5">
            <x-ui.card title="Pengumuman terbaru" :padded="false">
                <x-slot:actions>
                    <a href="{{ route('announcements.index') }}" class="row-link text-[13px]">Kelola</a>
                </x-slot:actions>

                @if ($announcements->isEmpty())
                    <x-ui.empty
                        icon="megaphone"
                        title="Belum ada pengumuman"
                        description="Buat pengumuman pertama untuk seluruh karyawan atau satu cabang."
                    >
                        <x-slot:actions>
                            <a href="{{ route('announcements.create') }}" class="btn btn-secondary btn-sm">Buat pengumuman</a>
                        </x-slot:actions>
                    </x-ui.empty>
                @else
                    <div class="list-divide">
                        @foreach ($announcements as $announcement)
                            <article class="px-5 py-4">
                                <p class="cell-title">{{ $announcement->title }}</p>
                                <p class="mt-1 text-[12.5px] text-muted">{{ Str::limit($announcement->body, 110) }}</p>
                                <p class="mt-2 text-[11.5px] text-subtle">{{ $announcement->published_at?->translatedFormat('d M Y') }}</p>
                            </article>
                        @endforeach
                    </div>
                @endif
            </x-ui.card>

            <x-ui.card title="Aksi cepat">
                <div class="grid gap-2">
                    <a href="{{ route('employees.create') }}" class="btn btn-secondary" style="justify-content: flex-start;">
                        <x-icon name="plus" :size="16" /> Tambah karyawan
                    </a>
                    <a href="{{ route('attendance.index') }}" class="btn btn-secondary" style="justify-content: flex-start;">
                        <x-icon name="clock" :size="16" /> Data absensi hari ini
                    </a>
                    <a href="{{ route('reports.attendance') }}" class="btn btn-secondary" style="justify-content: flex-start;">
                        <x-icon name="chart" :size="16" /> Laporan kehadiran
                    </a>
                    <a href="{{ route('payroll.settings') }}" class="btn btn-secondary" style="justify-content: flex-start;">
                        <x-icon name="settings" :size="16" /> Pengaturan payroll
                    </a>
                </div>
            </x-ui.card>
        </div>
    </div>
</x-layouts.app>
