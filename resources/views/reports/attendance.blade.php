<x-layouts.app title="Laporan Kehadiran">
    <x-ui.page-header
        eyebrow="Laporan kehadiran"
        title="Laporan Kehadiran"
        subtitle="Rekap kehadiran per karyawan, bagian, dan cabang. Atur rentang tanggal lalu unduh CSV bila perlu."
    >
        <x-slot:actions>
            <a href="{{ route('reports.attendance.export', request()->query()) }}" class="btn btn-secondary">
                <x-icon name="download" :size="16" />
                Unduh CSV
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <form method="GET" class="card card-pad mb-5">
        <div class="grid gap-3 md:grid-cols-4 md:items-end">
            <div class="field">
                <label class="field-label" for="from">Dari tanggal</label>
                <input id="from" type="date" name="from" value="{{ $from }}" class="input">
            </div>
            <div class="field">
                <label class="field-label" for="to">Sampai tanggal</label>
                <input id="to" type="date" name="to" value="{{ $to }}" class="input">
            </div>
            <div class="field">
                <label class="field-label" for="report-employee">Karyawan</label>
                <select id="report-employee" name="employee_id" class="select">
                    <option value="">Semua karyawan</option>
                    @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}" @selected(request('employee_id') == $employee->id)>{{ $employee->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label class="field-label" for="report-department">Bagian</label>
                <select id="report-department" name="department_id" class="select">
                    <option value="">Semua bagian</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>{{ $department->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mt-4 flex flex-wrap items-center gap-2">
            <button type="submit" class="btn btn-primary">Tampilkan</button>
            <a href="{{ route('reports.attendance') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    @if ($rows->isEmpty())
        <x-ui.card>
            <x-ui.empty
                icon="chart"
                title="Tidak ada catatan kehadiran pada rentang ini"
                description="Perluas rentang tanggal atau ubah filter untuk melihat data."
            />
        </x-ui.card>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Karyawan</th>
                        <th>Bagian</th>
                        <th>Masuk</th>
                        <th>Pulang</th>
                        <th>Telat</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td class="whitespace-nowrap">{{ $row->date->translatedFormat('d M Y') }}</td>
                            <td class="cell-title">{{ $row->employee->name }}</td>
                            <td>{{ $row->employee->department?->name ?? '-' }}</td>
                            <td class="num">{{ $row->check_in ? \Carbon\Carbon::parse($row->check_in)->format('H:i') : '-' }}</td>
                            <td class="num">{{ $row->check_out ? \Carbon\Carbon::parse($row->check_out)->format('H:i') : '-' }}</td>
                            <td class="num">{{ $row->late_minutes }} mnt</td>
                            <td><x-ui.status :status="$row->status" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $rows->links() }}
    @endif
</x-layouts.app>
