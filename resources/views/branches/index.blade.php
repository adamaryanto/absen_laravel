<x-layouts.app title="Kantor Cabang">
    <x-ui.page-header
        eyebrow="Multi lokasi"
        title="Kantor Cabang"
        subtitle="Kelola banyak cabang dan titik lokasi. Radius geofence dipakai saat karyawan absen dari ponsel."
    >
        <x-slot:actions>
            <a href="{{ route('branches.create') }}" class="btn btn-primary">
                <x-icon name="plus" :size="16" />
                Tambah cabang
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    @if ($branches->isEmpty())
        <x-ui.card>
            <x-ui.empty
                icon="pin"
                title="Belum ada cabang"
                description="Tambahkan cabang pertama beserta titik lokasi dan radius geofence-nya."
            >
                <x-slot:actions>
                    <a href="{{ route('branches.create') }}" class="btn btn-primary btn-sm">Tambah cabang</a>
                </x-slot:actions>
            </x-ui.empty>
        </x-ui.card>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Titik lokasi</th>
                        <th>Radius</th>
                        <th>Karyawan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($branches as $branch)
                        <tr>
                            <td class="cell-title">{{ $branch->name }}</td>
                            <td>{{ $branch->address ?? '-' }}</td>
                            <td class="num text-[12.5px]">{{ $branch->latitude ? $branch->latitude.', '.$branch->longitude : 'Belum diatur' }}</td>
                            <td class="num">{{ $branch->geofence_radius_m }} m</td>
                            <td><span class="badge badge-neutral">{{ $branch->employees_count }} orang</span></td>
                            <td><a href="{{ route('branches.edit', $branch) }}" class="row-link">Ubah</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $branches->links() }}
    @endif
</x-layouts.app>
