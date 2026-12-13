<x-layouts.app title="Laporan Aktivitas">
    <x-ui.page-header
        eyebrow="Keuangan dan kinerja"
        title="Laporan Aktivitas"
        subtitle="Catatan kerja harian karyawan. Semua angka di halaman ini berasal dari laporan yang sudah masuk."
    >
        <x-slot:actions>
            @if ($employees->isNotEmpty())
                <a href="{{ route('activity-reports.export', ['from' => $from, 'to' => $to]) }}" class="btn btn-secondary">
                    <x-icon name="download" :size="16" />
                    Ekspor CSV
                </a>
            @endif
            <a href="{{ route('activity-reports.create') }}" class="btn btn-primary">
                <x-icon name="plus" :size="16" />
                Tulis aktivitas
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.card title="Filter" class="mb-5">
        <form method="GET" action="{{ route('activity-reports.index') }}" class="flex flex-wrap items-end gap-3">
            @if ($employees->isNotEmpty())
                <div class="min-w-[180px] flex-1">
                    <x-ui.field label="Karyawan" name="employee_id">
                        <select id="employee_id" name="employee_id" class="select">
                            <option value="">Semua karyawan</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}" @selected(request('employee_id') == $employee->id)>{{ $employee->name }}</option>
                            @endforeach
                        </select>
                    </x-ui.field>
                </div>
            @endif
            <div>
                <x-ui.field label="Dari" name="from">
                    <input id="from" name="from" type="date" value="{{ $from }}" class="input">
                </x-ui.field>
            </div>
            <div>
                <x-ui.field label="Sampai" name="to">
                    <input id="to" name="to" type="date" value="{{ $to }}" class="input">
                </x-ui.field>
            </div>
            <button type="submit" class="btn btn-secondary">Terapkan</button>
        </form>
    </x-ui.card>

    @if ($rows->isEmpty())
        <x-ui.card>
            <x-ui.empty
                icon="activity"
                title="Belum ada aktivitas pada rentang ini"
                description="Tulis aktivitas harian Anda atau ubah rentang tanggal di atas."
            >
                <x-slot:actions>
                    <a href="{{ route('activity-reports.create') }}" class="btn btn-primary btn-sm">Tulis aktivitas</a>
                </x-slot:actions>
            </x-ui.empty>
        </x-ui.card>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Karyawan</th>
                        <th>Aktivitas</th>
                        <th>Menit</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td class="whitespace-nowrap">{{ $row->activity_date->translatedFormat('d F Y') }}</td>
                            <td>{{ $row->employee->name }}</td>
                            <td>
                                <p class="cell-title">{{ $row->title }}</p>
                                <p class="text-muted text-sm">{{ $row->description }}</p>
                            </td>
                            <td>{{ $row->minutes ?? 'Tidak diisi' }}</td>
                            <td>
                                <form method="POST" action="{{ route('activity-reports.destroy', $row) }}" onsubmit="return confirm('Hapus laporan ini?')">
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
        {{ $rows->links() }}
    @endif
</x-layouts.app>
