<x-layouts.app title="Bagian dan Departemen">
    <x-ui.page-header
        eyebrow="Manajemen SDM"
        title="Bagian dan Departemen"
        subtitle="Bagian dipakai untuk menempatkan karyawan dan menyusun laporan per departemen."
    >
        <x-slot:actions>
            <a href="{{ route('departments.create') }}" class="btn btn-primary">
                <x-icon name="plus" :size="16" />
                Tambah bagian
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    @if ($departments->isEmpty())
        <x-ui.card>
            <x-ui.empty
                icon="list"
                title="Belum ada bagian"
                description="Buat bagian pertama, misalnya Produksi, HRD, atau Keuangan."
            >
                <x-slot:actions>
                    <a href="{{ route('departments.create') }}" class="btn btn-primary btn-sm">Tambah bagian</a>
                    <a href="{{ route('branches.index') }}" class="btn btn-secondary btn-sm">Lihat cabang</a>
                </x-slot:actions>
            </x-ui.empty>
        </x-ui.card>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Bagian</th>
                        <th>Cabang</th>
                        <th>Karyawan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($departments as $department)
                        <tr>
                            <td class="cell-title">{{ $department->name }}</td>
                            <td>{{ $department->branch?->name ?? '-' }}</td>
                            <td><span class="badge badge-neutral">{{ $department->employees_count }} orang</span></td>
                            <td class="flex flex-wrap items-center gap-3">
                                <a href="{{ route('departments.edit', $department) }}" class="row-link">Ubah</a>
                                <form method="POST" action="{{ route('departments.destroy', $department) }}" onsubmit="return confirm('Hapus bagian ini?')">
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
        {{ $departments->links() }}
    @endif
</x-layouts.app>
