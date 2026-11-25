<x-layouts.app title="Detail Absensi">
    <x-ui.page-header
        eyebrow="Detail absensi"
        :title="$attendance->employee->name"
        :subtitle="$attendance->date->translatedFormat('l, d F Y').' - '.($attendance->employee->department?->name ?? 'Tanpa bagian')"
    >
        <x-slot:actions>
            <a href="{{ route('attendance.index', ['date' => $attendance->date->toDateString()]) }}" class="btn btn-secondary">
                <x-icon name="arrow-left" :size="16" />
                Kembali
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid gap-5 lg:grid-cols-[1.3fr_1fr]">
        <x-ui.card title="Rincian waktu">
            <dl class="grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-[12.5px] text-muted">Masuk</dt>
                    <dd class="num mt-1 text-lg font-semibold">{{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i') : '-' }}</dd>
                </div>
                <div>
                    <dt class="text-[12.5px] text-muted">Pulang</dt>
                    <dd class="num mt-1 text-lg font-semibold">{{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : '-' }}</dd>
                </div>
                <div>
                    <dt class="text-[12.5px] text-muted">Telat</dt>
                    <dd class="num mt-1 font-semibold">{{ $attendance->late_minutes }} menit</dd>
                </div>
                <div>
                    <dt class="text-[12.5px] text-muted">Lembur</dt>
                    <dd class="num mt-1 font-semibold">{{ $attendance->overtime_minutes }} menit</dd>
                </div>
            </dl>

            @if ($attendance->notes)
                <div class="divider"></div>
                <p class="text-sm"><span class="font-semibold">Catatan:</span> {{ $attendance->notes }}</p>
            @endif
        </x-ui.card>

        <x-ui.card title="Status dan lokasi">
            <dl class="space-y-3 text-sm">
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-muted">Status</dt>
                    <dd><x-ui.status :status="$attendance->status" /></dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-muted">Keamanan</dt>
                    <dd>
                        @if ($attendance->suspicious)
                            <span class="badge badge-danger">Mencurigakan</span>
                        @else
                            <span class="badge badge-success">Normal</span>
                        @endif
                    </dd>
                </div>
                @if ($attendance->suspicious_reason)
                    <p class="text-[12.5px]" style="color: var(--danger);">{{ $attendance->suspicious_reason }}</p>
                @endif
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-muted">Radius kantor</dt>
                    <dd>
                        @if ($attendance->within_geofence === null)
                            <span class="badge badge-neutral">Tanpa GPS</span>
                        @elseif ($attendance->within_geofence)
                            <span class="badge badge-success">Di dalam</span>
                        @else
                            <span class="badge badge-danger">Di luar, perlu ditinjau</span>
                        @endif
                    </dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-muted">Shift</dt>
                    <dd class="font-medium">{{ $attendance->employee->shift?->name ?? 'Belum diatur' }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-muted">Sumber</dt>
                    <dd class="font-medium">{{ $attendance->source }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-muted">Foto masuk</dt>
                    <dd class="font-medium">{{ $attendance->check_in_photo_path ? 'Tersimpan' : 'Tidak ada' }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-muted">Foto pulang</dt>
                    <dd class="font-medium">{{ $attendance->check_out_photo_path ? 'Tersimpan' : 'Tidak ada' }}</dd>
                </div>
            </dl>

            <div class="divider"></div>
            <p class="text-[12.5px] text-muted">
                Koordinat masuk:
                <span class="num">{{ $attendance->check_in_lat ? $attendance->check_in_lat.', '.$attendance->check_in_lng : 'tidak ada GPS' }}</span>
            </p>
        </x-ui.card>
    </div>
</x-layouts.app>
