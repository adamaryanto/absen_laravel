@extends('layouts.site')

@section('content')
    @php
        $introPoints = landing_lines(landing('intro_points'));
        $showcasePoints = landing_lines(landing('showcase_points'));
        $heroPrimary = trim((string) landing('hero_cta_url')) ?: route('register');
        $heroSecondary = trim((string) landing('hero_cta2_url')) ?: route('login');
        $showcaseUrl = landing_url('showcase_cta_url');
    @endphp

    {{-- ============================== HERO ============================== --}}
    <section class="hero">
        <svg class="hero-art" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <defs>
                <linearGradient id="heroTint" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0" stop-color="#ffffff" stop-opacity="0.06" />
                    <stop offset="1" stop-color="#ffffff" stop-opacity="0" />
                </linearGradient>
            </defs>
            <path fill="url(#heroTint)" d="M860 -120C1120 -70 1300 90 1440 230V780C1180 850 960 740 880 540Z" />
        </svg>

        <div class="container hero-grid">
            <div class="hero-copy reveal">
                <p class="eyebrow eyebrow--light">{{ landing('hero_eyebrow') }}</p>
                <h1>
                    {{ landing('hero_title') }}<br>
                    <span class="accent">{{ landing('hero_title_accent') }}</span>
                </h1>
                <p class="hero-sub">{{ landing('hero_subtitle') }}</p>

                <div class="hero-actions">
                    <a class="btn btn--accent" href="{{ $heroPrimary }}">
                        {{ landing('hero_cta_label') }}
                    </a>
                    <a class="btn btn--ghost" href="{{ $heroSecondary }}">
                        {{ landing('hero_cta2_label') }}
                    </a>
                </div>

                <p class="hero-note">{{ landing('hero_note') }}</p>
            </div>

            <div class="hero-visual reveal">
                <div class="hero-frame hero-frame--desktop">
                    @include('site.partials.app-window')
                </div>
                <div class="hero-frame hero-frame--mobile">
                    @include('site.partials.hero-devices')
                </div>
            </div>
        </div>

        <svg class="hero-curve" viewBox="0 0 1440 140" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#ffffff" d="M0 66C210 138 420 24 660 58S1140 34 1440 44V140H0Z" />
        </svg>
    </section>

    {{-- ============================== LATAR ============================== --}}
    @if (landing_on('section_intro_enabled'))
        <section class="section section--intro" id="latar">
            <div class="container intro-grid">
                <div class="ledger-wrap reveal">
                    <div class="ledger" role="img" aria-label="Pratinjau rekap kehadiran dan lembur satu periode, data contoh">
                        <div class="ledger-head">
                            <div>
                                <div class="ledger-kicker">Payroll · Rekap</div>
                                <div class="ledger-title">Periode 01–30 Nov</div>
                            </div>
                            <span class="ledger-stamp">Terkunci</span>
                        </div>

                        <div class="ledger-row ledger-row--head">
                            <span>Karyawan</span>
                            <span>Hadir</span>
                            <span>Lembur</span>
                            <span>Potongan</span>
                        </div>
                        <div class="ledger-row">
                            <span><strong>Siti Aminah</strong></span>
                            <span>25</span>
                            <span>6,5</span>
                            <span>-</span>
                        </div>
                        <div class="ledger-row">
                            <span><strong>Budi Santoso</strong></span>
                            <span>24</span>
                            <span>4,0</span>
                            <span>25.000</span>
                        </div>
                        <div class="ledger-row">
                            <span><strong>Rina Wulandari</strong></span>
                            <span>25</span>
                            <span>8,5</span>
                            <span>-</span>
                        </div>
                        <div class="ledger-row is-mark">
                            <span><strong>Agus Priyo</strong></span>
                            <span>23</span>
                            <span>12,0</span>
                            <span>50.000</span>
                        </div>
                        <div class="ledger-row">
                            <span><strong>Nur Hidayah</strong></span>
                            <span>22</span>
                            <span>3,0</span>
                            <span>75.000</span>
                        </div>

                        <div class="ledger-foot">
                            <div>
                                <span>Total lembur</span>
                                <strong>214,5 jam</strong>
                            </div>
                            <span class="ledger-check">
                                <x-icon name="check" /> Sesuai rekap absen
                            </span>
                        </div>
                    </div>
                    <p class="preview-note">Data contoh</p>
                </div>

                <div class="intro-copy reveal">
                    <p class="eyebrow">{{ landing('intro_eyebrow') }}</p>
                    <h2>{{ landing('intro_title') }}</h2>
                    <p>{{ landing('intro_body') }}</p>

                    @if ($introPoints)
                        <ul class="intro-list">
                            @foreach ($introPoints as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- ============================ KEUNGGULAN =========================== --}}
    @if (landing_on('section_benefits_enabled') && $highlights->isNotEmpty())
        <section class="section section--benefits" id="keunggulan">
            <div class="container">
                <div class="section-head reveal">
                    <div>
                        <p class="eyebrow">{{ landing('benefits_eyebrow') }}</p>
                        <h2 class="section-title">{{ landing('benefits_title') }}</h2>
                    </div>
                    <p class="section-note">{{ landing('benefits_note') }}</p>
                </div>

                <div class="benefit-grid">
                    @foreach ($highlights as $highlight)
                        <article class="benefit-card reveal @if ($loop->first) benefit-card--lead @endif">
                            <div class="benefit-icon">
                                <x-icon :name="$highlight->icon" />
                            </div>
                            <h3>{{ $highlight->title }}</h3>
                            <p>{{ $highlight->description }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============================= SOROTAN ============================= --}}
    @if (landing_on('section_showcase_enabled'))
        <section class="section section--showcase" id="realisasi">
            <div class="container showcase-grid">
                <div class="phone-stage reveal">
                    @include('site.partials.phone')
                    <p class="preview-note preview-note--light">Data contoh</p>
                </div>

                <div class="showcase-copy reveal">
                    <p class="eyebrow eyebrow--light">{{ landing('showcase_eyebrow') }}</p>
                    <h2>{{ landing('showcase_title') }}</h2>
                    <p>{{ landing('showcase_body') }}</p>

                    @if ($showcasePoints)
                        <ul class="showcase-points">
                            @foreach ($showcasePoints as $point)
                                <li>
                                    <x-icon name="check" />
                                    {{ $point }}
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <a class="btn btn--accent" href="{{ $showcaseUrl }}">
                        {{ landing('showcase_cta_label') }}
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- ============================== MODUL ============================== --}}
    @if (landing_on('section_modules_enabled') && $modules->isNotEmpty())
        <section class="section" id="modul">
            <div class="container">
                <div class="section-head reveal">
                    <div>
                        <p class="eyebrow">{{ landing('modules_eyebrow') }}</p>
                        <h2 class="section-title">{{ landing('modules_title') }}</h2>
                    </div>
                    <p class="section-note">{{ landing('modules_note') }}</p>
                </div>

                <div class="module-list">
                    @foreach ($modules as $module)
                        <a class="module-row reveal" href="#harga">
                            <span class="module-index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="module-name">{{ $module->name }}</span>
                            <span class="module-desc">{{ $module->description }}</span>
                            <span class="module-meta">{{ $module->meta ?: 'Modul' }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============================== ALUR =============================== --}}
    @if (landing_on('section_steps_enabled') && $steps->isNotEmpty())
        <section class="section section--steps" id="alur">
            <div class="container">
                <div class="section-head reveal">
                    <div>
                        <p class="eyebrow">{{ landing('steps_eyebrow') }}</p>
                        <h2 class="section-title">{{ landing('steps_title') }}</h2>
                    </div>
                    <p class="section-note">{{ landing('steps_note') }}</p>
                </div>

                <div class="timeline">
                    @foreach ($steps as $step)
                        <div class="step reveal">
                            <span class="step-dot" aria-hidden="true"></span>
                            <span class="step-phase">{{ $step->phase }}</span>
                            <h3>{{ $step->title }}</h3>
                            <p>{{ $step->description }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- =============================== FAQ =============================== --}}
    @if (landing_on('section_faq_enabled') && $faqs->isNotEmpty())
        <section class="section" id="faq">
            <div class="container faq-grid">
                <div class="faq-intro reveal">
                    <p class="eyebrow">{{ landing('faq_eyebrow') }}</p>
                    <h2>{{ landing('faq_title') }}</h2>
                    <p>{{ landing('faq_note') }}</p>
                </div>

                <div class="faq-list reveal">
                    @foreach ($faqs as $faq)
                        <details class="faq-item" @if ($loop->first) open @endif>
                            <summary>
                                {{ $faq->question }}
                                <span class="faq-plus" aria-hidden="true"></span>
                            </summary>
                            <div class="faq-answer">{{ $faq->answer }}</div>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- =============================== HARGA ============================== --}}
    @if (landing_on('section_pricing_enabled'))
        @php
            $freeFeatures = landing_lines(landing('free_features'));
            $freeExcluded = landing_lines(landing('free_excluded'));
            $proFeatures = landing_lines(landing('pro_features'));
            $enterpriseFeatures = landing_lines(landing('enterprise_features'));
        @endphp
        <section class="section section--pricing" id="harga">
            <div class="container">
                <div class="pricing-head reveal">
                    <p class="eyebrow">{{ landing('pricing_eyebrow') }}</p>
                    <h2>{{ landing('pricing_title') }}</h2>
                    <p>{{ landing('pricing_subtitle') }}</p>
                </div>

                <div class="pricing-grid">
                    <div class="price-card reveal">
                        <h3 class="price-name">{{ landing('free_name') }}</h3>
                        <p class="price-desc">{{ landing('free_desc') }}</p>
                        @if (landing('free_price'))
                            <p class="price-amount">{{ landing('free_price') }}</p>
                        @endif
                        <ul class="price-list">
                            @foreach ($freeFeatures as $feature)
                                <li><x-icon name="check" /> {{ $feature }}</li>
                            @endforeach
                        </ul>
                        <ul class="price-list price-list--off">
                            @foreach ($freeExcluded as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                        <a class="price-cta" href="{{ landing_url('free_url') }}">{{ landing('free_cta') }}</a>
                    </div>

                    <div class="price-card price-card--featured reveal">
                        @if (landing('pro_badge'))
                            <span class="price-badge">{{ landing('pro_badge') }}</span>
                        @endif
                        <h3 class="price-name">{{ landing('pro_name') }}</h3>
                        <p class="price-desc">{{ landing('pro_desc') }}</p>
                        @if (landing('pro_price'))
                            <p class="price-amount">
                                {{ landing('pro_price') }}
                                <span class="price-period">{{ landing('pro_period') }}</span>
                            </p>
                        @endif
                        <ul class="price-list">
                            @foreach ($proFeatures as $feature)
                                <li><x-icon name="check" /> {{ $feature }}</li>
                            @endforeach
                        </ul>
                        <a class="price-cta price-cta--solid" href="{{ landing_url('pro_url') }}">{{ landing('pro_cta') }}</a>
                    </div>

                    <div class="price-card reveal">
                        <h3 class="price-name">{{ landing('enterprise_name') }}</h3>
                        <p class="price-desc">{{ landing('enterprise_desc') }}</p>
                        @if (landing('enterprise_price'))
                            <p class="price-amount">{{ landing('enterprise_price') }}</p>
                        @endif
                        <ul class="price-list">
                            @foreach ($enterpriseFeatures as $index => $feature)
                                <li class="@if ($index === 0) is-intro @endif">
                                    @if ($index > 0) <x-icon name="check" /> @endif{{ $feature }}
                                </li>
                            @endforeach
                        </ul>
                        <a class="price-cta" href="{{ landing_url('enterprise_url') }}">{{ landing('enterprise_cta') }}</a>
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection
