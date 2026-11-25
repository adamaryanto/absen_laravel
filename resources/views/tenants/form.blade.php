@php($editing = $tenant->exists)

<x-layouts.app :title="$editing ? 'Ubah Tenant' : 'Tambah Tenant'">
    <x-ui.page-header
        eyebrow="Platform"
        :title="$editing ? 'Ubah tenant' : 'Tambah tenant'"
        subtitle="Slug alamat workspace dibuat otomatis dari nama perusahaan."
    >
        <x-slot:actions>
            <a href="{{ route('tenants.index') }}" class="btn btn-secondary">
                <x-icon name="arrow-left" :size="16" />
                Kembali
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <form method="POST" action="{{ $editing ? route('tenants.update', $tenant) : route('tenants.store') }}" class="max-w-xl">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <x-ui.card>
            <div class="grid gap-4">
                <x-ui.field label="Nama perusahaan" name="name" :hint="$editing ? 'Nama perusahaan tidak dapat diubah.' : null">
                    <input id="name" name="name" required value="{{ old('name', $tenant->name) }}" class="input" @readonly($editing) placeholder="PT Nama Perusahaan">
                </x-ui.field>
                <x-ui.field label="Nomor telepon" name="phone">
                    <input id="phone" name="phone" value="{{ old('phone', $tenant->phone) }}" class="input">
                </x-ui.field>
                <label class="checkbox-row">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $tenant->is_active ?? true))>
                    Tenant aktif
                </label>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-2">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="check" :size="16" />
                    Simpan tenant
                </button>
                <a href="{{ route('tenants.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </x-ui.card>
    </form>
</x-layouts.app>
