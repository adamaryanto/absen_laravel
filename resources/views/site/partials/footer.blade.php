@php
    $email = landing('contact_email');
    $phone = landing('contact_phone');
    $address = landing('contact_address');
@endphp

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a class="brand" href="{{ route('home') }}">
                    <span class="brand-mark">
                        <img src="{{ landing_media(landing('brand_mark_path')) }}" alt="">
                    </span>
                    <span class="brand-name">{{ landing('brand_name') }}</span>
                </a>
                <p>{{ landing('footer_note') }}</p>
            </div>

            <div class="footer-col">
                <h3>Jelajahi</h3>
                <ul>
                    @if (landing_on('section_benefits_enabled'))
                        <li><a href="#keunggulan">Keunggulan</a></li>
                    @endif
                    @if (landing_on('section_modules_enabled'))
                        <li><a href="#modul">Modul</a></li>
                    @endif
                    @if (landing_on('section_steps_enabled'))
                        <li><a href="#alur">Alur kerja</a></li>
                    @endif
                    @if (landing_on('section_faq_enabled'))
                        <li><a href="#faq">FAQ</a></li>
                    @endif
                </ul>
            </div>

            <div class="footer-col">
                <h3>Kontak</h3>
                <ul>
                    @if ($email)
                        <li><a href="mailto:{{ $email }}">{{ $email }}</a></li>
                    @endif
                    @if ($phone)
                        <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a></li>
                    @endif
                    @if ($address)
                        <li><span>{{ $address }}</span></li>
                    @endif
                    <li><a href="{{ route('login') }}">Masuk</a></li>
                    <li><a href="{{ route('register') }}">Daftar</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} {{ landing('company_name') }}. Seluruh data bersifat internal.</span>
            <span>{{ landing('footer_note') }}</span>
        </div>
    </div>
</footer>
