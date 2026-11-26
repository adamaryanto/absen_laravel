@php
    $dashInitial = mb_strtoupper(mb_substr((string) landing('brand_name'), 0, 1));
    $dashHost = parse_url((string) landing('app_url'), PHP_URL_HOST) ?: 'app.local';
    $devices = [
        ['GPS', 'Lokasi aktif'],
        ['Kamera', 'Foto absen'],
        ['Perangkat', 'Dipantau'],
        ['Radius', '200 meter'],
    ];
@endphp

<div class="hero-preview" role="img" aria-label="Pratinjau dashboard absensi: karyawan aktif, perangkat dan lokasi siap, rekap masuk dan pulang hari ini">
    <div class="app-window hero-device">
        <div class="app-chrome hero-device-bar" aria-hidden="true">
            <span class="hero-device-dots"><i></i><i></i><i></i></span>
            <span class="app-url">{{ $dashHost }}/dashboard</span>
            <span class="hero-device-tools">
                <x-icon name="shield" />
                <x-icon name="user" />
            </span>
        </div>

        <div class="app-body hero-dashboard" aria-hidden="true">
            <aside class="dash-rail">
                <div class="dash-logo"><i>{{ $dashInitial }}</i><span>{{ landing('brand_name') }}</span></div>
                <p class="dash-nav-label">Menu utama</p>
                <div class="dash-nav-item"><x-icon name="grid" /> Dashboard</div>
                <div class="dash-nav-item is-active"><x-icon name="camera" /> Absensi</div>
                <div class="dash-nav-item"><x-icon name="users" /> Karyawan</div>
                <div class="dash-nav-item"><x-icon name="calendar" /> Cuti & izin</div>
                <div class="dash-nav-item"><x-icon name="clock" /> Lembur</div>
                <div class="dash-nav-item"><x-icon name="wallet" /> Payroll</div>
                <div class="dash-nav-item"><x-icon name="shield" /> Keamanan</div>
                <div class="dash-nav-item"><x-icon name="chart" /> Laporan</div>
            </aside>

            <div class="dash-main">
                <div class="dash-head">
                    <div>
                        <h3>Dashboard Overview</h3>
                        <p>HRIS &amp; Payroll Management System</p>
                    </div>
                    <span class="dash-crumb">Home / <b>Dashboard</b></span>
                </div>

                <div class="dash-cards">
                    <div class="dash-card">
                        <p class="dash-card-title">Total karyawan</p>
                        <div class="dash-total">
                            <span>Keseluruhan SDM</span>
                            <strong>639 <em>Orang</em></strong>
                        </div>
                    </div>

                    <div class="dash-card">
                        <p class="dash-card-title">Perangkat & lokasi</p>
                        <p class="dash-card-sub">Pemeriksaan absen online</p>
                        <div class="dash-machines">
                            @foreach ($devices as [$label, $detail])
                                <div class="dash-machine">
                                    <b>{{ $label }}</b>
                                    <small>{{ $detail }}</small>
                                    <span class="dash-online">Siap</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="dash-card">
                        <p class="dash-card-title">Absen hari ini</p>
                        <p class="dash-card-sub">22 November 2026</p>
                        <div class="dash-attendance">
                            <div class="dash-att dash-att--in"><span>Masuk</span><strong>52</strong><small>orang</small></div>
                            <div class="dash-att dash-att--out"><span>Pulang</span><strong>15</strong><small>orang</small></div>
                            <div class="dash-att dash-att--overtime"><span>Lembur</span><strong>13</strong><small>&gt; 8 jam</small></div>
                            <div class="dash-att dash-att--incomplete"><span>Tidak lengkap</span><strong>37</strong><small>masuk / pulang saja</small></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="hero-phone" aria-hidden="true">
        <div class="hero-phone-screen">
            <div class="hero-phone-statusbar"><span>09:41</span><span>•••</span></div>
            <p class="hero-phone-greet">Halo, karyawan</p>
            <p class="hero-phone-name">Siap absen hari ini?</p>
            <div class="hero-phone-scan">
                <x-icon name="camera" class="hero-phone-face" style="color:#25324a" />
                <i class="hero-phone-corner hero-phone-corner--tl"></i>
                <i class="hero-phone-corner hero-phone-corner--tr"></i>
                <i class="hero-phone-corner hero-phone-corner--bl"></i>
                <i class="hero-phone-corner hero-phone-corner--br"></i>
                <span class="hero-phone-tag">Foto tersimpan</span>
            </div>
            <p class="hero-phone-result">Absen tercatat</p>
            <strong class="hero-phone-time">12.18</strong>
            <p class="hero-phone-note">Terverifikasi · GPS aktif</p>
        </div>
    </div>
</div>
