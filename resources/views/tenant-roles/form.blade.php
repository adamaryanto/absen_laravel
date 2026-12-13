@php($editing = $item->exists)

<x-layouts.app :title="$editing ? 'Ubah Peran' : 'Tambah Peran'">
    <x-ui.page-header
        eyebrow="Manajemen SDM"
        :title="$editing ? 'Ubah peran' : 'Tambah peran'"
        subtitle="Hak akses menentukan halaman dan aksi apa saja yang bisa dilakukan akun dengan peran ini."
    >
        <x-slot:actions>
            <a href="{{ route('tenant-roles.index') }}" class="btn btn-secondary">
                <x-icon name="arrow-left" :size="16" />
                Kembali
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <form method="POST" action="{{ $editing ? route('tenant-roles.update', $item) : route('tenant-roles.store') }}" class="space-y-5">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <x-ui.card title="Peran">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-ui.field label="Nama peran" name="name">
                    <input id="name" name="name" type="text" required maxlength="100" value="{{ old('name', $item->name) }}" class="input" placeholder="Admin Operasional">
                </x-ui.field>
                <label class="checkbox-row">
                    <input type="checkbox" name="is_admin" value="1" @checked(old('is_admin', $item->is_admin ?? false))>
                    Akses admin
                </label>
            </div>
        </x-ui.card>

        <x-ui.card title="Hak akses" subtitle="Centang aksi yang boleh dilakukan peran ini.">
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($permissions as $key => $label)
                    <label class="checkbox-row">
                        <input type="checkbox" name="permissions[]" value="{{ $key }}" @checked(in_array($key, old('permissions', $item->permissions ?? []), true))>
                        {{ $label }}
                    </label>
                @endforeach
            </div>
            @error('permissions')
                <p class="field-error" role="alert">{{ $message }}</p>
            @enderror
        </x-ui.card>

        <div class="flex flex-wrap items-center gap-2">
            <button type="submit" class="btn btn-primary">
                <x-icon name="check" :size="16" />
                Simpan peran
            </button>
            <a href="{{ route('tenant-roles.index') }}" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</x-layouts.app>
