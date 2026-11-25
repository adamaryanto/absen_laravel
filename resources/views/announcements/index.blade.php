<x-layouts.app title="Berita dan Pengumuman">
    <x-ui.page-header
        eyebrow="Komunikasi internal"
        title="Berita dan Pengumuman"
        subtitle="Terbitkan informasi untuk semua karyawan atau hanya satu cabang."
    >
        <x-slot:actions>
            <a href="{{ route('announcements.create') }}" class="btn btn-primary">
                <x-icon name="plus" :size="16" />
                Buat pengumuman
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    @if ($items->isEmpty())
        <x-ui.card>
            <x-ui.empty
                icon="megaphone"
                title="Belum ada pengumuman"
                description="Buat pengumuman pertama untuk seluruh karyawan atau satu cabang."
            >
                <x-slot:actions>
                    <a href="{{ route('announcements.create') }}" class="btn btn-primary btn-sm">Buat pengumuman</a>
                </x-slot:actions>
            </x-ui.empty>
        </x-ui.card>
    @else
        <div class="space-y-4">
            @foreach ($items as $announcement)
                <x-ui.card>
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h2 class="card-title">{{ $announcement->title }}</h2>
                            <p class="card-sub">{{ $announcement->published_at?->translatedFormat('d M Y') }} &middot; oleh {{ $announcement->author->name }}</p>
                        </div>
                        <span class="badge {{ $announcement->branch_id ? 'badge-info' : 'badge-neutral' }}">
                            {{ $announcement->branch?->name ?? 'Semua cabang' }}
                        </span>
                    </div>
                    <p class="mt-3 text-sm text-muted" style="white-space: pre-line;">{{ $announcement->body }}</p>
                    <div class="divider" style="margin: 14px 0;"></div>
                    <div class="flex flex-wrap items-center gap-3 no-print">
                        <a href="{{ route('announcements.edit', $announcement) }}" class="row-link text-[13px]">Ubah</a>
                        <form method="POST" action="{{ route('announcements.destroy', $announcement) }}" onsubmit="return confirm('Hapus pengumuman ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-semibold" style="color: var(--danger); background: none; border: none; font-size: 13px;">Hapus</button>
                        </form>
                    </div>
                </x-ui.card>
            @endforeach
        </div>
        {{ $items->links() }}
    @endif
</x-layouts.app>
