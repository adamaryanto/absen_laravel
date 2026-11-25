<x-layouts.app title="Kalender Libur">
    <x-ui.page-header
        eyebrow="Kalender"
        title="Kalender Libur"
        subtitle="Daftar hari libur nasional dan libur khusus perusahaan. Dipakai saat menyusun jadwal dan rekap kehadiran."
    >
        <x-slot:actions>
            <a href="{{ route('holidays.create') }}" class="btn btn-primary">
                <x-icon name="plus" :size="16" />
                Tambah hari libur
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    @if ($items->isEmpty())
        <x-ui.card>
            <x-ui.empty
                icon="calendar"
                title="Belum ada hari libur yang diatur"
                description="Tambahkan libur nasional atau libur perusahaan agar kalender tetap lengkap."
            >
                <x-slot:actions>
                    <a href="{{ route('holidays.create') }}" class="btn btn-primary btn-sm">Tambah hari libur</a>
                </x-slot:actions>
            </x-ui.empty>
        </x-ui.card>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama</th>
                        <th>Jenis</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $holiday)
                        <tr>
                            <td class="whitespace-nowrap">{{ $holiday->date->translatedFormat('d F Y') }}</td>
                            <td class="cell-title">{{ $holiday->name }}</td>
                            <td>
                                <span class="badge {{ $holiday->is_national ? 'badge-info' : 'badge-neutral' }}">
                                    {{ $holiday->is_national ? 'Libur nasional' : 'Libur perusahaan' }}
                                </span>
                            </td>
                            <td class="flex flex-wrap items-center gap-3">
                                <a href="{{ route('holidays.edit', $holiday) }}" class="row-link">Ubah</a>
                                <form method="POST" action="{{ route('holidays.destroy', $holiday) }}" onsubmit="return confirm('Hapus hari libur ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-semibold" style="color: var(--danger); background: none; border: none; font-size: 13.5px;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $items->links() }}
    @endif
</x-layouts.app>
