@php($editing = $department->exists)

<x-layouts.app :title="$editing ? 'Ubah Bagian' : 'Tambah Bagian'">
    <x-ui.page-header
        eyebrow="Manajemen SDM"
        :title="$editing ? 'Ubah bagian' : 'Tambah bagian'"
        subtitle="Setiap bagian terikat ke satu cabang."
    >
        <x-slot:actions>
            <a href="{{ route('departments.index') }}" class="btn btn-secondary">
                <x-icon name="arrow-left" :size="16" />
                Kembali
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    @if ($branches->isEmpty())
        <div class="alert alert-info mb-5" role="status">
            <x-icon name="info" :size="18" />
            <span>Belum ada cabang. <a href="{{ route('branches.create') }}" class="underline font-semibold">Tambah cabang</a> terlebih dahulu sebelum membuat bagian.</span>
        </div>
    @endif

    <form method="POST" action="{{ $editing ? route('departments.update', $department) : route('departments.store') }}" class="max-w-xl">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <x-ui.card>
            <div class="grid gap-4">
                <x-ui.field label="Nama bagian" name="name">
                    <input id="name" name="name" required value="{{ old('name', $department->name) }}" class="input" placeholder="Produksi">
                </x-ui.field>
                <x-ui.field label="Cabang" name="branch_id">
                    <select id="branch_id" name="branch_id" required class="select">
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}" @selected(old('branch_id', $department->branch_id) == $branch->id)>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </x-ui.field>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-2">
                <button type="submit" class="btn btn-primary" @disabled($branches->isEmpty())>
                    <x-icon name="check" :size="16" />
                    Simpan bagian
                </button>
                <a href="{{ route('departments.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </x-ui.card>
    </form>
</x-layouts.app>
