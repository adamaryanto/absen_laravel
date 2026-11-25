<x-layouts.app title="Profil Saya">
    <x-ui.page-header
        eyebrow="Employee self service"
        title="Profil Saya"
        subtitle="Data kepegawaian Anda. Hubungi HR jika ada yang perlu diperbaiki."
    >
        <x-slot:actions>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <x-icon name="arrow-left" :size="16" />
                Kembali ke dashboard
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid gap-5 lg:grid-cols-[1.3fr_1fr]">
        <x-ui.card>
            <div class="flex flex-wrap items-center gap-4">
                <span class="avatar avatar-lg">{{ mb_strtoupper(mb_substr($employee->name, 0, 1)) }}</span>
                <div>
                    <p class="text-lg font-bold">{{ $employee->name }}</p>
                    <p class="num text-[13px] text-muted">{{ $employee->employee_no }}</p>
                </div>
                <x-ui.status :status="$employee->status" class="ml-auto" />
            </div>

            <div class="divider"></div>

            <dl class="grid gap-4 sm:grid-cols-2 text-sm">
                <div>
                    <dt class="text-[12.5px] text-muted">Jabatan</dt>
                    <dd class="mt-1 font-medium">{{ $employee->position ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-[12.5px] text-muted">Bagian</dt>
                    <dd class="mt-1 font-medium">{{ $employee->department?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-[12.5px] text-muted">Cabang</dt>
                    <dd class="mt-1 font-medium">{{ $employee->branch?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-[12.5px] text-muted">Tanggal masuk</dt>
                    <dd class="mt-1 font-medium">{{ $employee->join_date?->translatedFormat('d F Y') ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-[12.5px] text-muted">Email</dt>
                    <dd class="mt-1 font-medium">{{ $employee->email ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-[12.5px] text-muted">Telepon</dt>
                    <dd class="mt-1 font-medium">{{ $employee->phone ?? '-' }}</dd>
                </div>
            </dl>
        </x-ui.card>

        <div class="space-y-5">
            <x-ui.card title="Shift kerja">
                <p class="cell-title">{{ $employee->shift?->name ?? 'Belum diatur' }}</p>
                @if ($employee->shift)
                    <p class="num mt-1 text-[13px] text-muted">
                        {{ \Carbon\Carbon::parse($employee->shift->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($employee->shift->end_time)->format('H:i') }}
                    </p>
                @endif
                <div class="divider" style="margin: 14px 0;"></div>
                <div class="flex items-center justify-between gap-3 text-sm">
                    <span class="text-muted">Sisa cuti tahunan</span>
                    <span class="num font-semibold">{{ $employee->annual_leave_balance }} hari</span>
                </div>
            </x-ui.card>

            <x-ui.card title="Data penggajian">
                <div class="flex items-center justify-between gap-3 text-sm">
                    <span class="text-muted">Gaji pokok</span>
                    <span class="num font-semibold">Rp {{ number_format($employee->basic_salary, 0, ',', '.') }}</span>
                </div>
                <p class="mt-3 text-[12.5px] text-muted">Rincian tunjangan dan potongan ada di slip gaji Anda.</p>
                <a href="{{ route('ess.slips') }}" class="btn btn-secondary btn-block mt-4">Lihat slip gaji</a>
            </x-ui.card>
        </div>
    </div>
</x-layouts.app>
