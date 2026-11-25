<x-layouts.app title="Profil Karyawan">
    <x-ui.page-header
        eyebrow="Profil karyawan"
        :title="$employee->name"
        :subtitle="($employee->position ?? 'Tanpa jabatan').' - '.($employee->department?->name ?? 'Tanpa bagian').' - '.($employee->branch?->name ?? 'Tanpa cabang')"
    >
        @if (auth()->user()->hasPermission('employees.manage'))
            <x-slot:actions>
                <a href="{{ route('employees.edit', $employee) }}" class="btn btn-primary btn-icon" aria-label="Ubah data karyawan" title="Ubah data">
                    <x-icon name="pencil" :size="18" />
                </a>
                <form method="POST" action="{{ route('employees.destroy', $employee) }}" onsubmit="return confirm('Hapus karyawan ini? Riwayat absensi dan gaji yang sudah ada tetap tersimpan di laporan.')" class="inline-flex">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-icon" aria-label="Hapus karyawan" title="Hapus">
                        <x-icon name="trash" :size="18" />
                    </button>
                </form>
            </x-slot:actions>
        @endif
    </x-ui.page-header>

    <div class="grid gap-5 lg:grid-cols-[1.4fr_1fr]">
        <x-ui.card title="Data pribadi dan kepegawaian">
            <div class="flex flex-wrap items-center gap-4">
                <span class="avatar avatar-lg">{{ mb_strtoupper(mb_substr($employee->name, 0, 1)) }}</span>
                <div>
                    <p class="cell-title text-base">{{ $employee->name }}</p>
                    <p class="num text-[13px] text-muted">{{ $employee->employee_no }}</p>
                </div>
                <x-ui.status :status="$employee->status" class="ml-auto" />
            </div>

            <div class="divider"></div>

            <dl class="grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-[12.5px] text-muted">Email</dt>
                    <dd class="mt-1 font-medium">{{ $employee->email ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-[12.5px] text-muted">Telepon</dt>
                    <dd class="mt-1 font-medium">{{ $employee->phone ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-[12.5px] text-muted">Shift</dt>
                    <dd class="mt-1 font-medium">
                        {{ $employee->shift?->name ?? 'Belum diatur' }}
                        @if ($employee->shift)
                            <span class="num text-muted">({{ \Carbon\Carbon::parse($employee->shift->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($employee->shift->end_time)->format('H:i') }})</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-[12.5px] text-muted">Tanggal masuk</dt>
                    <dd class="mt-1 font-medium">{{ $employee->join_date?->translatedFormat('d F Y') ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-[12.5px] text-muted">Sisa cuti tahunan</dt>
                    <dd class="mt-1 font-medium">{{ $employee->annual_leave_balance }} hari</dd>
                </div>
                <div>
                    <dt class="text-[12.5px] text-muted">PIN absensi</dt>
                    <dd class="num mt-1 font-medium">{{ $employee->pin ?? '-' }}</dd>
                </div>
            </dl>
        </x-ui.card>

        <x-ui.card title="Kompensasi">
            <dl class="space-y-3 text-sm">
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-muted">Gaji pokok</dt>
                    <dd class="num font-semibold">Rp {{ number_format($employee->basic_salary, 0, ',', '.') }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-muted">Tunjangan transport</dt>
                    <dd class="num font-semibold">Rp {{ number_format($employee->allowance_transport, 0, ',', '.') }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-muted">Tunjangan makan</dt>
                    <dd class="num font-semibold">Rp {{ number_format($employee->allowance_meal, 0, ',', '.') }}</dd>
                </div>
                <div class="divider" style="margin: 8px 0;"></div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="font-semibold">Total tunjangan tetap</dt>
                    <dd class="num font-semibold">Rp {{ number_format($employee->monthlyAllowances(), 0, ',', '.') }}</dd>
                </div>
            </dl>
        </x-ui.card>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        <x-ui.card title="Absensi 10 hari terakhir" :padded="false">
            @if ($employee->attendances->isEmpty())
                <x-ui.empty icon="clock" title="Belum ada catatan absensi" description="Absensi akan muncul setelah karyawan melakukan absen masuk." />
            @else
                <div class="list-divide">
                    @foreach ($employee->attendances as $attendance)
                        <div class="list-row">
                            <div>
                                <p class="cell-title">{{ $attendance->date->translatedFormat('d M Y') }}</p>
                                <p class="num text-[12.5px] text-muted">{{ $attendance->check_in ?? '-' }} - {{ $attendance->check_out ?? '-' }}</p>
                            </div>
                            <x-ui.status :status="$attendance->status" />
                        </div>
                    @endforeach
                </div>
            @endif
        </x-ui.card>

        <x-ui.card title="Slip gaji terakhir" :padded="false">
            @if ($payrolls->isEmpty())
                <x-ui.empty icon="wallet" title="Belum ada slip gaji" description="Hitung payroll dari menu Payroll untuk membuat slip." />
            @else
                <div class="list-divide">
                    @foreach ($payrolls as $payroll)
                        <div class="list-row">
                            <div>
                                <a href="{{ route('payroll.show', $payroll) }}" class="row-link num">{{ $payroll->period }}</a>
                                <p class="num text-[12.5px] text-muted">Rp {{ number_format($payroll->total_pay, 0, ',', '.') }}</p>
                            </div>
                            <x-ui.status :status="$payroll->status" />
                        </div>
                    @endforeach
                </div>
            @endif
        </x-ui.card>
    </div>
</x-layouts.app>
