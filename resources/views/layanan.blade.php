<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Kami | Shafwah Creative Marketing</title>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>

    <!-- ================= HEADER ================= -->
    <header class="site-header" id="header">
        <div class="site-header__inner">

            <a class="brand" href="{{ url('/') }}#beranda" aria-label="SCM Studio">
                <img src="{{ asset('assets/img/logo-scm-studio.png') }}"
                     alt="SCM Studio"
                     width="154"
                     height="74">
            </a>

            <button class="nav-toggle"
                    type="button"
                    aria-expanded="false"
                    aria-controls="menu-utama"
                    aria-label="Buka menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="main-nav" id="menu-utama" aria-label="Navigasi utama">
                <ul>
                    <li>
                        <a href="{{ url('/') }}#beranda">Beranda</a>
                    </li>
                    <li>
                        <a href="{{ url('/') }}#tentang">Tentang Kami</a>
                    </li>
                    <li>
                        <a href="{{ route('services.public') }}"
                           class="is-active"
                           aria-current="page">Layanan</a>
                    </li>
                    <li>
                        <a href="{{ url('/portofolio') }}">Portofolio</a>
                    </li>
                </ul>
            </nav>

            <label class="theme-switch" aria-label="Ganti tema terang atau gelap">
                <input type="checkbox" id="themeToggle">
                <span class="theme-switch__track">
                    <span class="theme-switch__icon theme-switch__sun">☀</span>
                    <span class="theme-switch__icon theme-switch__moon">☾</span>
                    <span class="theme-switch__thumb"></span>
                </span>
            </label>

        </div>
    </header>


    <!-- ================= KONTEN LAYANAN ================= -->
    <main id="konten">

        <section class="services-page" id="layanan">

            <!-- JUDUL HALAMAN -->
            <div class="services-page__header" data-reveal>
                <span class="section-label">LAYANAN KAMI</span>

                <h1>Solusi Kreatif untuk Bisnis Anda</h1>

                <p>
                    Kami menyediakan berbagai layanan kreatif dan digital
                    untuk membantu membangun identitas, mengembangkan strategi,
                    serta meningkatkan pertumbuhan bisnis Anda.
                </p>
            </div>


            <!-- DAFTAR SELURUH LAYANAN -->
            <div class="services-page__list">

                @forelse ($services as $service)

                    @php
                        $primaryMedia = $service->media->firstWhere('is_primary', true)
                            ?? $service->media->first();
                    @endphp

                    <article
                        class="service-row {{ $loop->even ? 'service-row--reverse' : '' }}"
                        id="{{ $service->slug }}"
                    >

                        <!-- INFORMASI LAYANAN -->
                        <div class="service-row__body"
                             data-reveal="{{ $loop->even ? 'right' : 'left' }}">

                            <p class="service-row__label">
                                <span class="service-row__no">
                                    {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                SERVICE / LAYANAN
                            </p>

                            <h2 class="service-row__title">
                                {{ $service->name }}
                            </h2>

                            @if ($service->short_description)
                                <p class="service-row__desc">
                                    {{ $service->short_description }}
                                </p>
                            @endif

                            @if ($service->description)
                                <div class="services-page__description">
                                    {!! nl2br(e($service->description)) !!}
                                </div>
                            @endif

                            @if ($service->scopes->isNotEmpty())
                            <div class="service-row__scopes">
                                @foreach ($service->scopes as $scope)
                                <span class="service-row__scope">
                                    {{ $scope->name }}
                                </span>
                                @endforeach
                            </div>
                            @endif

                            <a href="{{ url('/') }}#kontak"
                               class="services-page__button">
                                Konsultasikan Layanan
                                <span aria-hidden="true">→</span>
                            </a>

                        </div>


                        <!-- GAMBAR LAYANAN -->
                        <div class="service-row__media services-page__media"
                             data-reveal="{{ $loop->even ? 'left' : 'right' }}"
                             data-delay="140">

                            @if ($primaryMedia)
                                <img
                                    src="{{ asset($primaryMedia->file_path) }}"
                                    alt="{{ $primaryMedia->alt_text ?? $service->name }}"
                                    loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                                >
                            @else
                                <div class="services-page__image-placeholder">
                                    <span>{{ $service->name }}</span>
                                </div>
                            @endif

                        </div>

                    </article>

                @empty

                    <div class="services-page__empty">
                        <h2>Belum Ada Layanan</h2>
                        <p>
                            Saat ini belum ada layanan yang tersedia.
                            Silakan kunjungi kembali halaman ini nanti.
                        </p>
                    </div>

                @endforelse

            </div>

        </section>

    </main>


    <!-- ===================== FOOTER ===================== -->
    <footer class="site-footer">
        <div class="container">

            <div class="footer-grid" data-stagger="110">

                <div class="footer-brand" data-reveal>

                    <div class="footer-brand__head">
                        <img src="{{ asset('assets/img/logo-scm-studio-light.png') }}"
                             alt="SCM Studio"
                             width="80"
                             height="38">

                        <span class="footer-brand__sep" aria-hidden="true"></span>

                        <p>
                            <strong>Shafwah Creative Marketing</strong><br>
                            Part of Shafwah Group
                        </p>
                    </div>

                    <p class="footer-brand__desc">
                        Divisi creative marketing dari Shafwah Group yang fokus
                        pada strategi, produksi konten, dan pengelolaan digital
                        untuk pertumbuhan bisnis halal yang berkelanjutan.
                    </p>

                    <ul class="social" aria-label="Media sosial SCM">
                        <li>
                            <a href="https://www.instagram.com/shafwahproperty/"
                               aria-label="Instagram Shafwah Property">
                                <svg class="icon"><use href="#i-instagram"/></svg>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.youtube.com/@shafwahroyalproperty"
                               aria-label="YouTube Shafwah Royal Property">
                                <svg class="icon"><use href="#i-youtube"/></svg>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.linkedin.com/search/results/companies/?keywords=Shafwah%20Royal%20Property"
                               aria-label="LinkedIn Shafwah Royal Property">
                                <svg class="icon"><use href="#i-linkedin"/></svg>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.tiktok.com/@shafwahproperty"
                               aria-label="TikTok Shafwah Property">
                                <svg class="icon"><use href="#i-tiktok"/></svg>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.facebook.com/informahbanjarbaru"
                               aria-label="Facebook Shafwah Royal Property">
                                <svg class="icon"><use href="#i-facebook"/></svg>
                            </a>
                        </li>
                        <li>
                            <a href="https://wa.me/6285173449119"
                               target="_blank"
                               rel="noopener"
                               aria-label="WhatsApp">
                                <svg class="icon"><use href="#i-whatsapp"/></svg>
                            </a>
                        </li>
                    </ul>

                </div>


                <!-- NAVIGASI FOOTER -->
                <nav class="footer-col" aria-label="Navigasi footer" data-reveal>
                    <h3>Navigasi</h3>

                    <ul>
                        <li><a href="{{ url('/') }}#beranda">Beranda</a></li>
                        <li><a href="{{ url('/tentang-kami') }}">Tentang Kami</a></li>
                        <li>
                            <a href="{{ route('services.public') }}"
                               class="is-active"
                               aria-current="page">Layanan</a>
                        </li>
                        <li><a href="{{ url('/portofolio') }}">Portofolio</a></li>
                    </ul>
                </nav>


                <!-- DAFTAR LAYANAN FOOTER -->
                <div class="footer-col" data-reveal>
                    <h3>Layanan Kami</h3>

                    <ul>
                        @foreach ($footerServices as $service)
                            <li>
                                <a href="{{ route('services.public') }}#{{ $service->slug }}">
                                    {{ $service->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>


                <!-- KONTAK -->
                <div class="footer-col footer-col--contact" data-reveal>
                    <h3>Hubungi Kami</h3>

                    <ul>
                        <li>
                            <svg class="icon"><use href="#i-phone"/></svg>
                            <a href="https://wa.me/6285173449119"
                               target="_blank"
                               rel="noopener">
                                +62 851-7344-9119
                            </a>
                        </li>

                        <li>
                            <svg class="icon"><use href="#i-mail"/></svg>
                            <a href="mailto:shimagiagency@gmail.com">
                                shimagiagency@gmail.com
                            </a>
                        </li>

                        <li>
                            <svg class="icon"><use href="#i-pin"/></svg>
                            <span>
                                Jl. Trikora Ruko Shafwah Business Center
                                no. 12-14, Banjarbaru, Kalimantan Selatan
                            </span>
                        </li>
                    </ul>
                </div>

            </div>


            <!-- FOOTER BOTTOM -->
            <div class="footer-bottom" data-reveal="fade" data-delay="200">
                <p>
                    &copy; <span data-year>2026</span>
                    Shafwah Creative Marketing. All rights reserved.
                </p>

                <p>
                    A part of <strong>Shafwah Group</strong>
                </p>
            </div>

        </div>

        <button class="to-top"
                type="button"
                aria-label="Kembali ke atas"
                data-to-top>
            <svg class="icon"><use href="#i-chev-up"/></svg>
        </button>

    </footer>


    <!-- ================= JAVASCRIPT ================= -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <!-- SWITCH DARK MODE -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const themeToggle = document.getElementById("themeToggle");
            const savedTheme = localStorage.getItem("scm-theme");

            if (!themeToggle) return;

            if (savedTheme === "dark") {
                document.body.classList.add("dark-mode");
                themeToggle.checked = true;
            }

            themeToggle.addEventListener("change", function () {
                if (this.checked) {
                    document.body.classList.add("dark-mode");
                    localStorage.setItem("scm-theme", "dark");
                } else {
                    document.body.classList.remove("dark-mode");
                    localStorage.setItem("scm-theme", "light");
                }
            });
        });
    </script>

</body>
</html>
