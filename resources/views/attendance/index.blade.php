<x-layouts.app title="Validasi Kehadiran">
    <x-ui.page-header
        eyebrow="Absensi online"
        title="Validasi Kehadiran"
        subtitle="Catatan absensi karyawan per tanggal. Periksa status telat, lembur, dan kesesuaian lokasi sebelum masuk ke payroll."
    />

    <form method="GET" class="card card-pad mb-5">
        <div class="grid gap-3 md:grid-cols-4 md:items-end">
            <div class="field">
                <label class="field-label" for="filter-date">Tanggal</label>
                <input id="filter-date" type="date" name="date" value="{{ request('date', now()->toDateString()) }}" class="input">
            </div>
            <div class="field">
                <label class="field-label" for="filter-employee">Karyawan</label>
                <select id="filter-employee" name="employee_id" class="select">
                    <option value="">Semua karyawan</option>
                    @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}" @selected(request('employee_id') == $employee->id)>{{ $employee->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label class="field-label" for="filter-status">Status</label>
                <select id="filter-status" name="status" class="select">
                    <option value="">Semua status</option>
                    @foreach (['hadir', 'telat', 'izin', 'sakit', 'cuti', 'alfa'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="submit" class="btn btn-primary">Tampilkan</button>
                <a href="{{ route('attendance.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    @if ($attendances->isEmpty())
        <x-ui.card>
            <x-ui.empty
                icon="clock"
                title="Tidak ada catatan absensi untuk filter ini"
                description="Absensi tercatat saat karyawan absen masuk dari halaman Absensi Saya. Coba ubah tanggal atau filter."
            />
        </x-ui.card>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Karyawan</th>
                        <th>Masuk</th>
                        <th>Pulang</th>
                        <th>Telat</th>
                        <th>Lembur</th>
                        <th>Status</th>
                        <th>Keamanan</th>
                        <th>Lokasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($attendances as $attendance)
                        <tr>
                            <td class="whitespace-nowrap">{{ $attendance->date->translatedFormat('d M Y') }}</td>
                            <td>
                                <a href="{{ route('attendance.show', $attendance) }}" class="row-link">{{ $attendance->employee->name }}</a>
                                <p class="text-[12px] text-subtle">{{ $attendance->employee->employee_no }}</p>
                            </td>
                            <td class="num">{{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i') : '-' }}</td>
                            <td class="num">{{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : '-' }}</td>
                            <td class="num">{{ $attendance->late_minutes }} mnt</td>
                            <td class="num">{{ $attendance->overtime_minutes }} mnt</td>
                            <td><x-ui.status :status="$attendance->status" /></td>
                            <td>
                                @if ($attendance->suspicious)
                                    <span class="badge badge-danger" title="{{ $attendance->suspicious_reason }}">Mencurigakan</span>
                                @else
                                    <span class="badge badge-success">Normal</span>
                                @endif
                            </td>
                            <td>
                                @if ($attendance->within_geofence === null)
                                    <span class="badge badge-neutral">Tanpa GPS</span>
                                @elseif ($attendance->within_geofence)
                                    <span class="badge badge-success">Di dalam</span>
                                @else
                                    <span class="badge badge-danger">Di luar</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $attendances->links() }}
    @endif
</x-layouts.app>
