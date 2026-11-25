<x-layouts.app title="Pengumuman">
    <x-ui.page-header
        eyebrow="Employee self service"
        title="Pengumuman"
        subtitle="Informasi dari HR dan manajemen untuk Anda."
    />

    @if ($items->isEmpty())
        <x-ui.card>
            <x-ui.empty
                icon="megaphone"
                title="Belum ada pengumuman untuk Anda"
                description="Pengumuman baru akan muncul di sini setelah diterbitkan HR."
            />
        </x-ui.card>
    @else
        <div class="space-y-4">
            @foreach ($items as $announcement)
                <x-ui.card>
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <h2 class="card-title">{{ $announcement->title }}</h2>
                        <span class="text-[12px] text-subtle">{{ $announcement->published_at?->translatedFormat('d M Y') }}</span>
                    </div>
                    <p class="mt-3 text-sm text-muted" style="white-space: pre-line;">{{ $announcement->body }}</p>
                </x-ui.card>
            @endforeach
        </div>
        {{ $items->links() }}
    @endif
</x-layouts.app>
