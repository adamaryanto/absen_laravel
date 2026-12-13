<x-layouts.app title="Data Karyawan">
    <x-ui.page-header
        eyebrow="HRIS"
        title="Data Karyawan"
        subtitle="Satu data karyawan dipakai untuk absensi, cuti, shift, dan payroll. Cari, filter, atau tambahkan karyawan baru."
    >
        <x-slot:actions>
            @if (auth()->user()->hasPermission('tenant_roles'))
                <a href="{{ route('tenant-roles.index') }}" class="btn btn-secondary">
                    <x-icon name="users" :size="16" />
                    Kelola peran
                </a>
            @endif
            <a href="{{ route('departments.index') }}" class="btn btn-secondary">
                <x-icon name="list" :size="16" />
                Kelola bagian
            </a>
            @if (auth()->user()->hasPermission('employees.manage'))
                <a href="{{ route('employees.create') }}" class="btn btn-primary">
                    <x-icon name="plus" :size="16" />
                    Tambah karyawan
                </a>
            @endif
        </x-slot:actions>
    </x-ui.page-header>

    <livewire:employee-manager />
</x-layouts.app>
