<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <script>
    /* Animasi hanya aktif bila JavaScript berjalan. Jika main.js gagal dimuat, konten tetap tampil (pengaman 3 detik). */
    (function (d) {
      d.classList.add("js");
      var t = setTimeout(function () { d.classList.add("no-anim"); }, 3000);
      window.__scmReady = function () { clearTimeout(t); };
    })(document.documentElement);
  </script>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Shafwah Creative Marketing (SCM) | Creative Marketing Partner untuk Bisnis &amp; Berkelanjutan</title>
  <meta name="description" content="Shafwah Creative Marketing (SCM) adalah divisi creative marketing di bawah Shafwah Group. Strategi digital, branding, produksi konten, dan pengembangan website untuk pertumbuhan bisnis.">
  <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;1,500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>

  <a class="skip-link" href="#konten">Lewati ke konten utama</a>

  <!-- ===== Sprite ikon (dipakai ulang lewat <use>) ===== -->
  <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <defs>
      <symbol id="i-check" viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
      <symbol id="i-chev-left" viewBox="0 0 24 24"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></symbol>
      <symbol id="i-chev-right" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></symbol>
      <symbol id="i-chev-up" viewBox="0 0 24 24"><path d="M5 15l7-7 7 7" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
      <symbol id="i-arrow-right" viewBox="0 0 24 24"><path d="M4 12h15M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
      <symbol id="i-arrow-up-right" viewBox="0 0 24 24"><path d="M7 17L17 7M8 7h9v9" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
      <symbol id="i-telescope" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3.5 12.5l12.2-6 2.1 4.2-12.2 6z"/><path d="M15.7 6.5l3.1-1.5 2 4-3.1 1.5"/><path d="M9.5 15.5L8 21M12.3 14L15 21M12 18.5v2.5"/></g></symbol>
      <symbol id="i-target" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.2" fill="currentColor"/></g></symbol>
      <symbol id="i-users" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8.5" r="3"/><circle cx="17" cy="9.5" r="2.4"/><path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M15.6 13.4c3-.4 5.4 1.7 5.4 4.6"/></g></symbol>
      <symbol id="i-chart" viewBox="0 0 24 24"><g fill="currentColor"><rect x="3.5" y="13" width="3.4" height="7" rx="1"/><rect x="9" y="9" width="3.4" height="11" rx="1"/><rect x="14.5" y="11" width="3.4" height="9" rx="1"/></g><path d="M3.5 8.5l5.2-3.6 4 2.6 6.8-4.3" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></symbol>
      <symbol id="i-bulb" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0-3.6 10.8c.7.5 1.1 1.3 1.1 2.2h5c0-.9.4-1.7 1.1-2.2A6 6 0 0 0 12 3z"/><path d="M9.5 18.5h5M10.5 21h3"/></g></symbol>
      <symbol id="i-phone" viewBox="0 0 24 24"><path d="M5.5 3.5h3.6l1.8 4.6-2.3 1.4a11 11 0 0 0 5.4 5.4l1.4-2.3 4.6 1.8v3.6a2 2 0 0 1-2.2 2A16.5 16.5 0 0 1 3.5 5.7a2 2 0 0 1 2-2.2z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></symbol>
      <symbol id="i-mail" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 7l8.5 6 8.5-6"/></g></symbol>
      <symbol id="i-pin" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-6.1-7-11.2a7 7 0 0 1 14 0C19 14.900 12 21 12 21z"/><circle cx="12" cy="9.8" r="2.4"/></g></symbol>
      <symbol id="i-star" viewBox="0 0 24 24"><path d="M12 2.8l2.8 5.8 6.4.9-4.6 4.5 1.1 6.3L12 17.300l-5.700 3 1.100-6.300L2.800 9.500l6.400-.9z" fill="currentColor"/></symbol>
      <symbol id="i-whatsapp" viewBox="0 0 24 24"><path d="M12 2.5A9.500 9.500 0 0 0 3.800 16.800L2.500 21.500l4.800-1.300A9.500 9.500 0 1 0 12 2.500zm5.400 13.600c-.2.600-1.300 1.200-1.800 1.200-.5.100-1 .2-3.300-.7a11.200 11.200 0 0 1-4.600-4c-.4-.5-1.200-1.600-1.200-3s.7-2.100 1-2.400c.3-.3.600-.3.800-.3h.600c.2 0 .4 0 .6.500l.9 2.100c.1.200.1.400 0 .5l-.4.600-.4.400c-.1.200-.3.400-.1.700.2.300.8 1.300 1.700 2.100 1.200 1 2.100 1.300 2.400 1.500.3.100.5.100.7-.1l.9-1c.2-.3.400-.2.700-.1l2 1c.3.100.5.200.5.300.1.100.1.600-.1 1.100z" fill="currentColor"/></symbol>
      <symbol id="i-instagram" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3.500" y="3.500" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/></g><circle cx="17.200" cy="6.800" r="1.200" fill="currentColor"/></symbol>
      <symbol id="i-youtube" viewBox="0 0 24 24"><rect x="2.500" y="5.500" width="19" height="13" rx="4" fill="currentColor"/><path d="M10 9.200v5.600l4.800-2.800z" fill="#271e8b"/></symbol>
      <symbol id="i-linkedin" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="3" fill="currentColor"/><g fill="#271e8b"><rect x="6.200" y="9.800" width="2.400" height="7.400"/><circle cx="7.400" cy="7.300" r="1.400"/><path d="M10.600 9.800h2.300v1c.4-.7 1.300-1.200 2.400-1.200 2.200 0 2.900 1.400 2.900 3.500v4.100h-2.400v-3.600c0-1-.3-1.700-1.200-1.700-.9 0-1.500.7-1.500 1.800v3.500h-2.500z"/></g></symbol>
      <symbol id="i-tiktok" viewBox="0 0 24 24"><path d="M15.500 3h-2.900v11.600a2.500 2.500 0 1 1-2.500-2.500c.3 0 .6 0 .8.100V9.200a5.500 5.500 0 1 0 4.600 5.400V8.800a6.100 6.100 0 0 0 3.500 1.100V7a3.700 3.700 0 0 1-3.500-4z" fill="currentColor"/></symbol>
      <symbol id="i-facebook" viewBox="0 0 24 24"><path d="M13.500 21v-8h2.700l.4-3.200h-3.100V7.800c0-.9.300-1.500 1.600-1.500h1.700V3.400a22 22 0 0 0-2.400-.1c-2.400 0-4 1.400-4 4.100v2.400H7.700V13h2.700v8z" fill="currentColor"/></symbol>
    </defs>
  </svg>

  <!-- ===================== HEADER ===================== -->
  <header class="site-header" id="header">
    <div class="site-header__inner">
      <a class="brand" href="{{ url('/') }}#beranda" aria-label="SCM Studio, ke beranda">
        <img src="{{ asset('assets/img/logo-scm-studio.png') }}" alt="SCM Studio" width="154" height="74">
      </a>

      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu-utama" aria-label="Buka menu">
        <span></span><span></span><span></span>
      </button>

      <nav class="main-nav" id="menu-utama" aria-label="Navigasi utama">
        <ul>
          <li><a href="{{ url('/') }}#beranda" class="is-active" aria-current="page">Beranda</a></li>
          <li><a href="{{ url('/') }}#tentang">Tentang Kami</a></li>
          <li><a href="{{ url('/') }}#layanan">Layanan</a></li>
          <li><a href="{{ url('/') }}#portofolio">Portofolio</a></li>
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

  <main id="konten">

    <!-- ===================== HERO ===================== -->
    <section class="hero" id="beranda" aria-labelledby="hero-title">
      <div class="hero__deco" aria-hidden="true">
        <span class="hero__glow hero__glow--bl" data-parallax="0.05"></span>
        <span class="hero__glow hero__glow--bc" data-parallax="0.04"></span>
        <span class="hero__glow hero__glow--br" data-parallax="0.05"></span>
        <span class="hero__glow hero__glow--tc" data-parallax="0.03"></span>

        <span class="planet planet--tr" data-parallax="0.06"></span>
        <span class="orbit orbit--tr-1" data-parallax="0.07"></span>
        <span class="orbit orbit--tr-2" data-parallax="0.08"></span>
        <span class="dot dot--1" data-parallax="0.09"></span>
        <span class="dot dot--2" data-parallax="0.1"></span>

        <span class="planet planet--bl" data-parallax="0.12"></span>
        <span class="orbit orbit--bl-1" data-parallax="0.1"></span>
        <span class="orbit orbit--bl-2" data-parallax="0.11"></span>
        <span class="dot dot--3" data-parallax="0.13"></span>

        <span class="star star--1" data-parallax="0.05"></span>
        <span class="star star--2" data-parallax="0.07"></span>
        <span class="star star--3" data-parallax="0.09"></span>
        <span class="star star--4" data-parallax="0.06"></span>
        <span class="star star--5" data-parallax="0.08"></span>
        <span class="star star--6" data-parallax="0.06"></span>
      </div>

      <div class="hero__content">
        <p class="hero__eyebrow">Shafwah Creative Marketing</p>
        <h1 class="hero__title" id="hero-title">
          <span class="hero__line">Creative Marketing Partner</span>
          <span class="hero__line">untuk Pertumbuhan <span class="t-purple">Bisnis</span></span>
          <span class="hero__line"><span class="t-gradient">Berkelanjutan</span></span>
        </h1>
        <p class="hero__lead">
          Membantu brand, bisnis, dan properti berkembang<br class="br-desktop">
          melalui strategi digital yang terukur, kreatif, dan efektif.
        </p>
      </div>
    </section>

    <!-- ============ DIPERCAYA OLEH UNIT BISNIS SHAFWAH GROUP ============ -->
    <section class="trusted" id="unit-bisnis" aria-labelledby="trusted-title">
      <div class="container">
        <h2 class="section-title" id="trusted-title" data-reveal>Dipercaya oleh Unit Bisnis Shafwah Group</h2>
        <p class="section-lead" data-reveal data-delay="90">Mendukung berbagai unit bisnis dalam strategi digital,<br class="br-desktop"> branding, dan pengembangan website.</p>

        <div class="logo-carousel" data-carousel="units" data-autoplay="true" data-reveal="fade" data-delay="160">
          <button class="round-btn round-btn--gray" type="button" data-carousel-prev aria-label="Logo sebelumnya">
            <svg class="icon"><use href="#i-chev-left"/></svg>
          </button>

          <div class="logo-carousel__viewport" tabindex="0" aria-label="Daftar unit bisnis Shafwah Group">
            <ul class="logo-carousel__track">
              @forelse($businessUnits as $businessUnit)
        <li class="unit-logo">
            <img
                src="{{ asset('storage/' . $businessUnit->logo) }}"
                alt="{{ $businessUnit->name }}"
                loading="lazy">
        </li>
    @empty
        <li class="unit-logo">
            <p>Belum ada unit bisnis yang ditampilkan.</p>
        </li>
    @endforelse
</ul>
          </div>

          <button class="round-btn round-btn--gray" type="button" data-carousel-next aria-label="Logo berikutnya">
            <svg class="icon"><use href="#i-chev-right"/></svg>
          </button>
        </div>
      </div>
    </section>

    <!-- ===================== TENTANG KAMI ===================== -->
    <section class="about" id="tentang" aria-labelledby="about-title">
      <div class="container">
        <h2 class="section-title" id="about-title" data-reveal>Tentang Kami</h2>
        <h3 class="about__brand" data-reveal data-delay="80">Shafwah Creative Marketing</h3>

        <div class="about__text" data-reveal data-delay="160">
          <p>Shafwah Creative Marketing (SCM) merupakan divisi creative marketing di bawah naungan Shafwah Group yang berfokus pada pengembangan strategi digital, branding, serta produksi konten untuk mendukung pertumbuhan bisnis.</p>
          <p>SCM hadir untuk membantu bisnis dan berbagai unit usaha dalam membangun identitas brand, meningkatkan kehadiran digital, serta menghadirkan solusi pemasaran yang kreatif, terukur, dan relevan. Melalui kolaborasi, inovasi, dan pemanfaatan teknologi, SCM berkomitmen memberikan layanan yang mendukung pertumbuhan bisnis secara berkelanjutan.</p>
        </div>

        <div class="about__cta" data-reveal data-delay="200">
  <a href="{{ route('tentang') }}" class="btn btn--gradient">
    Baca Selengkapnya
    <svg class="icon">
      <use href="#i-arrow-right"/>
    </svg>
  </a>
</div>

      </div>
    </section>

    <!-- ===================== MENGAPA MEMILIH SCM ===================== -->
    <section class="why" id="keunggulan" aria-labelledby="why-title">
      <div class="container">
        <h2 class="section-title" id="why-title" data-reveal>Mengapa Memilih SCM?</h2>
        <p class="section-lead" data-reveal data-delay="90">Karena kami berkomitmen memberikan solusi kreatif dan strategi<br class="br-desktop"> digital terbaik untuk mendukung pertumbuhan bisnis Anda.</p>

        <div class="why-grid" data-stagger="110">
          <article class="card why-card" data-reveal>
            <span class="icon-circle"><svg class="icon"><use href="#i-users"/></svg></span>
            <div>
              <h3>Tim Profesional</h3>
              <p>Didukung oleh tim yang berpengalaman di bidangnya.</p>
            </div>
          </article>
          <article class="card why-card" data-reveal>
            <span class="icon-circle"><svg class="icon"><use href="#i-target"/></svg></span>
            <div>
              <h3>Strategi Tepat Sasaran</h3>
              <p>Solusi yang disesuaikan dengan kebutuhan dan tujuan bisnis</p>
            </div>
          </article>
          <article class="card why-card" data-reveal>
            <span class="icon-circle"><svg class="icon"><use href="#i-chart"/></svg></span>
            <div>
              <h3>Hasil Terukur</h3>
              <p>Berorientasi pada data dan capaian yang jelas</p>
            </div>
          </article>
          <article class="card why-card" data-reveal>
            <span class="icon-circle"><svg class="icon"><use href="#i-bulb"/></svg></span>
            <div>
              <h3>Kreatif &amp; Inovatif</h3>
              <p>Menghadirkan ide segar yang relevan dengan tren digital</p>
            </div>
          </article>
        </div>
      </div>
    </section>


<!-- ===================== LAYANAN KAMI ===================== -->
<section class="services" id="layanan" aria-labelledby="services-title">

    <div class="container">
        <h2 class="section-title" id="services-title" data-reveal>
            Layanan Kami
        </h2>

        <article class="service-row">
            <div class="service-row__body" data-reveal="left">
                <p class="service-row__label">
                    <span class="service-row__no">01</span> SERVICE / LAYANAN
                </p>

                <h3 class="service-row__title">
                    Brand Identity<br>&amp; Design
                </h3>

                <p class="service-row__desc">
                    Unit kreatif di bawah naungan Shafwah Group yang berfokus pada
                    pengelolaan strategi digital, produksi konten, dan pengembangan
                    brand untuk berbagai kebutuhan bisnis, termasuk properti,
                    pariwisata halal.
                </p>

                <ul class="pill-list" aria-label="Lingkup layanan">
                    <li>UI/UX Design</li>
                    <li>Web Development</li>
                    <li>SEO &amp; CMS</li>
                </ul>

                <a href="{{ route('services.public') }}" class="text-link">
                    explore the service <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="service-row__media brand-identity-slider"
                 data-reveal="right"
                 data-delay="140">

                <div class="brand-slider-track">

                    <div class="brand-slide active">
                        <img src="{{ asset('assets/img/layanan/brand-identity/brand-skincare.jpg') }}"
                             alt="Contoh desain identitas brand skincare">
                    </div>

                    <div class="brand-slide">
                        <img src="{{ asset('assets/img/layanan/brand-identity/brand-coffee.jpg') }}"
                             alt="Contoh desain identitas brand coffee">
                    </div>

                    <div class="brand-slide">
                        <img src="{{ asset('assets/img/layanan/brand-identity/brand-hospitality.jpg') }}"
                             alt="Contoh desain identitas brand hospitality">
                    </div>

                    <div class="brand-slide">
                        <img src="{{ asset('assets/img/layanan/brand-identity/brand-fashion.jpg') }}"
                             alt="Contoh desain identitas brand fashion">
                    </div>

                    <div class="brand-slide">
                        <img src="{{ asset('assets/img/layanan/brand-identity/brand-bakery.jpg') }}"
                             alt="Contoh desain identitas brand bakery">
                    </div>

                    <div class="brand-slide">
                        <img src="{{ asset('assets/img/layanan/brand-identity/brand-wellness.jpg') }}"
                             alt="Contoh desain identitas brand wellness">
                    </div>

                </div>

                <button type="button"
                        class="brand-slider-arrow brand-slider-prev"
                        aria-label="Gambar sebelumnya">
                    &#10094;
                </button>

                <button type="button"
                        class="brand-slider-arrow brand-slider-next"
                        aria-label="Gambar berikutnya">
                    &#10095;
                </button>

                <div class="brand-slider-dots" aria-label="Navigasi gambar">
                    <button type="button" class="active" aria-label="Gambar 1"></button>
                    <button type="button" aria-label="Gambar 2"></button>
                    <button type="button" aria-label="Gambar 3"></button>
                    <button type="button" aria-label="Gambar 4"></button>
                    <button type="button" aria-label="Gambar 5"></button>
                    <button type="button" aria-label="Gambar 6"></button>
                </div>
            </div>
        </article>

        <article class="service-row service-row--reverse">
            <div class="service-row__body" data-reveal="right">
                <p class="service-row__label">
                    <span class="service-row__no">02</span> SERVICE / LAYANAN
                </p>

                <h3 class="service-row__title">
                    Social Media<br>Management
                </h3>

                <p class="service-row__desc">
                    Unit kreatif di bawah naungan Shafwah Group yang berfokus pada
                    pengelolaan strategi digital, produksi konten, dan pengembangan
                    brand untuk berbagai kebutuhan bisnis, termasuk properti,
                    pariwisata halal.
                </p>

                <ul class="pill-list" aria-label="Lingkup layanan">
                    <li>Content Planning</li>
                    <li>Content Creation</li>
                    <li>Performance Report</li>
                </ul>

                <a href="{{ route('services.public') }}" class="text-link">
                    explore the service <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="service-row__media service-row__media--social"
                 data-reveal="left"
                 data-delay="140">

                <div class="social-media-background"></div>

                <img
                    src="{{ asset('assets/img/layanan/social-media/social-media-management-mockup.png') }}"
                    alt="Mockup Social Media Management SCM"
                    class="social-media-mockup"
                    loading="lazy"
                >

            </div>
        </article>

        <article class="service-row">
            <div class="service-row__body" data-reveal="left">
                <p class="service-row__label">
                    <span class="service-row__no">03</span> SERVICE / LAYANAN
                </p>

                <h3 class="service-row__title">
                    Web<br>Development
                </h3>

                <p class="service-row__desc">
                    Unit kreatif di bawah naungan Shafwah Group yang berfokus pada
                    pengelolaan strategi digital, produksi konten, dan pengembangan
                    brand untuk berbagai kebutuhan bisnis, termasuk properti,
                    pariwisata halal.
                </p>

                <ul class="pill-list" aria-label="Lingkup layanan">
                    <li>HTML &amp; CSS</li>
                    <li>JavaScript</li>
                    <li>Laravel</li>
                </ul>

                <a href="{{ route('services.public') }}" class="text-link">
                    explore the service <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="service-row__media service-row__media--web"
                 data-reveal="right"
                 data-delay="140">

                <div class="web-preview-window">
                    <div class="web-preview-scroll">

                        <img
                            src="{{ asset('assets/img/layanan/web-development/web-development-landing-page.jpg') }}"
                            alt="Preview desain landing page website"
                            loading="lazy"
                        >

                        <img
                            src="{{ asset('assets/img/layanan/web-development/web-development-landing-page.jpg') }}"
                            alt=""
                            aria-hidden="true"
                        >

                    </div>
                </div>

            </div>
        </article>

    </div>
</section>

    <!-- ===================== OUR CLIENTS ===================== -->
    <section class="clients" id="klien" aria-labelledby="clients-title">
      <div class="container">
        <h2 class="clients__title" id="clients-title" data-reveal>Our Clients</h2>
        <ul class="clients__grid" data-stagger="70" data-client-rotator>
          <li data-reveal="fade"><img src="assets/img/klien/kopi-kenangan.png" alt="Kopi Kenangan" data-asset="klien/kopi-kenangan.png" loading="lazy"></li>
          <li data-reveal="fade"><img src="assets/img/klien/erigo.png" alt="Erigo" data-asset="klien/erigo.png" loading="lazy"></li>
          <li data-reveal="fade"><img src="assets/img/klien/sociolla.png" alt="Sociolla" data-asset="klien/sociolla.png" loading="lazy"></li>
          <li data-reveal="fade"><img src="assets/img/klien/lemonilo.png" alt="Lemonilo" data-asset="klien/lemonilo.png" loading="lazy"></li>
          <li data-reveal="fade"><img src="assets/img/klien/fore.png" alt="Fore" data-asset="klien/fore.png" loading="lazy"></li>
          <li data-reveal="fade"><img src="assets/img/klien/janji-jiwa.png" alt="Janji Jiwa" data-asset="klien/janji-jiwa.png" loading="lazy"></li>
          <li data-reveal="fade"><img src="assets/img/klien/kahf.png" alt="Kahf" data-asset="klien/kahf.png" loading="lazy"></li>
          <li data-reveal="fade"><img src="assets/img/klien/scarlett-whitening.png" alt="Scarlett Whitening" data-asset="klien/scarlett-whitening.png" loading="lazy"></li>
          <li data-reveal="fade"><img src="assets/img/klien/jnt-express.png" alt="J&amp;T Express" data-asset="klien/jnt-express.png" loading="lazy"></li>
          <li data-reveal="fade"><img src="assets/img/klien/traveloka.png" alt="Traveloka" data-asset="klien/traveloka.png" loading="lazy"></li>
          <li data-reveal="fade"><img src="assets/img/klien/ruangguru.png" alt="Ruangguru" data-asset="klien/ruangguru.png" loading="lazy"></li>
          <li data-reveal="fade"><img src="assets/img/klien/moka.png" alt="Moka" data-asset="klien/moka.png" loading="lazy"></li>
        </ul>
      </div>
    </section>

    <!-- ===================== PORTOFOLIO ===================== -->
    <section class="portfolio" id="portofolio" aria-labelledby="portfolio-title">
      <div class="container">
        <h2 class="section-title" id="portfolio-title" data-reveal>Portofolio Shafwah Creative Marketing</h2>

        <div class="portfolio-grid" data-stagger="130">
          <article class="card portfolio-card" data-reveal>
            <div class="portfolio-card__media"><img class="portfolio-card__img" src="assets/img/portofolio/company-profile.png" alt="Pratinjau website company profile Digital Creative Agency" data-asset="portofolio/company-profile.png" loading="lazy"></div>
            <span class="tag">Company Profile</span>
            <h3>Digital Creative Agency</h3>
            <p>Membantu brand, bisnis, dan properti berkembang melalui strategi digital yang terukur, kreatif, dan efektif.</p>
          </article>

          <article class="card portfolio-card" data-reveal>
            <div class="portfolio-card__media"><img class="portfolio-card__img" src="assets/img/portofolio/luxeora.png" alt="Pratinjau website e-commerce Luxeora" data-asset="portofolio/luxeora.png" loading="lazy"></div>
            <span class="tag">E-Commerce</span>
            <h3>Luxeora</h3>
            <p>Membantu brand, bisnis, dan properti berkembang melalui strategi digital yang terukur, kreatif, dan efektif.</p>
          </article>

          <article class="card portfolio-card" data-reveal>
            <div class="portfolio-card__media"><img class="portfolio-card__img" src="assets/img/portofolio/desain-grafis.png" alt="Contoh desain grafis papan iklan properti" data-asset="portofolio/desain-grafis.png" loading="lazy"></div>
            <span class="tag">Desain Grafis</span>
            <h3>Digital Creative Agency</h3>
            <p>Membantu brand, bisnis, dan properti berkembang melalui strategi digital yang terukur, kreatif, dan efektif.</p>
          </article>
        </div>

        <div class="portfolio__cta" data-reveal data-delay="120">
          <a class="btn btn--gradient" href="{{ url('/portofolio') }}">Lihat Semua Portofolio</a>
        </div>
      </div>
    </section>

    

<!-- ===================== TESTIMONI ===================== -->
<section class="testimonial" id="testimoni" aria-labelledby="testimonial-title">
  <div class="container">

    <p class="testimonial__kicker" id="testimonial-title" data-reveal>
      Testimoni
    </p>

    <h2 class="testimonial__title" data-reveal data-delay="80">
      Cerita &amp; Pengalaman Nyata Klien Kami
    </h2>

    <div class="slider" data-slider data-reveal data-delay="120">

      <!-- TOMBOL SEBELUMNYA -->
      <button class="round-btn round-btn--gray"
        type="button"
        data-slider-prev
        aria-label="Testimoni sebelumnya">
        <svg class="icon">
          <use href="#i-chev-left"/>
        </svg>
      </button>

      <div class="slider__viewport">

        <div class="slider__track">

          <!-- KARTU 1: DISPORA KABUPATEN TAPIN -->
          <article class="card testi-card" aria-roledescription="slide">

            <div class="testi-card__project">

              <img
                class="testi-card__img"
                src="assets/img/testimoni/youthpreneur.png"
                alt="Tampilan website Youthpreneur Kabupaten Tapin"
                data-asset="testimoni/youthpreneur.png"
                loading="lazy">

              <span class="tag tag--soft">
                Web App &amp; Portal Inkubasi
              </span>

              <div class="testi-card__meta">
                <div>
                  <h3>Dispora Kabupaten Tapin</h3>
                  <p>Inkubasi Wirausaha Muda Daerah 2026 · Rantau, Kab. Tapin</p>
                </div>

                <p class="stat-badge">
                  <strong>900+</strong>
                  <span>Pemuda &amp; wirausaha terfasilitasi</span>
                </p>
              </div>

            </div>

            <div class="testi-card__quote">

              <div class="testi-card__top">
                <span class="stars" role="img" aria-label="Rating 5 dari 5">
                  <svg class="icon"><use href="#i-star"/></svg>
                  <svg class="icon"><use href="#i-star"/></svg>
                  <svg class="icon"><use href="#i-star"/></svg>
                  <svg class="icon"><use href="#i-star"/></svg>
                  <svg class="icon"><use href="#i-star"/></svg>
                </span>

                <span class="verified">
                  <svg class="icon"><use href="#i-check"/></svg>
                  Klien Terverifikasi
                </span>
              </div>

              <blockquote>
                <p>
                  Platform Youthpreneur menjadi wadah pemuda daerah
                  bertumbuh jadi motor ekonomi nusantara. Seleksi
                  wirausaha muda, mentoring digital marketing, hingga
                  permodalan terkelola rapi dalam satu sistem terintegrasi
                  yang sangat cepat dan mudah diakses.
                </p>
              </blockquote>

              <div class="author">
                <img
                  class="author__avatar"
                  src="assets/img/testimoni/eko-saputra.png"
                  alt=""
                  data-asset="testimoni/eko-saputra.png"
                  loading="lazy">

                <div>
                  <strong>Eko Saputra, S.E., M.M</strong>
                  <span>
                    Kepala Dinas Pemuda dan Olahraga Kabupaten Tapin,
                    Rantau, Tapin
                  </span>
                </div>
              </div>

            </div>
          </article>


          <!-- KARTU 2: BISNIS TRAVEL -->
          <article class="card testi-card" aria-roledescription="slide">

            <div class="testi-card__project">

              <img
                class="testi-card__img"
                src="assets/img/testimoni/travel.png"
                alt="Contoh website bisnis travel"
                data-asset="testimoni/travel.png"
                loading="lazy">

              <span class="tag tag--soft">
                Website Travel &amp; Booking
              </span>

              <div class="testi-card__meta">
                <div>
                  <h3>Bisnis Travel</h3>
                  <p>Website layanan perjalanan dan pemesanan wisata</p>
                </div>

                <p class="stat-badge">
                  <strong>+60%</strong>
                  <span>Contoh peningkatan pemesanan online</span>
                </p>
              </div>

            </div>

            <div class="testi-card__quote">

              <div class="testi-card__top">
                <span class="stars" role="img" aria-label="Rating contoh 5 dari 5">
                  <svg class="icon"><use href="#i-star"/></svg>
                  <svg class="icon"><use href="#i-star"/></svg>
                  <svg class="icon"><use href="#i-star"/></svg>
                  <svg class="icon"><use href="#i-star"/></svg>
                  <svg class="icon"><use href="#i-star"/></svg>
                </span>

                <span class="verified">Contoh Testimoni</span>
              </div>

              <blockquote>
                <p>
                  Website layanan travel memiliki tampilan yang menarik
                  dan mudah digunakan. Informasi paket perjalanan,
                  jadwal keberangkatan, serta layanan pemesanan tersusun
                  lebih jelas sehingga calon pelanggan lebih mudah
                  menemukan perjalanan yang sesuai.
                </p>
              </blockquote>

              <div class="author">
                <div class="author__avatar">RA</div>
                <div>
                  <strong>Rizky Aditya</strong>
                  <span>Pengelola Bisnis Travel (Data dummy)</span>
                </div>
              </div>

            </div>
          </article>


          <!-- KARTU 3: BRAND FASHION -->
          <article class="card testi-card" aria-roledescription="slide">

            <div class="testi-card__project">

              <img
                class="testi-card__img"
                src="assets/img/testimoni/fashion.png"
                alt="Contoh website brand fashion"
                data-asset="testimoni/fashion.png"
                loading="lazy">

              <span class="tag tag--soft">
                Branding &amp; Website Fashion
              </span>

              <div class="testi-card__meta">
                <div>
                  <h3>Brand Fashion</h3>
                  <p>Website katalog produk dan identitas brand fashion</p>
                </div>

                <p class="stat-badge">
                  <strong>+45%</strong>
                  <span>Contoh peningkatan interaksi pelanggan</span>
                </p>
              </div>

            </div>

            <div class="testi-card__quote">

              <div class="testi-card__top">
                <span class="stars" role="img" aria-label="Rating contoh 5 dari 5">
                  <svg class="icon"><use href="#i-star"/></svg>
                  <svg class="icon"><use href="#i-star"/></svg>
                  <svg class="icon"><use href="#i-star"/></svg>
                  <svg class="icon"><use href="#i-star"/></svg>
                  <svg class="icon"><use href="#i-star"/></svg>
                </span>

                <span class="verified">Contoh Testimoni</span>
              </div>

              <blockquote>
                <p>
                  Tampilan website berhasil merepresentasikan karakter
                  brand dengan lebih modern dan profesional. Katalog
                  produk ditampilkan secara menarik sehingga pelanggan
                  dapat melihat koleksi dan informasi produk dengan
                  lebih mudah.
                </p>
              </blockquote>

              <div class="author">
                <div class="author__avatar">NA</div>
                <div>
                  <strong>Nadia Amara</strong>
                  <span>Owner Brand Fashion (Data dummy)</span>
                </div>
              </div>

            </div>
          </article>


          <!-- KARTU 4: BISNIS KULINER -->
          <article class="card testi-card" aria-roledescription="slide">

            <div class="testi-card__project">

              <img
                class="testi-card__img"
                src="assets/img/testimoni/kuliner.png"
                alt="Contoh website bisnis kuliner"
                data-asset="testimoni/kuliner.png"
                loading="lazy">

              <span class="tag tag--soft">
                Website &amp; Digital Marketing
              </span>

              <div class="testi-card__meta">
                <div>
                  <h3>Bisnis Kuliner</h3>
                  <p>Website informasi menu dan pemesanan makanan</p>
                </div>

                <p class="stat-badge">
                  <strong>+50%</strong>
                  <span>Contoh peningkatan jangkauan pelanggan</span>
                </p>
              </div>

            </div>

            <div class="testi-card__quote">

              <div class="testi-card__top">
                <span class="stars" role="img" aria-label="Rating contoh 5 dari 5">
                  <svg class="icon"><use href="#i-star"/></svg>
                  <svg class="icon"><use href="#i-star"/></svg>
                  <svg class="icon"><use href="#i-star"/></svg>
                  <svg class="icon"><use href="#i-star"/></svg>
                  <svg class="icon"><use href="#i-star"/></svg>
                </span>

                <span class="verified">Contoh Testimoni</span>
              </div>

              <blockquote>
                <p>
                  Website membantu pelanggan mengenal produk dan menu
                  yang tersedia dengan lebih praktis. Informasi produk,
                  tampilan visual, dan akses pemesanan disajikan secara
                  terstruktur sehingga pengalaman pelanggan menjadi
                  lebih nyaman.
                </p>
              </blockquote>

              <div class="author">
                <div class="author__avatar">DF</div>
                <div>
                  <strong>Dinda Febriani</strong>
                  <span>Pengelola Bisnis Kuliner (Data dummy)</span>
                </div>
              </div>

            </div>
          </article>


          <!-- KARTU 5: PERUSAHAAN PROPERTI -->
          <article class="card testi-card" aria-roledescription="slide">

            <div class="testi-card__project">

              <img
                class="testi-card__img"
                src="assets/img/testimoni/properti.png"
                alt="Contoh website perusahaan properti"
                data-asset="testimoni/properti.png"
                loading="lazy">

              <span class="tag tag--soft">
                Website Development
              </span>

              <div class="testi-card__meta">
                <div>
                  <h3>Perusahaan Properti</h3>
                  <p>Website company profile dan informasi properti</p>
                </div>

                <p class="stat-badge">
                  <strong>+75%</strong>
                  <span>Contoh peningkatan kunjungan website</span>
                </p>
              </div>

            </div>

            <div class="testi-card__quote">

              <div class="testi-card__top">
                <span class="stars" role="img" aria-label="Rating contoh 5 dari 5">
                  <svg class="icon"><use href="#i-star"/></svg>
                  <svg class="icon"><use href="#i-star"/></svg>
                  <svg class="icon"><use href="#i-star"/></svg>
                  <svg class="icon"><use href="#i-star"/></svg>
                  <svg class="icon"><use href="#i-star"/></svg>
                </span>

                <span class="verified">Contoh Testimoni</span>
              </div>

              <blockquote>
                <p>
                  Website company profile yang dibuat memiliki tampilan
                  modern dan mudah digunakan. Informasi perusahaan
                  tersusun lebih rapi sehingga calon pelanggan dapat
                  mengenal layanan dan properti yang ditawarkan dengan
                  lebih mudah.
                </p>
              </blockquote>

              <div class="author">
                <div class="author__avatar">SA</div>
                <div>
                  <strong>Sarah Amelia</strong>
                  <span>Marketing Manager (Data dummy)</span>
                </div>
              </div>

            </div>
          </article>

        </div>
      </div>

      <!-- TOMBOL BERIKUTNYA -->
      <button class="round-btn round-btn--gray"
        type="button"
        data-slider-next
        aria-label="Testimoni berikutnya">
        <svg class="icon">
          <use href="#i-chev-right"/>
        </svg>
      </button>

    </div>
  </div>
</section>

        <!-- Banner ajakan -->
        <div class="cta-banner" data-stagger="130" data-reveal="fade">
          <h2 data-reveal>Siap Mengembangkan Bisnis Anda Bersama SCM?</h2>
          <p data-reveal>Diskusikan kebutuhan Anda dan dapatkan rekomendasi strategi digital yang tepat.</p>
          <a class="btn btn--white" data-reveal href="https://wa.me/6285173449119?text=Halo%20SCM%2C%20saya%20ingin%20berkonsultasi%20tentang%20layanan%20Shafwah%20Creative%20Marketing." target="_blank" rel="noopener">
            <svg class="icon icon--wa"><use href="#i-whatsapp"/></svg>
            Konsultasi Sekarang
            <svg class="icon"><use href="#i-arrow-right"/></svg>
          </a>
        </div>
      </div>
    </section>

    <!-- ===================== HUBUNGI KAMI ===================== -->
    <section class="contact" id="kontak" aria-labelledby="contact-title">
      <div class="container">
        <h2 class="section-title" id="contact-title" data-reveal>Hubungi Kami</h2>
        <p class="section-lead" data-reveal data-delay="90">Punya pertanyaan atau ingin berdiskusi lebih lanjut? Kami siap membantu</p>

        
<div class="contact-layout">

  <!-- KOLOM KIRI: FORMULIR KONSULTASI -->
  <div class="contact-form-card" data-reveal="left" data-delay="120">

    <div class="contact-form-heading">
      <span class="contact-form-label">LET'S DISCUSS</span>
      <h3>Formulir Permintaan Konsultasi</h3>
      <p>
        Silakan lengkapi formulir berikut untuk menyampaikan kebutuhan
        dan berkonsultasi dengan tim Shafwah Creative Marketing.
      </p>
    </div>

    <form
    id="consultationForm"
    class="consultation-form"
    action="{{ route('contact-messages.store') }}"
    method="POST">

    @csrf

      <div class="form-group">
        <label for="consult-name">Nama Lengkap <span>*</span></label>
        <input
          type="text"
          id="consult-name"
          name="name"
          value="{{ old('name') }}"
          placeholder="Masukkan nama lengkap"
          autocomplete="name"
          required>
        <small class="form-error" id="name-error"></small>
      </div>

      <div class="form-group">
        <label for="consult-company">Nama Perusahaan</label>
        <input
          type="text"
          id="consult-company"
          name="company"
          value="{{ old('company') }}"
          placeholder="Nama perusahaan atau bisnis"
          autocomplete="organization">
      </div>

      <div class="form-group">
        <label for="consult-email">Email <span>*</span></label>
        <input
          type="email"
          id="consult-email"
          name="email"
          value="{{ old('email') }}"
          placeholder="nama@email.com"
          autocomplete="email"
          required>
        <small class="form-error" id="email-error"></small>
      </div>

      <div class="form-group">
        <label for="consult-whatsapp">Nomor WhatsApp <span>*</span></label>
        <input
          type="tel"
          id="consult-whatsapp"
          name="whatsapp"
          value="{{ old('whatsapp') }}"
          placeholder="Contoh: 081234567890"
          autocomplete="tel"
          inputmode="tel"
          required>
        <small class="form-error" id="whatsapp-error"></small>
      </div>

      <div class="form-group">
        <label for="consult-service">Layanan yang Diminati <span>*</span></label>
        <select id="consult-service" name="service" required>
    <option value="">Pilih layanan yang diminati</option>

    <option value="Brand Identity & Design"
        {{ old('service') == 'Brand Identity & Design' ? 'selected' : '' }}>
        Brand Identity &amp; Design
    </option>

    <option value="Social Media Management"
        {{ old('service') == 'Social Media Management' ? 'selected' : '' }}>
        Social Media Management
    </option>

    <option value="Web Development"
        {{ old('service') == 'Web Development' ? 'selected' : '' }}>
        Web Development
    </option>
</select>
        <small class="form-error" id="service-error"></small>
      </div>

      <div class="form-group">
        <label for="consult-description">Deskripsi Kebutuhan <span>*</span></label>
        <textarea
    id="consult-description"
    name="message"
    rows="4"
    placeholder="Ceritakan kebutuhan atau proyek yang ingin Anda konsultasikan..."
    required>{{ old('message') }}</textarea>
        <small class="form-error" id="description-error"></small>
      </div>

      <button type="submit" class="btn btn--gradient consultation-submit">
        Kirim Permintaan
        <svg class="icon">
          <use href="#i-arrow-right"/>
        </svg>
      </button>

      <p class="form-note">* Wajib diisi</p>

      {{-- Notifikasi berhasil --}}
@if (session('success'))
    <div class="form-feedback success" role="status" aria-live="polite">
        {{ session('success') }}
    </div>
@endif

{{-- Notifikasi validasi --}}
@if ($errors->any())
    <div class="form-feedback error" role="alert">
        <strong>Mohon periksa kembali formulir Anda:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    </form>
  </div>

  <!-- KOLOM KANAN: INFORMASI KONTAK DAN GOOGLE MAPS -->
  <div class="contact-side">

    <div class="contact-map" data-reveal="right" data-delay="120">
      <iframe
        title="Lokasi Shafwah Business Center di Google Maps"
        src="https://www.google.com/maps?q=Shafwah+Business+Center+Jl.+Trikora+Banjarbaru&amp;output=embed"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        allowfullscreen>
      </iframe>

      <a
        class="btn btn--outline"
        href="https://www.google.com/maps/search/?api=1&amp;query=Shafwah+Business+Center+Jl.+Trikora+Banjarbaru"
        target="_blank"
        rel="noopener">
        Lihat di Google Maps
        <svg class="icon">
          <use href="#i-arrow-up-right"/>
        </svg>
      </a>
    </div>

    <dl class="contact-info" data-stagger="130">

      <div data-reveal>
        <dt>Whatsapp</dt>
        <dd>
          <a href="https://wa.me/6285173449119" target="_blank" rel="noopener">
            +62 851-7344-9119
          </a>
        </dd>
      </div>

      <div data-reveal>
        <dt>Email</dt>
        <dd>
          <a href="mailto:shimagiagency@gmail.com">
            shimagiagency@gmail.com
          </a>
        </dd>
      </div>

      <div data-reveal>
        <dt>Address</dt>
        <dd>
          Jl. Trikora Ruko Shafwah Business Center no. 12-14,
          Banjarbaru, Kalimantan Selatan
        </dd>
      </div>

    </dl>

  </div>
</div>
    </section>
  </main>

  <!-- ===================== FOOTER ===================== -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid" data-stagger="110">
        <div class="footer-brand" data-reveal>
          <div class="footer-brand__head">
            <img src="assets/img/logo-scm-studio-light.png" alt="SCM Studio" width="80" height="38">
            <span class="footer-brand__sep" aria-hidden="true"></span>
            <p><strong>Shafwah Creative Marketing</strong><br>Part of Shafwah Group</p>
          </div>
          <p class="footer-brand__desc">Divisi creative marketing dari Shafwah Group yang fokus pada strategi, produksi konten, dan pengelolaan digital untuk pertumbuhan bisnis halal yang berkelanjutan.</p>
          <ul class="social" aria-label="Media sosial SCM">
            <li><a href="https://www.instagram.com/shafwahproperty/" aria-label="Instagram Shafwah Property"><svg class="icon"><use href="#i-instagram"/></svg></a></li>
            <li><a href="https://www.youtube.com/@shafwahroyalproperty" aria-label="YouTube Shafwah Royal Property"><svg class="icon"><use href="#i-youtube"/></svg></a></li>
            <li><a href="https://www.linkedin.com/search/results/companies/?keywords=Shafwah%20Royal%20Property" aria-label="LinkedIn Shafwah Royal Property"><svg class="icon"><use href="#i-linkedin"/></svg></a></li>
            <li><a href="https://www.tiktok.com/@shafwahproperty" aria-label="TikTok Shafwah Property"><svg class="icon"><use href="#i-tiktok"/></svg></a></li>
            <li><a href="https://www.facebook.com/informahbanjarbaru" aria-label="Facebook Shafwah Royal Property"><svg class="icon"><use href="#i-facebook"/></svg></a></li>
            <li><a href="https://wa.me/6285173449119" target="_blank" rel="noopener" aria-label="WhatsApp"><svg class="icon"><use href="#i-whatsapp"/></svg></a></li>
          </ul>
        </div>

        <nav class="footer-col" aria-label="Navigasi footer" data-reveal>
          <h3>Navigasi</h3>
          <ul>
            <li><a href="{{ url('/') }}#beranda" class="is-active" aria-current="page">Beranda</a></li>
            <li><a href="{{ url('/') }}#tentang">Tentang Kami</a></li>
            <li><a href="{{ url('/') }}#layanan">Layanan</a></li>
            <li><a href="{{ url('/') }}#portofolio">Portofolio</a></li>
          </ul>
        </nav>

        
<div class="footer-col" data-reveal>
    <h3>Layanan Kami</h3>
    <ul>
        @foreach ($footerServices as $service)
            <li>
                <a href="{{ url('/layanan') }}#{{ $service->slug }}">
                    {{ $service->name }}
                </a>
            </li>
        @endforeach
    </ul>
</div>


        <div class="footer-col footer-col--contact" data-reveal>
          <h3>Hubungi Kami</h3>
          <ul>
            <li><svg class="icon"><use href="#i-phone"/></svg><a href="https://wa.me/6285173449119" target="_blank" rel="noopener">+62 851-7344-9119</a></li>
            <li><svg class="icon"><use href="#i-mail"/></svg><a href="mailto:shimagiagency@gmail.com">shimagiagency@gmail.com</a></li>
            <li><svg class="icon"><use href="#i-pin"/></svg><span>Jl. Trikora Ruko Shafwah Business Center no. 12-14, Banjarbaru, Kalimantan Selatan</span></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom" data-reveal="fade" data-delay="200">
        <p>&copy; <span data-year>2026</span> Shafwah Creative Marketing. All rights reserved.</p>
        <p>A part of <strong>Shafwah Group</strong></p>
      </div>
    </div>

    <button class="to-top" type="button" aria-label="Kembali ke atas" data-to-top>
      <svg class="icon"><use href="#i-chev-up"/></svg>
    </button>
  </footer>

  <script src="{{ asset('assets/js/main.js') }}"></script>
  <script src="{{ asset('assets/js/clients-data.js') }}"></script>
  <script src="{{ asset('assets/js/clients.js') }}"></script>

  <script>
    /* ---------- DARK MODE SWITCH ---------- */
    document.addEventListener("DOMContentLoaded", function () {
      const themeToggle = document.getElementById("themeToggle");
      const savedTheme = localStorage.getItem("scm-theme");

      if (!themeToggle) return;

      // Terapkan tema yang tersimpan
      if (savedTheme === "dark") {
        document.body.classList.add("dark-mode");
        themeToggle.checked = true;
      }

      // Ganti tema saat switch diklik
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
