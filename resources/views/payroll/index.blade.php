<x-layouts.app title="Payroll">
    <x-ui.page-header
        eyebrow="Payroll otomatis"
        title="Payroll"
        subtitle="Gaji dihitung dari data kehadiran, keterlambatan, dan lembur yang disetujui. Tinjau dulu sebelum dibayar."
    >
        <x-slot:actions>
            <a href="{{ route('payroll.export', ['period' => $period]) }}" class="btn btn-secondary">
                <x-icon name="download" :size="16" />
                Unduh CSV
            </a>
            <a href="{{ route('payroll.settings') }}" class="btn btn-secondary">
                <x-icon name="settings" :size="16" />
                Pengaturan
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="card card-pad mb-5">
        <div class="grid gap-4 lg:grid-cols-[1fr_auto] lg:items-end">
            <form method="GET" class="flex flex-wrap items-end gap-3">
                <div class="field">
                    <label class="field-label" for="period">Periode</label>
                    <input id="period" type="month" name="period" value="{{ $period }}" class="input num" style="max-width: 200px;">
                </div>
                <button type="submit" class="btn btn-secondary">Tampilkan</button>
            </form>

            @if (auth()->user()->hasPermission('upload_gaji'))
                <form method="POST" action="{{ route('payroll.generate') }}">
                    @csrf
                    <input type="hidden" name="period" value="{{ $period }}">
                    <button type="submit" class="btn btn-primary">
                        <x-icon name="refresh" :size="16" />
                        Hitung ulang gaji
                    </button>
                </form>
            @endif
        </div>
        <p class="text-[12.5px] text-muted mt-3">
            Menghitung ulang akan memperbarui slip periode <span class="num">{{ $period }}</span> dari data absensi dan lembur terbaru.
        </p>
    </div>

    <div class="stat-grid mb-5">
        <x-ui.stat label="Karyawan di periode ini" :value="$totals->n ?? 0" icon="users" />
        <x-ui.stat label="Total dibayar" value="Rp {{ number_format($totals->total ?? 0, 0, ',', '.') }}" icon="wallet" tone="success" />
    </div>

    @if ($payrolls->isEmpty())
        <x-ui.card>
            <x-ui.empty
                icon="wallet"
                title="Belum ada gaji untuk periode ini"
                description="Tekan tombol hitung ulang gaji untuk menghitung dari data absensi dan lembur yang disetujui."
            >
                <x-slot:actions>
                    <form method="POST" action="{{ route('payroll.generate') }}">
                        @csrf
                        <input type="hidden" name="period" value="{{ $period }}">
                        <button type="submit" class="btn btn-primary btn-sm">Hitung gaji sekarang</button>
                    </form>
                </x-slot:actions>
            </x-ui.empty>
        </x-ui.card>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Karyawan</th>
                        <th>Hadir</th>
                        <th>Telat</th>
                        <th>Lembur</th>
                        <th>Total diterima</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payrolls as $payroll)
                        <tr>
                            <td>
                                <p class="cell-title">{{ $payroll->employee->name }}</p>
                                <p class="text-[12px] text-subtle">{{ $payroll->employee->position ?? 'Tanpa jabatan' }}</p>
                            </td>
                            <td class="num">{{ $payroll->present_days }} hari</td>
                            <td class="num">{{ $payroll->late_minutes }} mnt</td>
                            <td class="num">{{ $payroll->overtime_hours }} jam</td>
                            <td class="num font-semibold">Rp {{ number_format($payroll->total_pay, 0, ',', '.') }}</td>
                            <td><x-ui.status :status="$payroll->status" /></td>
                            <td><a href="{{ route('payroll.show', $payroll) }}" class="row-link">Slip</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $payrolls->links() }}
    @endif
</x-layouts.app>
