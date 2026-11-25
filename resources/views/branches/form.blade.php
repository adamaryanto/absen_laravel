@php($editing = $branch->exists)

<x-layouts.app :title="$editing ? 'Ubah Cabang' : 'Tambah Cabang'">
    <x-ui.page-header
        eyebrow="Multi lokasi"
        :title="$editing ? 'Ubah cabang' : 'Tambah cabang'"
        subtitle="Titik lokasi dan radius dipakai untuk memeriksa apakah absensi berada di area kantor."
    >
        <x-slot:actions>
            <a href="{{ route('branches.index') }}" class="btn btn-secondary">
                <x-icon name="arrow-left" :size="16" />
                Kembali
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <form method="POST" action="{{ $editing ? route('branches.update', $branch) : route('branches.store') }}" class="max-w-2xl">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <x-ui.card>
            <div class="grid gap-4">
                <x-ui.field label="Nama cabang" name="name">
                    <input id="name" name="name" required value="{{ old('name', $branch->name) }}" class="input" placeholder="Kantor Pusat">
                </x-ui.field>
                <x-ui.field label="Alamat" name="address">
                    <div class="relative" data-geocode-wrap data-geocode-url="{{ route('geocode.search') }}">
                        <input id="address" name="address" value="{{ old('address', $branch->address) }}" class="input" placeholder="Cari alamat kantor" autocomplete="off" data-geocode-input>
                        <div class="geocode-suggestions" data-geocode-list hidden></div>
                    </div>
                </x-ui.field>

                <div>
                    <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                        <p class="field-label" style="margin: 0;">Titik lokasi kantor</p>
                        <button type="button" id="branch-locate" class="btn btn-secondary btn-sm">
                            <x-icon name="pin" :size="16" />
                            Gunakan lokasi saya
                        </button>
                    </div>
                    <div id="branch-map" class="rounded-xl border" style="height: 320px;" aria-label="Peta lokasi cabang"></div>
                    <p class="field-hint mt-2">Klik peta atau geser marker untuk menentukan titik. Koordinat akan terisi otomatis.</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-ui.field label="Latitude" name="latitude">
                        <input id="latitude" name="latitude" type="number" step="0.0000001" value="{{ old('latitude', $branch->latitude) }}" class="input num" placeholder="-6.2088000">
                    </x-ui.field>
                    <x-ui.field label="Longitude" name="longitude">
                        <input id="longitude" name="longitude" type="number" step="0.0000001" value="{{ old('longitude', $branch->longitude) }}" class="input num" placeholder="106.8456000">
                    </x-ui.field>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-ui.field label="Radius geofence (meter)" name="geofence_radius_m">
                        <input id="geofence_radius_m" name="geofence_radius_m" type="number" min="50" max="5000" value="{{ old('geofence_radius_m', $branch->geofence_radius_m ?? 200) }}" class="input num">
                    </x-ui.field>
                    <x-ui.field label="Telepon" name="phone">
                        <input id="phone" name="phone" value="{{ old('phone', $branch->phone) }}" class="input">
                    </x-ui.field>
                </div>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-2">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="check" :size="16" />
                    Simpan cabang
                </button>
                <a href="{{ route('branches.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </x-ui.card>
    </form>
</x-layouts.app>
