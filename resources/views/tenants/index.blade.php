<x-layouts.app title="Kelola Tenant">
    <x-ui.page-header
        eyebrow="Platform"
        title="Kelola Tenant"
        subtitle="Setiap tenant adalah satu perusahaan dengan data yang terpisah. Pilih tenant untuk masuk ke workspace-nya."
    >
        <x-slot:actions>
            <a href="{{ route('tenants.create') }}" class="btn btn-primary">
                <x-icon name="plus" :size="16" />
                Tambah tenant
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    @if ($tenants->isEmpty())
        <x-ui.card>
            <x-ui.empty
                icon="briefcase"
                title="Belum ada tenant"
                description="Tenant dibuat otomatis saat perusahaan mendaftar, atau tambahkan dari sini."
            >
                <x-slot:actions>
                    <a href="{{ route('tenants.create') }}" class="btn btn-primary btn-sm">Tambah tenant</a>
                </x-slot:actions>
            </x-ui.empty>
        </x-ui.card>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Perusahaan</th>
                        <th>Alamat workspace</th>
                        <th>Pengguna</th>
                        <th>Karyawan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tenants as $tenant)
                        <tr>
                            <td class="cell-title">{{ $tenant->name }}</td>
                            <td class="num text-[12.5px] text-muted">/{{ $tenant->slug }}</td>
                            <td><span class="badge badge-neutral">{{ $tenant->users_count }} akun</span></td>
                            <td><span class="badge badge-neutral">{{ $tenant->employees_count }} orang</span></td>
                            <td>
                                <span class="badge {{ $tenant->is_active ? 'badge-success' : 'badge-neutral' }}">
                                    {{ $tenant->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="flex flex-wrap items-center gap-3">
                                <a href="{{ route('tenant.enter', $tenant->slug) }}" class="row-link">Masuk</a>
                                <a href="{{ route('tenants.edit', $tenant) }}" class="row-link">Ubah</a>
                                <form method="POST" action="{{ route('tenants.destroy', $tenant) }}" onsubmit="return confirm('Hapus tenant ini?')">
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
        {{ $tenants->links() }}
    @endif
</x-layouts.app>
