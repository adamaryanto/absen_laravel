@php
    $dashHost = parse_url((string) landing('app_url'), PHP_URL_HOST) ?: 'app.local';
@endphp

<div class="hero-mobile-devices" role="img" aria-label="Ilustrasi tampilan dashboard di tablet dan absen di ponsel">
    <div class="hero-mobile-tab" aria-hidden="true">
        <div class="hero-mobile-tab-top">
            <span class="hero-mobile-tab-brand">{{ landing('brand_name') }}</span>
            <span class="hero-mobile-tab-url">{{ $dashHost }}/dashboard</span>
        </div>
        <div class="hero-mobile-tab-body">
            <div class="hero-mobile-tab-rail">
                <x-icon name="grid" />
                <x-icon name="camera" />
                <x-icon name="users" />
                <x-icon name="calendar" />
            </div>
            <div class="hero-mobile-tab-main">
                <p class="hero-mobile-tab-title">Dashboard</p>
                <div class="hero-mobile-tab-card">
                    <span class="hero-mobile-tab-label">Karyawan aktif</span>
                    <span class="hero-mobile-tab-bar hero-mobile-tab-bar--wide"></span>
                </div>
                <div class="hero-mobile-tab-card">
                    <span class="hero-mobile-tab-label">Perangkat dan lokasi</span>
                    <span class="hero-mobile-tab-bar"></span>
                </div>
                <div class="hero-mobile-tab-card">
                    <span class="hero-mobile-tab-label">Absen hari ini</span>
                    <span class="hero-mobile-tab-bar hero-mobile-tab-bar--short"></span>
                </div>
            </div>
        </div>
    </div>

    <div class="hero-mobile-phone" aria-hidden="true">
        <div class="hero-mobile-phone-screen">
            <span class="hero-mobile-phone-pill">Siap absen hari ini?</span>
            <span class="hero-mobile-phone-scan"><x-icon name="camera" /></span>
            <span class="hero-mobile-phone-status">Absen tercatat</span>
            <span class="hero-mobile-phone-gps">GPS aktif</span>
        </div>
    </div>
</div>
