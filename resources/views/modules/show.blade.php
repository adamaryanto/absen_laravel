@php
    $title = $module['title'];
@endphp

<x-layouts.app :title="$title">
    <x-ui.page-header
        :eyebrow="$module['category']"
        :title="$title"
        subtitle="Modul ini termasuk dalam rencana produk. Tampilan dan navigasinya sudah disiapkan, backend-nya menyusul."
    >
        <x-slot:actions>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <x-icon name="arrow-left" :size="16" />
                Kembali ke dashboard
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid gap-5 lg:grid-cols-[1.4fr_1fr]">
        <section class="card card-pad">
            <div class="flex flex-wrap items-start gap-4">
                <span class="stat-icon" style="width: 52px; height: 52px; border-radius: 14px;">
                    <x-icon :name="$module['icon']" :size="24" />
                </span>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-lg font-bold">{{ $module['title'] }}</h2>
                        <span class="badge badge-warning">Segera hadir</span>
                    </div>
                    <p class="text-muted mt-2 text-sm">{{ $module['summary'] }}</p>
                </div>
            </div>

            <div class="divider"></div>

            <h3 class="section-title">Yang akan tersedia</h3>
            <ul class="space-y-3">
                @foreach ($module['capabilities'] as $capability)
                    <li class="flex items-start gap-3 text-sm">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full" style="background: var(--primary);"></span>
                        <span>{{ $capability }}</span>
                    </li>
                @endforeach
            </ul>
        </section>

        <aside class="space-y-5">
            <div class="card card-pad">
                <h3 class="section-title">Status modul</h3>
                <dl class="space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-muted">Status</dt>
                        <dd><span class="badge badge-warning">Belum aktif</span></dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-muted">Kategori</dt>
                        <dd class="font-medium">{{ $module['category'] }}</dd>
                    </div>
                </dl>
            </div>

            <div class="muted-box">
                <p class="font-semibold" style="color: var(--text);">Catatan jujur</p>
                <p class="mt-1">Halaman ini belum memproses data. Dibuat agar menu tidak menuju halaman kosong, dan agar Anda tahu modul apa saja yang sudah direncanakan.</p>
            </div>
        </aside>
    </div>
</x-layouts.app>
