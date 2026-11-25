<div>
    <input type="hidden" wire:model="deviceId" id="device-id-field">

    @if ($message)
        <div class="alert alert-success mb-4" role="status">
            <x-icon name="check-circle" :size="18" />
            <span>{{ $message }}</span>
        </div>
    @endif

    @if ($error)
        <div class="alert alert-error mb-4" role="alert">
            <x-icon name="alert" :size="18" />
            <span>{{ $error }}</span>
        </div>
    @endif

    <p wire:loading wire:target="checkIn,checkOut" class="text-muted mb-4 text-sm" role="status">Menyimpan absensi, mohon tunggu.</p>

    @if (! $employee)
        <x-ui.card>
            <x-ui.empty
                icon="user"
                title="Akun ini belum terhubung ke data karyawan"
                description="Minta Admin HR menghubungkan akun Anda ke data karyawan sebelum melakukan absensi."
            />
        </x-ui.card>
    @else
        <div class="grid gap-5 lg:grid-cols-[1.25fr_1fr]">
            <x-ui.card :title="$today && $today->check_out ? 'Absensi hari ini selesai' : 'Catat kehadiran'">
                @if ($today && $today->check_in && ! $today->check_out)
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="avatar avatar-lg">{{ mb_strtoupper(mb_substr($employee->name, 0, 1)) }}</span>
                        <div>
                            <p class="cell-title">Sudah absen masuk pukul <span class="num">{{ \Carbon\Carbon::parse($today->check_in)->format('H:i') }}</span></p>
                            <p class="text-[13px] text-muted">
                                {{ $today->within_geofence === null ? 'GPS tidak dikirim saat absen masuk' : ($today->within_geofence ? 'Di dalam radius kantor' : 'Di luar radius kantor, perlu ditinjau admin') }}
                                @if ($today->late_minutes > 0)
                                    &middot; telat {{ $today->late_minutes }} menit
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="muted-box mt-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="font-semibold" style="color: var(--text);">Lokasi pulang</span>
                            <span id="lokasi-status" class="badge badge-neutral">Belum diambil</span>
                        </div>
                        <p id="lokasi-info" class="mt-2 text-[13px]">Ambil lokasi sebelum absen pulang.</p>
                        <button type="button" onclick="ambilLokasi()" class="btn btn-secondary btn-sm mt-3">
                            <x-icon name="pin" :size="16" />
                            Ambil lokasi saya
                        </button>
                        <input type="hidden" wire:model="latitude" id="lat-field">
                        <input type="hidden" wire:model="longitude" id="lng-field">
                        <input type="hidden" wire:model="accuracy" id="gps-accuracy">
                        <input type="hidden" wire:model="speed" id="gps-speed">
                        <input type="hidden" wire:model="recordedAt" id="gps-time">
                    </div>

                    <div class="divider"></div>

                    <div class="field">
                        <span class="field-label">Foto pulang (wajib)</span>
                        <button type="button" onclick="bukaKamera()" class="btn btn-secondary btn-sm" style="width: fit-content;">
                            <x-icon name="camera" :size="16" />
                            Buka kamera
                        </button>
                        <p class="field-hint">Foto diambil langsung dari kamera, tidak bisa dipilih dari galeri.</p>
                        @if ($photo)
                            <img src="{{ $photo->temporaryUrl() }}" alt="Pratinjau foto absen pulang" width="180" height="135" class="mt-2 rounded-xl border" style="object-fit: cover; border-color: var(--border);">
                        @endif
                    </div>

                    <button type="button" wire:click="checkOut" wire:loading.attr="disabled" class="btn btn-success btn-block mt-4">
                        <x-icon name="logout" :size="17" />
                        Absen pulang
                    </button>
                @elseif ($today && $today->check_out)
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="avatar avatar-lg" style="background: var(--success-soft); color: var(--success);"><x-icon name="check" :size="22" /></span>
                        <div>
                            <p class="cell-title">Absensi hari ini lengkap</p>
                            <p class="text-[13px] text-muted">
                                Masuk <span class="num">{{ \Carbon\Carbon::parse($today->check_in)->format('H:i') }}</span>,
                                pulang <span class="num">{{ \Carbon\Carbon::parse($today->check_out)->format('H:i') }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="stat-grid mt-5">
                        <x-ui.stat label="Telat" :value="$today->late_minutes.' mnt'" />
                        <x-ui.stat label="Lembur" :value="$today->overtime_minutes.' mnt'" />
                    </div>

                    <a href="{{ route('ess.attendance') }}" class="btn btn-secondary btn-block mt-5">Lihat riwayat absensi</a>
                @else
                    <p class="text-muted text-sm">Aktifkan GPS dan ambil foto dari kamera sebelum absen masuk. Keduanya wajib.</p>

                    <div class="muted-box mt-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="font-semibold" style="color: var(--text);">Lokasi GPS</span>
                            <span id="lokasi-status" class="badge badge-neutral">Belum diambil</span>
                        </div>
                        <p id="lokasi-info" class="mt-2 text-[13px]">Lokasi dipakai untuk memeriksa apakah Anda berada di radius kantor.</p>
                        <button type="button" onclick="ambilLokasi()" class="btn btn-secondary btn-sm mt-3">
                            <x-icon name="pin" :size="16" />
                            Ambil lokasi saya
                        </button>
                        <input type="hidden" wire:model="latitude" id="lat-field">
                        <input type="hidden" wire:model="longitude" id="lng-field">
                        <input type="hidden" wire:model="accuracy" id="gps-accuracy">
                        <input type="hidden" wire:model="speed" id="gps-speed">
                        <input type="hidden" wire:model="recordedAt" id="gps-time">
                    </div>

                    <div class="field mt-4">
                        <span class="field-label">Foto masuk (wajib)</span>
                        <button type="button" onclick="bukaKamera()" class="btn btn-secondary btn-sm" style="width: fit-content;">
                            <x-icon name="camera" :size="16" />
                            Buka kamera
                        </button>
                        <p class="field-hint">Foto diambil langsung dari kamera, tidak bisa dipilih dari galeri.</p>
                        @if ($photo)
                            <img src="{{ $photo->temporaryUrl() }}" alt="Pratinjau foto absen masuk" width="180" height="135" class="mt-2 rounded-xl border" style="object-fit: cover; border-color: var(--border);">
                        @endif
                    </div>

                    <button type="button" wire:click="checkIn" wire:loading.attr="disabled" class="btn btn-success btn-block mt-4">
                        <x-icon name="check" :size="17" />
                        Absen masuk
                    </button>
                @endif
            </x-ui.card>

            <aside class="space-y-5">
                <x-ui.card title="Langkah absen">
                    <ol class="space-y-3 text-sm">
                        <li class="flex gap-3">
                            <span class="badge badge-neutral">1</span>
                            <span>Tekan tombol ambil lokasi dan izinkan akses lokasi di browser.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="badge badge-neutral">2</span>
                            <span>Buka kamera dan ambil foto wajah. Foto dari galeri tidak diterima.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="badge badge-neutral">3</span>
                            <span>Tekan tombol absen. Hasilnya langsung tercatat di rekap HR.</span>
                        </li>
                    </ol>
                </x-ui.card>

                <div class="muted-box">
                    <div class="flex items-start gap-2">
                        <x-icon name="info" :size="17" />
                        <div>
                            <p class="font-semibold" style="color: var(--text);">Catatan jujur</p>
                            <p class="mt-1">Deteksi lokasi mencurigakan sudah aktif: akurasi GPS, kecepatan, waktu titik, perpindahan sejak absen sebelumnya, dan perangkat yang dipakai. Verifikasi wajah otomatis belum tersedia, jadi foto masih berfungsi sebagai bukti untuk ditinjau admin. Aplikasi lokasi palsu di perangkat yang di-root tidak bisa dilihat langsung dari browser, hanya gejalanya yang bisa ditandai.</p>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    @endif

    <dialog id="camera-modal" class="camera-modal" aria-label="Ambil foto dari kamera">
        <div class="flex items-center justify-between gap-3 border-b px-5 py-4" style="border-color: var(--border);">
            <div>
                <p class="card-title">Ambil foto absen</p>
                <p class="card-sub">Gunakan kamera depan atau belakang perangkat Anda.</p>
            </div>
            <button type="button" onclick="tutupKamera()" class="btn btn-ghost btn-icon" aria-label="Tutup kamera">
                <x-icon name="x" :size="18" />
            </button>
        </div>
        <div class="p-5">
            <video id="camera-video" class="camera-video" autoplay playsinline muted></video>
            <canvas id="camera-canvas" hidden></canvas>
            <p id="camera-info" class="mt-3 text-[13px] text-muted">Menyiapkan kamera...</p>
            <div class="mt-4 flex flex-wrap gap-2">
                <button type="button" onclick="ambilFotoKamera()" class="btn btn-success" id="camera-capture" disabled>
                    <x-icon name="camera" :size="16" />
                    Ambil foto
                </button>
                <button type="button" onclick="tutupKamera()" class="btn btn-secondary">Batal</button>
            </div>
        </div>
    </dialog>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const device = document.getElementById('device-id-field');
            if (!device) return;
            let id = localStorage.getItem('absenku-device');
            if (!id) {
                id = crypto.randomUUID ? crypto.randomUUID() : String(Date.now());
                localStorage.setItem('absenku-device', id);
            }
            device.value = id;
            device.dispatchEvent(new Event('input'));
        });

        function setHidden(id, value) {
            const field = document.getElementById(id);
            if (!field) return;
            field.value = value;
            field.dispatchEvent(new Event('input'));
        }

        function ambilLokasi() {
            const info = document.getElementById('lokasi-info');
            const status = document.getElementById('lokasi-status');
            if (!navigator.geolocation) {
                info.textContent = 'Perangkat ini tidak mendukung GPS.';
                status.textContent = 'Tidak didukung';
                status.className = 'badge badge-danger';
                return;
            }
            info.textContent = 'Mengambil lokasi...';
            status.textContent = 'Memuat';
            status.className = 'badge badge-neutral';
            navigator.geolocation.getCurrentPosition(function (position) {
                setHidden('lat-field', position.coords.latitude);
                setHidden('lng-field', position.coords.longitude);
                setHidden('gps-accuracy', position.coords.accuracy ?? '');
                setHidden('gps-speed', position.coords.speed ?? '');
                setHidden('gps-time', position.timestamp ? new Date(position.timestamp).toISOString() : '');
                info.textContent = 'Lokasi didapat: ' + position.coords.latitude.toFixed(5) + ', ' + position.coords.longitude.toFixed(5)
                    + '. Akurasi ' + Math.round(position.coords.accuracy) + ' meter.';
                status.textContent = 'Siap';
                status.className = 'badge badge-success';
            }, function () {
                info.textContent = 'Lokasi tidak bisa diambil. Anda masih bisa absen, tetapi catatan akan ditandai tanpa GPS.';
                status.textContent = 'Gagal';
                status.className = 'badge badge-warning';
            }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 });
        }
    </script>
</div>
