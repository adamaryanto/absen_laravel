<x-layouts.app title="Keamanan Perangkat">
    @php
        $statusClass = [
            'disetujui' => 'badge-success',
            'menunggu' => 'badge-warning',
            'ditolak' => 'badge-danger',
            'dicabut' => 'badge-neutral',
        ];
    @endphp
    <x-ui.page-header
        eyebrow="Keamanan dan sistem"
        title="Keamanan Perangkat"
        subtitle="Perangkat yang terikat ke akun dan absensi yang ditandai. Browser tidak bisa membaca aplikasi GPS palsu secara langsung, jadi yang ditampilkan di sini adalah gejala yang tercatat saat absen."
    >
        <x-slot:actions>
            <a href="{{ route('device-security.index') }}" class="btn btn-secondary">Perangkat</a>
            <a href="{{ route('device-security.index', ['reviewed' => '1']) }}" class="btn btn-secondary">
                @if ($showReviewed) Semua @else Termasuk ditinjau @endif
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.card title="Perangkat yang teramati" :subtitle="'Jumlah perangkat: '.$devices->count()" class="mb-5">
        @if ($devices->isEmpty())
            <x-ui.empty
                icon="shield"
                title="Belum ada perangkat tercatat"
                description="Perangkat muncul setelah karyawan absen dengan pengenal perangkat dari browser."
            />
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Karyawan</th>
                            <th>Perangkat</th>
                            <th>Status</th>
                            <th>Terlihat pertama</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($devices as $device)
                            <tr>
                                <td class="cell-title">{{ $device->user->employee->name ?? $device->user->name }}</td>
                                <td><span class="num" title="{{ $device->device_id }}">{{ substr($device->device_id, 0, 12) }}</span></td>
                                <td>
                                    <span class="badge {{ $statusClass[$device->status] ?? 'badge-neutral' }}">{{ ucfirst($device->status) }}</span>
                                </td>
                                <td class="whitespace-nowrap">{{ $device->first_seen_at?->translatedFormat('d F Y H:i') ?? '-' }}</td>
                                <td>
                                    <div class="flex flex-wrap items-center gap-3">
                                        @if ($device->status !== 'disetujui')
                                            <form method="POST" action="{{ route('device-security.approve', $device) }}">
                                                @csrf
                                                <button type="submit" class="row-link">Setujui</button>
                                            </form>
                                        @endif
                                        @if (! in_array($device->status, ['ditolak', 'dicabut'], true))
                                            <form method="POST" action="{{ route('device-security.reject', $device) }}">
                                                @csrf
                                                <button type="submit" class="row-link" style="color: var(--danger);">Tolak</button>
                                            </form>
                                        @endif
                                        @if ($device->status === 'disetujui')
                                            <form method="POST" action="{{ route('device-security.revoke', $device) }}">
                                                @csrf
                                                <button type="submit" class="row-link">Cabut ikatan</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-ui.card>

    <x-ui.card title="Absensi mencurigakan" subtitle="Maksimal 20 catatan terbaru.">
        @if ($flags->isEmpty())
            <x-ui.empty
                icon="check-circle"
                title="{{ $showReviewed ? 'Belum ada absensi yang ditandai' : 'Semua tanda sudah ditinjau' }}"
                description="Tanda muncul saat akurasi GPS, kecepatan, waktu titik, perpindahan, atau perangkat tidak sesuai."
            />
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Karyawan</th>
                            <th>Alasan</th>
                            <th>Tinjauan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($flags as $flag)
                            <tr>
                                <td class="whitespace-nowrap">{{ $flag->date->translatedFormat('d F Y') }}</td>
                                <td class="cell-title">{{ $flag->employee->name }}</td>
                                <td>{{ $flag->suspicious_reason }}</td>
                                <td>
                                    @if ($flag->suspicious_reviewed_at)
                                        <span class="badge badge-success">Ditinjau</span>
                                        @if ($flag->suspicious_review_note)
                                            <p class="text-muted mt-1 text-sm">{{ $flag->suspicious_review_note }}</p>
                                        @endif
                                    @else
                                        <form method="POST" action="{{ route('device-security.review', $flag) }}" class="flex flex-wrap items-center gap-2">
                                            @csrf
                                            <input type="text" name="suspicious_review_note" maxlength="500" placeholder="Catatan tinjauan" aria-label="Catatan tinjauan" class="input w-48">
                                            <button type="submit" class="row-link">Tandai ditinjau</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-ui.card>
</x-layouts.app>
