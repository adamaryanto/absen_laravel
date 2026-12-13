<x-layouts.app title="KPI dan Penjualan">
    <x-ui.page-header
        eyebrow="Keuangan dan kinerja"
        title="KPI dan Penjualan"
        subtitle="Target, capaian penjualan, dan pencapaian per karyawan untuk satu periode."
    >
        <x-slot:actions>
            @if ($canManage)
                <a href="{{ route('kpi-sales.export', ['period' => $period]) }}" class="btn btn-secondary">
                    <x-icon name="download" :size="16" />
                    Ekspor CSV
                </a>
            @endif
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.card title="Periode" class="mb-5">
        <form method="GET" action="{{ route('kpi-sales.index') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <x-ui.field label="Bulan" name="period">
                    <input id="period" name="period" type="month" required value="{{ $period }}" class="input">
                </x-ui.field>
            </div>
            <button type="submit" class="btn btn-secondary">Tampilkan</button>
            <a href="{{ route('kpi-sales.index') }}" class="btn btn-ghost">Bulan ini</a>
        </form>
    </x-ui.card>

    <div class="grid gap-5 mb-5 lg:grid-cols-2">
        @if ($canManage)
            <x-ui.card title="Atur target karyawan">
                <form method="POST" action="{{ route('kpi-sales.target.store') }}" class="grid gap-4">
                    @csrf
                    <input type="hidden" name="period" value="{{ $period }}">
                    <x-ui.field label="Karyawan" name="employee_id">
                        <select id="employee_id" name="employee_id" class="select" required>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                            @endforeach
                        </select>
                    </x-ui.field>
                    <x-ui.field label="Target penjualan" name="target_amount" hint="Nominal dalam rupiah.">
                        <input id="target_amount" name="target_amount" type="number" min="0" required class="input" placeholder="50000000">
                    </x-ui.field>
                    <button type="submit" class="btn btn-primary justify-self-start">
                        <x-icon name="check" :size="16" />
                        Simpan target
                    </button>
                </form>
            </x-ui.card>
        @endif

        <x-ui.card title="Catat penjualan">
            <form method="POST" action="{{ route('kpi-sales.sale.store') }}" class="grid gap-4">
                @csrf
                @if ($canManage)
                    <x-ui.field label="Karyawan" name="employee_id">
                        <select id="sale_employee_id" name="employee_id" class="select" required>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                            @endforeach
                        </select>
                    </x-ui.field>
                @endif
                <x-ui.field label="Tanggal" name="date">
                    <input id="date" name="date" type="date" required value="{{ now()->toDateString() }}" class="input">
                </x-ui.field>
                <x-ui.field label="Nominal" name="amount">
                    <input id="amount" name="amount" type="number" min="1" required class="input" placeholder="2500000">
                </x-ui.field>
                <x-ui.field label="Keterangan" name="description">
                    <input id="description" name="description" type="text" maxlength="255" class="input" placeholder="Nama pelanggan atau proyek">
                </x-ui.field>
                <button type="submit" class="btn btn-primary justify-self-start">
                    <x-icon name="plus" :size="16" />
                    Tambah penjualan
                </button>
            </form>
        </x-ui.card>
    </div>

    <x-ui.card title="Pencapaian per karyawan" :subtitle="'Periode '.$period" class="mb-5">
        @if ($rows->isEmpty())
            <x-ui.empty
                icon="target"
                title="Belum ada karyawan untuk ditampilkan"
                description="Tambahkan karyawan terlebih dahulu, lalu atur target atau catat penjualan."
            />
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Karyawan</th>
                            <th>Target</th>
                            <th>Capaian</th>
                            <th>Pencapaian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $row)
                            <tr>
                                <td class="cell-title">{{ $row['employee']->name }}</td>
                                <td class="whitespace-nowrap">{{ $row['target'] > 0 ? 'Rp '.number_format($row['target'], 0, ',', '.') : 'Belum diatur' }}</td>
                                <td class="whitespace-nowrap">Rp {{ number_format($row['achieved'], 0, ',', '.') }}</td>
                                <td>
                                    @if ($row['percentage'] === null)
                                        <span class="text-muted">Tidak ada target</span>
                                    @else
                                        <div class="flex items-center gap-3">
                                            <span class="num whitespace-nowrap">{{ $row['percentage'] }}%</span>
                                            <span class="block h-2 w-24 overflow-hidden rounded-full" style="background: var(--border);">
                                                <span class="block h-full rounded-full" style="width: {{ min(100, $row['percentage']) }}%; background: var(--primary);"></span>
                                            </span>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-ui.card>

    <x-ui.card title="Penjualan terakhir" subtitle="Maksimal 20 catatan pada periode ini.">
        @if ($records->isEmpty())
            <x-ui.empty
                icon="receipt"
                title="Belum ada penjualan tercatat"
                description="Catat penjualan supaya capaian pada tabel di atas terisi."
            />
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Karyawan</th>
                            <th>Keterangan</th>
                            <th>Nominal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($records as $record)
                            <tr>
                                <td class="whitespace-nowrap">{{ $record->date->translatedFormat('d F Y') }}</td>
                                <td>{{ $record->employee->name }}</td>
                                <td>{{ $record->description ?? '-' }}</td>
                                <td class="whitespace-nowrap">Rp {{ number_format($record->amount, 0, ',', '.') }}</td>
                                <td>
                                    <form method="POST" action="{{ route('kpi-sales.sale.destroy', $record) }}" onsubmit="return confirm('Hapus catatan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="row-link" style="color: var(--danger);">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-ui.card>
</x-layouts.app>
