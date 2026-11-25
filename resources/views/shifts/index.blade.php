<x-layouts.app title="Shift dan Jam Kerja">
    <x-ui.page-header
        eyebrow="Shift dan jam kerja"
        title="Shift dan Jam Kerja"
        subtitle="Pola kerja dan shift setiap karyawan. Jam masuk, toleransi telat, dan lembur mengikuti pengaturan di sini."
    >
        <x-slot:actions>
            <a href="{{ route('shifts.create') }}" class="btn btn-primary">
                <x-icon name="plus" :size="16" />
                Tambah shift
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    @if ($shifts->isEmpty())
        <x-ui.card>
            <x-ui.empty
                icon="refresh"
                title="Belum ada shift"
                description="Tambahkan shift pertama, misalnya Pagi 08:00 sampai 17:00 dengan toleransi 10 menit."
            >
                <x-slot:actions>
                    <a href="{{ route('shifts.create') }}" class="btn btn-primary btn-sm">Tambah shift</a>
                </x-slot:actions>
            </x-ui.empty>
        </x-ui.card>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama shift</th>
                        <th>Masuk</th>
                        <th>Istirahat</th>
                        <th>Pulang</th>
                        <th>Shift malam</th>
                        <th>Toleransi telat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($shifts as $shift)
                        <tr>
                            <td class="cell-title">{{ $shift->name }}</td>
                            <td class="num">{{ \Carbon\Carbon::parse($shift->start_time)->format('H:i') }}</td>
                            <td class="num">
                                {{ $shift->break_start ? \Carbon\Carbon::parse($shift->break_start)->format('H:i').' - '.\Carbon\Carbon::parse($shift->break_end)->format('H:i') : '-' }}
                            </td>
                            <td class="num">{{ \Carbon\Carbon::parse($shift->end_time)->format('H:i') }}</td>
                            <td>
                                <span class="badge {{ $shift->is_night ? 'badge-info' : 'badge-neutral' }}">{{ $shift->is_night ? 'Ya' : 'Tidak' }}</span>
                            </td>
                            <td class="num">{{ $shift->grace_late_minutes }} mnt</td>
                            <td><a href="{{ route('shifts.edit', $shift) }}" class="row-link">Ubah</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $shifts->links() }}
    @endif
</x-layouts.app>
