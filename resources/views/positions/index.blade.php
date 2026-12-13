<x-layouts.app title="Manajemen Jabatan">
    <x-ui.page-header
        eyebrow="Manajemen SDM"
        title="Manajemen Jabatan"
        subtitle="Struktur jabatan dan atasan. Jabatan yang masih dipakai karyawan tidak bisa dihapus."
    >
        <x-slot:actions>
            <a href="{{ route('positions.create') }}" class="btn btn-primary">
                <x-icon name="plus" :size="16" />
                Tambah jabatan
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    @if ($rows->isEmpty())
        <x-ui.card>
            <x-ui.empty
                icon="briefcase"
                title="Belum ada jabatan"
                description="Susun daftar jabatan agar karyawan bisa dipetakan ke struktur organisasi."
            >
                <x-slot:actions>
                    <a href="{{ route('positions.create') }}" class="btn btn-primary btn-sm">Tambah jabatan</a>
                </x-slot:actions>
            </x-ui.empty>
        </x-ui.card>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama jabatan</th>
                        <th>Level</th>
                        <th>Atasan</th>
                        <th>Karyawan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td class="cell-title">{{ $row->name }}</td>
                            <td>{{ $row->level }}</td>
                            <td>{{ $row->parent->name ?? '-' }}</td>
                            <td>{{ $row->employees_count }}</td>
                            <td>
                                <div class="flex flex-wrap items-center gap-3">
                                    <a href="{{ route('positions.edit', $row) }}" class="row-link">Ubah</a>
                                    <form method="POST" action="{{ route('positions.destroy', $row) }}" onsubmit="return confirm('Hapus jabatan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="row-link" style="color: var(--danger);">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $rows->links() }}
    @endif
</x-layouts.app>
