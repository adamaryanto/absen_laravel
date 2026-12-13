<x-layouts.app title="Pengaturan Situs">
    <x-ui.page-header
        eyebrow="Platform"
        title="Pengaturan Situs"
        subtitle="Konten halaman depan dan warna situs. Perubahan langsung dipakai oleh landing page."
    >
        <x-slot:actions>
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-secondary">
                <x-icon name="external" :size="16" />
                Lihat landing page
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <form method="POST" action="{{ route('site.settings.update') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        @foreach ($groups as $group)
            <x-ui.card :title="$group['label']" :subtitle="$group['hint'] ?? null">
                <div class="grid gap-4 md:grid-cols-2">
                    @foreach ($group['fields'] as $key => $field)
                        @php
                            $value = old('settings.'.$key, landing($key));
                            $wide = ($field['type'] ?? 'text') === 'textarea';
                        @endphp
                        <div class="{{ $wide ? 'md:col-span-2' : '' }}">
                            <x-ui.field
                                :label="$field['label']"
                                :name="'settings['.$key.']'"
                                :hint="$field['help'] ?? null"
                                id="field-{{ $key }}"
                            >
                                @if (($field['type'] ?? 'text') === 'textarea')
                                    <textarea id="field-{{ $key }}" name="settings[{{ $key }}]" rows="{{ $field['rows'] ?? 3 }}" class="textarea">{{ $value }}</textarea>
                                @elseif (($field['type'] ?? 'text') === 'checkbox')
                                    <select id="field-{{ $key }}" name="settings[{{ $key }}]" class="select">
                                        <option value="1" @selected($value !== '0')>Aktif</option>
                                        <option value="0" @selected($value === '0')>Nonaktif</option>
                                    </select>
                                @else
                                    <input
                                        id="field-{{ $key }}"
                                        name="settings[{{ $key }}]"
                                        type="{{ ($field['type'] ?? 'text') === 'url' ? 'url' : (($field['type'] ?? 'text') === 'email' ? 'email' : 'text') }}"
                                        value="{{ $value }}"
                                        class="input"
                                    >
                                @endif
                            </x-ui.field>
                        </div>
                    @endforeach
                </div>
            </x-ui.card>
        @endforeach

        <x-ui.card title="Warna situs" subtitle="Nilai bawaan mengikuti palet aplikasi Absenku.">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($palette as $key => $field)
                    @php
                        $value = old('settings.'.$key, landing($key));
                        if (! preg_match('/^#[0-9a-fA-F]{6}$/', (string) $value)) {
                            $value = $field['default'] ?? '#4353C7';
                        }
                    @endphp
                    <x-ui.field :label="$field['label']" :name="'settings['.$key.']'" id="field-{{ $key }}">
                        <div class="flex items-center gap-3">
                            <input id="field-{{ $key }}" name="settings[{{ $key }}]" type="color" value="{{ $value }}" class="h-11 w-14 rounded-lg border p-1" style="border-color: var(--border-strong); background: var(--surface);">
                            <input type="text" value="{{ $value }}" class="input num" disabled>
                        </div>
                    </x-ui.field>
                @endforeach
            </div>
        </x-ui.card>

        <x-ui.card title="Ganti gambar" subtitle="Kosongkan jika tidak ingin mengganti. Format gambar, maksimal 2 MB per file.">
            <div class="grid gap-5 md:grid-cols-3">
                @foreach ([
                    'brand_mark' => 'Brand mark',
                    'favicon' => 'Favicon',
                    'logo' => 'Logo pratinjau',
                ] as $input => $label)
                    <div class="field">
                        <span class="field-label">{{ $label }}</span>
                        @php($current = landing($input === 'brand_mark' ? 'brand_mark_path' : ($input === 'favicon' ? 'favicon_path' : 'logo_path')))
                        @if ($current)
                            <img src="{{ landing_media($current) }}" alt="Pratinjau {{ $label }}" width="64" height="64" class="mb-2 h-16 w-16 rounded-lg border object-contain p-1" style="border-color: var(--border);">
                        @endif
                        <input id="upload-{{ $input }}" name="{{ $input }}" type="file" accept="image/*" class="input" style="padding: 9px 12px;">
                    </div>
                @endforeach
            </div>
        </x-ui.card>

        <div class="flex flex-wrap items-center gap-2">
            <button type="submit" class="btn btn-primary">
                <x-icon name="check" :size="16" />
                Simpan pengaturan situs
            </button>
            <a href="{{ route('dashboard') }}" class="btn btn-ghost">Kembali</a>
        </div>
    </form>
</x-layouts.app>
