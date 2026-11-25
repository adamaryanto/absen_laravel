@php($editing = $item->exists)

<x-layouts.app :title="$editing ? 'Ubah Pengumuman' : 'Buat Pengumuman'">
    <x-ui.page-header
        eyebrow="Komunikasi internal"
        :title="$editing ? 'Ubah pengumuman' : 'Buat pengumuman'"
        subtitle="Pilih semua cabang atau satu cabang sebagai tujuan pengumuman."
    >
        <x-slot:actions>
            <a href="{{ route('announcements.index') }}" class="btn btn-secondary">
                <x-icon name="arrow-left" :size="16" />
                Kembali
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <form method="POST" action="{{ $editing ? route('announcements.update', $item) : route('announcements.store') }}" class="max-w-2xl">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <x-ui.card>
            <div class="grid gap-4">
                <x-ui.field label="Judul" name="title">
                    <input id="title" name="title" required value="{{ old('title', $item->title) }}" class="input" placeholder="Judul pengumuman">
                </x-ui.field>
                <x-ui.field label="Isi pengumuman" name="body">
                    <textarea id="body" name="body" required rows="6" class="textarea" placeholder="Tuliskan informasi yang ingin disampaikan">{{ old('body', $item->body) }}</textarea>
                </x-ui.field>
                <x-ui.field label="Cabang tujuan" name="branch_id" hint="Kosongkan untuk mengirim ke semua cabang.">
                    <select id="branch_id" name="branch_id" class="select">
                        <option value="">Semua cabang</option>
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}" @selected(old('branch_id', $item->branch_id) == $branch->id)>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </x-ui.field>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-2">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="check" :size="16" />
                    Terbitkan pengumuman
                </button>
                <a href="{{ route('announcements.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </x-ui.card>
    </form>
</x-layouts.app>
