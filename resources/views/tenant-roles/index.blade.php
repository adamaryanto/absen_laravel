<x-layouts.app title="Peran dan Hak Akses">
    <x-ui.page-header
        eyebrow="Manajemen SDM"
        title="Peran dan hak akses"
        subtitle="Buat peran, tentukan hak aksesnya, lalu hapus bila sudah tidak dipakai. Peran yang masih dipakai akun tidak bisa dihapus."
    >
        <x-slot:actions>
            <a href="{{ route('tenant-roles.create') }}" class="btn btn-primary">
                <x-icon name="plus" :size="16" />
                Tambah peran
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    @if ($roles->isEmpty())
        <x-ui.card>
            <x-ui.empty
                icon="shield"
                title="Belum ada peran"
                description="Buat peran pertama untuk menentukan hak akses akun di perusahaan ini."
            >
                <x-slot:actions>
                    <a href="{{ route('tenant-roles.create') }}" class="btn btn-primary btn-sm">Tambah peran</a>
                </x-slot:actions>
            </x-ui.empty>
        </x-ui.card>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama peran</th>
                        <th>Akses admin</th>
                        <th>Hak akses</th>
                        <th>Akun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $role)
                        <tr>
                            <td class="cell-title">{{ $role->name }}</td>
                            <td>
                                <span class="badge {{ $role->is_admin ? 'badge-success' : 'badge-neutral' }}">
                                    {{ $role->is_admin ? 'Ya' : 'Tidak' }}
                                </span>
                            </td>
                            <td>{{ count($role->permissions ?? []) }} hak akses</td>
                            <td>{{ $role->users_count }} akun</td>
                            <td>
                                <div class="flex flex-wrap items-center gap-3">
                                    <a href="{{ route('tenant-roles.edit', $role) }}" class="row-link">Ubah</a>
                                    <form method="POST" action="{{ route('tenant-roles.destroy', $role) }}" onsubmit="return confirm('Hapus peran ini?')">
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
    @endif
</x-layouts.app>
