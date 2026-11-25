<x-layouts.app title="Riwayat Absensi">
    <x-ui.page-header
        eyebrow="Employee self service"
        title="Absensi Saya"
        subtitle="Catat kehadiran hari ini dan lihat riwayat absensi Anda."
    />

    <livewire:attendance-check-in />

    <div class="mt-5">
        <x-ui.card title="Riwayat absensi" :padded="false">
            @if ($rows->isEmpty())
                <x-ui.empty
                    icon="list"
                    title="Belum ada catatan absensi"
                    description="Absensi yang Anda catat akan muncul di sini."
                />
            @else
                <div class="table-wrap" style="border: none; border-radius: 0;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Masuk</th>
                                <th>Pulang</th>
                                <th>Telat</th>
                                <th>Lembur</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $attendance)
                                <tr>
                                    <td class="whitespace-nowrap">{{ $attendance->date->translatedFormat('d M Y') }}</td>
                                    <td class="num">{{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i') : '-' }}</td>
                                    <td class="num">{{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : '-' }}</td>
                                    <td class="num">{{ $attendance->late_minutes }} mnt</td>
                                    <td class="num">{{ $attendance->overtime_minutes }} mnt</td>
                                    <td><x-ui.status :status="$attendance->status" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-5">{{ $rows->links() }}</div>
            @endif
        </x-ui.card>
    </div>
</x-layouts.app>
