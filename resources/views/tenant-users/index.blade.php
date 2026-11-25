<x-layouts.app title="Pengguna Perusahaan">
    <x-ui.page-header
        eyebrow="Manajemen SDM"
        title="Pengguna Perusahaan"
        subtitle="Buat akun untuk admin, HR, owner, atau peran lain sesuai struktur perusahaan Anda. Data mereka hanya berlaku di tenant ini."
    >
        <x-slot:actions>
            <a href="{{ route('tenant-users.create') }}" class="btn btn-primary">
                <x-icon name="plus" :size="16" />
                Tambah pengguna
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    @if ($users->isEmpty())
        <x-ui.card>
            <x-ui.empty
                icon="users"
                title="Belum ada pengguna di tenant ini"
                description="Tambahkan admin, HR, owner, atau karyawan agar bisa masuk ke workspace perusahaan ini."
            >
                <x-slot:actions>
                    <a href="{{ route('tenant-users.create') }}" class="btn btn-primary btn-sm">Tambah pengguna</a>
                </x-slot:actions>
            </x-ui.empty>
        </x-ui.card>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Akses admin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                                    <span class="cell-title">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge badge-neutral">{{ $user->tenantRole?->name ?? $user->role }}</span></td>
                            <td>
                                <span class="badge {{ $user->is_admin || $user->is_platform_admin ? 'badge-success' : 'badge-neutral' }}">
                                    {{ $user->is_admin || $user->is_platform_admin ? 'Ya' : 'Tidak' }}
                                </span>
                            </td>
                            <td class="flex flex-wrap items-center gap-3">
                                <a href="{{ route('tenant-users.edit', $user) }}" class="row-link">Ubah</a>
                                <form method="POST" action="{{ route('tenant-users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini?')">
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
        {{ $users->links() }}
    @endif
</x-layouts.app>
