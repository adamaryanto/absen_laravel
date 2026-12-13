@php($editing = $item->exists)

<x-layouts.app :title="$editing ? 'Ubah Jabatan' : 'Tambah Jabatan'">
    <x-ui.page-header
        eyebrow="Manajemen SDM"
        :title="$editing ? 'Ubah jabatan' : 'Tambah jabatan'"
        subtitle="Level dipakai untuk mengurutkan struktur, atasan dipakai untuk hierarki."
    >
        <x-slot:actions>
            <a href="{{ route('positions.index') }}" class="btn btn-secondary">
                <x-icon name="arrow-left" :size="16" />
                Kembali
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <form method="POST" action="{{ $editing ? route('positions.update', $item) : route('positions.store') }}" class="max-w-xl">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <x-ui.card>
            <div class="grid gap-4">
                <x-ui.field label="Nama jabatan" name="name">
                    <input id="name" name="name" type="text" required maxlength="255" value="{{ old('name', $item->name) }}" class="input" placeholder="Kepala Bagian Produksi">
                </x-ui.field>
                <x-ui.field label="Level" name="level" hint="Mulai dari 1 untuk level tertinggi.">
                    <input id="level" name="level" type="number" min="1" max="20" required value="{{ old('level', $item->level ?? 1) }}" class="input">
                </x-ui.field>
                <x-ui.field label="Atasan" name="parent_id">
                    <select id="parent_id" name="parent_id" class="select">
                        <option value="">Tidak ada</option>
                        @foreach ($positions as $position)
                            @continue($editing && $position->id === $item->id)
                            <option value="{{ $position->id }}" @selected(old('parent_id', $item->parent_id) == $position->id)>{{ $position->name }}</option>
                        @endforeach
                    </select>
                </x-ui.field>
                <x-ui.field label="Keterangan" name="description">
                    <textarea id="description" name="description" rows="3" maxlength="1000" class="input" placeholder="Tugas utama jabatan ini">{{ old('description', $item->description) }}</textarea>
                </x-ui.field>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-2">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="check" :size="16" />
                    Simpan
                </button>
                <a href="{{ route('positions.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </x-ui.card>
    </form>
</x-layouts.app>
