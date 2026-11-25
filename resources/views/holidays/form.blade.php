@php($editing = $item->exists)

<x-layouts.app :title="$editing ? 'Ubah Hari Libur' : 'Tambah Hari Libur'">
    <x-ui.page-header
        eyebrow="Kalender"
        :title="$editing ? 'Ubah hari libur' : 'Tambah hari libur'"
        subtitle="Tanggal tidak boleh bentrok dengan libur lain yang sudah ada."
    >
        <x-slot:actions>
            <a href="{{ route('holidays.index') }}" class="btn btn-secondary">
                <x-icon name="arrow-left" :size="16" />
                Kembali
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <form method="POST" action="{{ $editing ? route('holidays.update', $item) : route('holidays.store') }}" class="max-w-xl">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <x-ui.card>
            <div class="grid gap-4">
                <x-ui.field label="Tanggal" name="date">
                    <input id="date" name="date" type="date" required value="{{ old('date', $item->date?->format('Y-m-d')) }}" class="input">
                </x-ui.field>
                <x-ui.field label="Nama hari libur" name="name">
                    <input id="name" name="name" required value="{{ old('name', $item->name) }}" class="input" placeholder="Hari Raya Natal">
                </x-ui.field>
                <label class="checkbox-row">
                    <input type="checkbox" name="is_national" value="1" @checked(old('is_national', $item->is_national ?? true))>
                    Libur nasional
                </label>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-2">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="check" :size="16" />
                    Simpan
                </button>
                <a href="{{ route('holidays.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </x-ui.card>
    </form>
</x-layouts.app>
