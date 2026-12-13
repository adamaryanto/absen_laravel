<header class="site-header" id="siteHeader">
    <div class="container header-inner">
        <a class="brand" href="{{ route('home') }}" aria-label="Beranda {{ landing('brand_name') }}">
            <span class="brand-mark">
                <img src="{{ landing_media(landing('brand_mark_path')) }}" alt="">
            </span>
            <span class="brand-name">{{ landing('brand_name') }}</span>
        </a>

        <nav class="site-nav" id="siteNav" aria-label="Navigasi utama">
            @if (landing_on('section_benefits_enabled'))
                <a href="#keunggulan">Keunggulan</a>
            @endif
            @if (landing_on('section_modules_enabled'))
                <a href="#modul">Modul</a>
            @endif
            @if (landing_on('section_steps_enabled'))
                <a href="#alur">Alur</a>
            @endif
            @if (landing_on('section_faq_enabled'))
                <a href="#faq">FAQ</a>
            @endif
            <div class="header-actions">
                <a class="btn btn--ghost header-cta" href="{{ route('login') }}">Masuk</a>
                <a class="btn btn--accent header-cta" href="{{ route('register') }}">
                    Daftar
                    <x-icon name="arrow-right" width="14" height="14" />
                </a>
            </div>
        </nav>

        <button class="nav-toggle" type="button" id="navToggle" aria-expanded="false" aria-controls="siteNav" aria-label="Buka menu">
            <span></span>
        </button>
    </div>
</header>
