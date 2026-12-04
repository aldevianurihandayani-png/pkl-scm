
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Tentang Kami | Shafwah Creative Marketing</title>
    <meta name="description" content="Kenali Shafwah Creative Marketing, visi misi, nilai perusahaan, keunggulan, dan alur kerja kami.">

    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
                        <a href="{{ url('/') }}#tentang"
                        class="is-active"
                        aria-current="page">Tentang Kami</a>
                    </li>
                    <li>
                        <a href="{{ url('/') }}#layanan">Layanan</a>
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


    <main id="konten">

        <!-- ================= HERO TENTANG KAMI ================= -->
        <section class="about-page-hero">
            <div class="container about-page-hero__inner">

                <div class="about-page-hero__content">

                    <span class="about-page-hero__label">
                        Tentang Kami
                    </span>

                    <h1>
                        Creative Marketing Partner
                        untuk Pertumbuhan Bisnis Anda
                    </h1>

                    <p>
                        Shafwah Creative Marketing hadir sebagai mitra kreatif
                        yang membantu bisnis membangun identitas, memperkuat
                        strategi digital, dan menghadirkan solusi kreatif
                        melalui layanan branding, digital marketing,
                        dan teknologi.
                    </p>

                    <div class="about-page-hero__actions">
                        <a href="{{ url('/') }}#kontak"
                           class="btn btn--gradient">
                            Hubungi Kami
                            <span aria-hidden="true">→</span>
                        </a>

                        <a href="{{ url('/portofolio') }}"
                           class="btn btn--outline">
                            Lihat Portofolio
                        </a>
                    </div>

                </div>

                <div class="about-page-hero__visual">
                    <!-- Ganti dengan foto atau ilustrasi SCM jika sudah tersedia -->
                    <div class="about-page-hero__image">
                        <span>Shafwah Creative Marketing</span>
                    </div>
                </div>

            </div>
        </section>


        <!-- ================= PROFIL SCM ================= -->
        <section class="company-story" id="profil-scm">
            <div class="container">

                <div class="section-heading">
                    <span class="section-eyebrow">Mengenal Kami</span>
                    <h2 class="section-title">
                        Tentang Shafwah Creative Marketing
                    </h2>
                </div>

                <div class="company-story__content">
                    <p>
                        Shafwah Creative Marketing (SCM) merupakan divisi
                        creative marketing di bawah naungan Shafwah Group
                        yang berfokus pada pengembangan strategi digital,
                        branding, serta produksi konten untuk mendukung
                        pertumbuhan bisnis.
                    </p>

                    <p>
                        SCM hadir untuk membantu bisnis dan berbagai unit
                        usaha dalam membangun identitas brand, meningkatkan
                        kehadiran digital, serta menghadirkan solusi pemasaran
                        yang kreatif, terukur, dan relevan.
                    </p>

                    <p>
                        Melalui kolaborasi, inovasi, dan pemanfaatan teknologi,
                        SCM berkomitmen memberikan layanan yang mendukung
                        pertumbuhan bisnis secara berkelanjutan.
                    </p>
                </div>

            </div>
        </section>


        <!-- ================= VISI DAN MISI ================= -->
        <section class="about-vision-mission" id="visi-misi">
            <div class="container">

                <div class="section-heading">
                    <span class="section-eyebrow">Arah dan Tujuan</span>
                    <h2 class="section-title">Visi &amp; Misi SCM</h2>
                    <p class="section-lead">
                        Menjadi landasan dalam setiap langkah dan layanan
                        yang kami hadirkan.
                    </p>
                </div>

                <div class="vm-grid">

                    <article class="card vm-card">
                        <span class="icon-circle icon-circle--lg">
                            <svg class="icon">
                                <use href="#i-telescope"/>
                            </svg>
                        </span>

                        <h3 class="vm-card__title">Visi</h3>

                        <p class="vm-card__text">
                            Menjadi mitra creative marketing terpercaya
                            dalam mendorong pertumbuhan bisnis halal,
                            profesional, dan berkelanjutan.
                        </p>
                    </article>


                    <article class="card vm-card">
                        <span class="icon-circle icon-circle--lg">
                            <svg class="icon">
                                <use href="#i-target"/>
                            </svg>
                        </span>

                        <h3 class="vm-card__title">Misi</h3>

                        <ul class="check-list">
                            <li>
                                <svg class="icon"><use href="#i-check"/></svg>
                                Menyediakan layanan pemasaran digital
                                yang kreatif dan efektif.
                            </li>

                            <li>
                                <svg class="icon"><use href="#i-check"/></svg>
                                Membangun identitas brand yang kuat
                                dan relevan.
                            </li>

                            <li>
                                <svg class="icon"><use href="#i-check"/></svg>
                                Menghasilkan konten berkualitas untuk
                                meningkatkan engagement.
                            </li>

                            <li>
                                <svg class="icon"><use href="#i-check"/></svg>
                                Mengoptimalkan teknologi digital untuk
                                mendukung pertumbuhan bisnis.
                            </li>
                        </ul>
                    </article>

                </div>
            </div>
        </section>


        <!-- ================= CORE VALUES ================= -->
        <section class="core-values" id="nilai-perusahaan">
            <div class="container">

                <div class="section-heading">
                    <span class="section-eyebrow">Prinsip Kami</span>
                    <h2 class="section-title">
                        Nilai Perusahaan <span>(Core Values)</span>
                    </h2>
                    <p class="section-lead">
                        Nilai-nilai yang menjadi pedoman kami dalam bekerja,
                        berkolaborasi, dan memberikan layanan terbaik.
                    </p>
                </div>

                <div class="core-values__grid">

                    <article class="card value-card">
                        <span class="value-card__icon">✦</span>
                        <h3>Integritas</h3>
                        <p>
                            Menjunjung tinggi kejujuran, tanggung jawab,
                            dan kepercayaan dalam setiap pekerjaan.
                        </p>
                    </article>

                    <article class="card value-card">
                        <span class="value-card__icon">★</span>
                        <h3>Kualitas</h3>
                        <p>
                            Mengutamakan hasil kerja terbaik melalui
                            ketelitian, profesionalisme, dan standar mutu.
                        </p>
                    </article>

                    <article class="card value-card">
                        <span class="value-card__icon">♡</span>
                        <h3>Komitmen Pelanggan</h3>
                        <p>
                            Memahami kebutuhan pelanggan dan memberikan
                            solusi yang sesuai dengan tujuan mereka.
                        </p>
                    </article>

                    <article class="card value-card">
                        <span class="value-card__icon">◎</span>
                        <h3>Kerja Sama</h3>
                        <p>
                            Membangun kolaborasi yang baik untuk mencapai
                            tujuan bersama.
                        </p>
                    </article>

                    <article class="card value-card">
                        <span class="value-card__icon">♙</span>
                        <h3>Personal Accountability</h3>
                        <p>
                            Bertanggung jawab atas tugas, keputusan,
                            dan hasil pekerjaan masing-masing.
                        </p>
                    </article>

                    <article class="card value-card">
                        <span class="value-card__icon">♧</span>
                        <h3>Agen Perubahan</h3>
                        <p>
                            Terbuka terhadap inovasi dan terus mendorong
                            perubahan ke arah yang lebih baik.
                        </p>
                    </article>

                    <article class="card value-card">
                        <span class="value-card__icon">◇</span>
                        <h3>Menjunjung Keragaman</h3>
                        <p>
                            Menghargai perbedaan sudut pandang,
                            latar belakang, dan ide setiap individu.
                        </p>
                    </article>

                    <article class="card value-card">
                        <span class="value-card__icon">🏆</span>
                        <h3>Keinginan Untuk Menang</h3>
                        <p>
                            Memiliki semangat untuk terus berkembang,
                            mencapai target, dan memberikan hasil terbaik.
                        </p>
                    </article>

                </div>
            </div>
        </section>


        <!-- ================= MENGAPA MEMILIH SCM ================= -->
        <section class="why about-why" id="keunggulan">
            <div class="container">

                <div class="section-heading">
                    <span class="section-eyebrow">Keunggulan Kami</span>
                    <h2 class="section-title">Mengapa Memilih SCM?</h2>
                    <p class="section-lead">
                        Kami berkomitmen memberikan solusi kreatif dan
                        strategi digital terbaik untuk mendukung
                        pertumbuhan bisnis Anda.
                    </p>
                </div>

                <div class="why-grid">

                    <article class="card why-card">
                        <span class="icon-circle">
                            <svg class="icon"><use href="#i-users"/></svg>
                        </span>
                        <div>
                            <h3>Tim Profesional</h3>
                            <p>
                                Didukung oleh tim yang berpengalaman
                                di bidangnya.
                            </p>
                        </div>
                    </article>

                    <article class="card why-card">
                        <span class="icon-circle">
                            <svg class="icon"><use href="#i-target"/></svg>
                        </span>
                        <div>
                            <h3>Strategi Tepat Sasaran</h3>
                            <p>
                                Solusi yang disesuaikan dengan kebutuhan
                                dan tujuan bisnis.
                            </p>
                        </div>
                    </article>

                    <article class="card why-card">
                        <span class="icon-circle">
                            <svg class="icon"><use href="#i-chart"/></svg>
                        </span>
                        <div>
                            <h3>Hasil Terukur</h3>
                            <p>
                                Berorientasi pada data dan capaian
                                yang jelas.
                            </p>
                        </div>
                    </article>

                    <article class="card why-card">
                        <span class="icon-circle">
                            <svg class="icon"><use href="#i-bulb"/></svg>
                        </span>
                        <div>
                            <h3>Kreatif &amp; Inovatif</h3>
                            <p>
                                Menghadirkan ide segar yang relevan
                                dengan perkembangan tren digital.
                            </p>
                        </div>
                    </article>

                </div>
            </div>
        </section>


        <!-- ===================== ALUR KERJA ===================== -->
    <section class="workflow" id="alur-kerja" aria-labelledby="workflow-title">
      <div class="container">
        <h2 class="section-title" id="workflow-title" data-reveal>Alur Kerja</h2>

        <ol class="steps" data-stagger="170">
          <li class="step" data-reveal="none">
            <span class="step__no">01</span>
            <div class="card step__card">
              <img class="step__img" src="assets/img/alur/01-konsultasi-awal.png" alt="" data-asset="alur/01-konsultasi-awal.png" loading="lazy">
              <h3>Konsultasi Awal</h3>
              <p>Menggali kebutuhan, tujuan bisnis, dan ruang lingkup projek Anda</p>
            </div>
          </li>
          <li class="step" data-reveal="none">
            <span class="step__no">02</span>
            <div class="card step__card">
              <img class="step__img" src="assets/img/alur/02-perencanaan-strategi.png" alt="" data-asset="alur/02-perencanaan-strategi.png" loading="lazy">
              <h3>Perencanaan Strategi</h3>
              <p>Menyusun strategi, konsep kreatif, dan rencana eksekusi yang sesuai dengan kebutuhan bisnis</p>
            </div>
          </li>
          <li class="step" data-reveal="none">
            <span class="step__no">03</span>
            <div class="card step__card">
              <img class="step__img" src="assets/img/alur/03-produksi-implementasi.png" alt="" data-asset="alur/03-produksi-implementasi.png" loading="lazy">
              <h3>Produksi &amp; Implementasi</h3>
              <p>Melakukan pengembangan, produksi konten, atau pembangunan sistem sesuai rencana</p>
            </div>
          </li>
          <li class="step" data-reveal="none">
            <span class="step__no">04</span>
            <div class="card step__card">
              <img class="step__img" src="assets/img/alur/04-review-penyesuaian.png" alt="" data-asset="alur/04-review-penyesuaian.png" loading="lazy">
              <h3>Review &amp; Penyesuaian</h3>
              <p>Presentasi hasil, evaluasi bersama, dan penyesuaian berdasarkan masukan Anda</p>
            </div>
          </li>
          <li class="step" data-reveal="none">
            <span class="step__no">05</span>
            <div class="card step__card">
              <img class="step__img" src="assets/img/alur/05-go-live-evaluasi.png" alt="" data-asset="alur/05-go-live-evaluasi.png" loading="lazy">
              <h3>Go Live &amp; Evaluasi</h3>
              <p>Peluncuran hasil akhir (website, kampanye, atau brand), serta evaluasi untuk pengembangan selanjutnya</p>
            </div>
          </li>
        </ol>
      </div>
    </section>


        <!-- ================= TIM KAMI (OPSIONAL) ================= -->
        <!--
        Aktifkan bagian ini jika foto, nama, dan jabatan anggota tim
        sudah tersedia dan mendapat persetujuan untuk ditampilkan.

        <section class="team-section" id="tim-kami">
            <div class="container">
                <h2 class="section-title">Tim Kami</h2>
                <p class="section-lead">
                    Kenali orang-orang di balik Shafwah Creative Marketing.
                </p>

                <div class="team-grid">
                    Isi kartu anggota tim di bagian ini.
                </div>
            </div>
        </section>
        -->


        <!-- ================= PARTNER KAMI (OPSIONAL) ================= -->
        <!--
        Tampilkan bagian ini hanya jika logo partner sudah terkonfirmasi.
        Jangan menggunakan logo unit bisnis Shafwah Group sebagai logo partner.
        -->


        <!-- ================= CTA KONSULTASI ================= -->
        <section class="about-cta">
            <div class="container">

                <div class="about-cta__content">
                    <span class="section-eyebrow">Let's Collaborate</span>

                    <h2>
                        Siap Mengembangkan Bisnis Anda Bersama SCM?
                    </h2>

                    <p>
                        Diskusikan kebutuhan Anda dan temukan solusi
                        kreatif serta strategi digital yang tepat
                        bersama tim kami.
                    </p>

                    <a class="btn btn--white"
                       href="https://wa.me/6285173449119?text=Halo%20SCM%2C%20saya%20ingin%20berkonsultasi%20tentang%20layanan%20Shafwah%20Creative%20Marketing."
                       target="_blank"
                       rel="noopener">
                        Konsultasi Sekarang
                        <span aria-hidden="true">→</span>
                    </a>
                </div>

            </div>
        </section>

    </main>


<!-- ===================== FOOTER ===================== -->
<footer class="site-footer">
    <div class="container">

        <div class="footer-grid" data-stagger="110">

            <!-- BRAND -->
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

                <!-- MEDIA SOSIAL -->
                <ul class="social" aria-label="Media sosial SCM">
                    <li>
                        <a href="https://www.instagram.com/shafwahproperty/"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="Instagram Shafwah Property">
                            <svg class="icon"><use href="#i-instagram"/></svg>
                        </a>
                    </li>

                    <li>
                        <a href="https://www.youtube.com/@shafwahroyalproperty"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="YouTube Shafwah Royal Property">
                            <svg class="icon"><use href="#i-youtube"/></svg>
                        </a>
                    </li>

                    <li>
                        <a href="https://www.linkedin.com/search/results/companies/?keywords=Shafwah%20Royal%20Property"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="LinkedIn Shafwah Royal Property">
                            <svg class="icon"><use href="#i-linkedin"/></svg>
                        </a>
                    </li>

                    <li>
                        <a href="https://www.tiktok.com/@shafwahproperty"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="TikTok Shafwah Property">
                            <svg class="icon"><use href="#i-tiktok"/></svg>
                        </a>
                    </li>

                    <li>
                        <a href="https://www.facebook.com/informahbanjarbaru"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="Facebook Shafwah Royal Property">
                            <svg class="icon"><use href="#i-facebook"/></svg>
                        </a>
                    </li>

                    <li>
                        <a href="https://wa.me/6285173449119"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="WhatsApp">
                            <svg class="icon"><use href="#i-whatsapp"/></svg>
                        </a>
                    </li>
                </ul>
            </div>


            <!-- NAVIGASI -->
            <nav class="footer-col" aria-label="Navigasi footer" data-reveal>
                <h3>Navigasi</h3>
                <ul>
                    <li>
                        <a href="{{ url('/') }}#beranda">Beranda</a>
                    </li>
                    <li>
                        <a href="{{ route('tentang') }}"
                           class="is-active"
                           aria-current="page">Tentang Kami</a>
                    </li>
                    <li>
                        <a href="{{ url('/') }}#layanan">Layanan</a>
                    </li>
                    <li>
                        <a href="{{ url('/portofolio') }}">Portofolio</a>
                    </li>
                </ul>
            </nav>


            <!-- LAYANAN -->
            <div class="footer-col" data-reveal>
                <h3>Layanan Kami</h3>
                <ul>
                    <li><a href="{{ url('/') }}#layanan">Digital Marketing</a></li>
                    <li><a href="{{ url('/') }}#layanan">Branding &amp; Identity</a></li>
                    <li><a href="{{ url('/') }}#layanan">Content Production</a></li>
                    <li><a href="{{ url('/') }}#layanan">Website Development</a></li>
                    <li><a href="{{ url('/') }}#layanan">Social Media Management</a></li>
                    <li><a href="{{ url('/') }}#layanan">Campaign &amp; Ads Management</a></li>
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
                           rel="noopener noreferrer">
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

            <p>A part of <strong>Shafwah Group</strong></p>
        </div>

    </div>

    <!-- TOMBOL KEMBALI KE ATAS -->
    <button class="to-top"
            type="button"
            aria-label="Kembali ke atas"
            data-to-top>
        <svg class="icon"><use href="#i-chev-up"/></svg>
    </button>
</footer>


<!-- ===================== SVG SPRITE IKON ===================== -->
<svg width="0" height="0"
     style="position:absolute"
     aria-hidden="true"
     focusable="false">
    <defs>

        <!-- CHECK -->
        <symbol id="i-check" viewBox="0 0 24 24">
            <path d="M5 12.5l4.5 4.5L19 7.5"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2.2"
                  stroke-linecap="round"
                  stroke-linejoin="round"/>
        </symbol>

        <!-- TELESCOPE -->
        <symbol id="i-telescope" viewBox="0 0 24 24">
            <g fill="none"
               stroke="currentColor"
               stroke-width="1.9"
               stroke-linecap="round"
               stroke-linejoin="round">
                <path d="M3.5 12.5l12.2-6 2.1 4.2-12.2 6z"/>
                <path d="M15.7 6.5l3.1-1.5 2 4-3.1 1.5"/>
                <path d="M9.5 15.5L8 21M12.3 14L15 21M12 18.5v2.5"/>
            </g>
        </symbol>

        <!-- TARGET -->
        <symbol id="i-target" viewBox="0 0 24 24">
            <g fill="none"
               stroke="currentColor"
               stroke-width="1.9"
               stroke-linecap="round"
               stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <circle cx="12" cy="12" r="5"/>
                <circle cx="12" cy="12" r="1.2" fill="currentColor"/>
            </g>
        </symbol>

        <!-- USERS -->
        <symbol id="i-users" viewBox="0 0 24 24">
            <g fill="none"
               stroke="currentColor"
               stroke-width="1.9"
               stroke-linecap="round"
               stroke-linejoin="round">
                <circle cx="9" cy="8.5" r="3"/>
                <circle cx="17" cy="9.5" r="2.4"/>
                <path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6"/>
                <path d="M15.6 13.4c3-.4 5.4 1.7 5.4 4.6"/>
            </g>
        </symbol>

        <!-- CHART -->
        <symbol id="i-chart" viewBox="0 0 24 24">
            <g fill="currentColor">
                <rect x="3.5" y="13" width="3.4" height="7" rx="1"/>
                <rect x="9" y="9" width="3.4" height="11" rx="1"/>
                <rect x="14.5" y="11" width="3.4" height="9" rx="1"/>
            </g>
            <path d="M3.5 8.5l5.2-3.6 4 2.6 6.8-4.3"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.9"
                  stroke-linecap="round"
                  stroke-linejoin="round"/>
        </symbol>

        <!-- BULB -->
        <symbol id="i-bulb" viewBox="0 0 24 24">
            <g fill="none"
               stroke="currentColor"
               stroke-width="1.9"
               stroke-linecap="round"
               stroke-linejoin="round">
                <path d="M12 3a6 6 0 0 0-3.6 10.8c.7.5 1.1 1.3 1.1 2.2h5c0-.9.4-1.7 1.1-2.2A6 6 0 0 0 12 3z"/>
                <path d="M9.5 18.5h5M10.5 21h3"/>
            </g>
        </symbol>

        <!-- PHONE -->
        <symbol id="i-phone" viewBox="0 0 24 24">
            <path d="M5.5 3.5h3.6l1.8 4.6-2.3 1.4a11 11 0 0 0 5.4 5.4l1.4-2.3 4.6 1.8v3.6a2 2 0 0 1-2.2 2A16.5 16.5 0 0 1 3.5 5.7a2 2 0 0 1 2-2.2z"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.8"
                  stroke-linejoin="round"/>
        </symbol>

        <!-- MAIL -->
        <symbol id="i-mail" viewBox="0 0 24 24">
            <g fill="none"
               stroke="currentColor"
               stroke-width="1.8"
               stroke-linecap="round"
               stroke-linejoin="round">
                <rect x="3" y="5" width="18" height="14" rx="2"/>
                <path d="M3.5 7l8.5 6 8.5-6"/>
            </g>
        </symbol>

        <!-- PIN -->
        <symbol id="i-pin" viewBox="0 0 24 24">
            <g fill="none"
               stroke="currentColor"
               stroke-width="1.8"
               stroke-linecap="round"
               stroke-linejoin="round">
                <path d="M12 21s-7-6.1-7-11.2a7 7 0 0 1 14 0C19 14.9 12 21 12 21z"/>
                <circle cx="12" cy="9.8" r="2.4"/>
            </g>
        </symbol>

        <!-- INSTAGRAM -->
        <symbol id="i-instagram" viewBox="0 0 24 24">
            <g fill="none"
               stroke="currentColor"
               stroke-width="1.9">
                <rect x="3.5" y="3.5" width="17" height="17" rx="5"/>
                <circle cx="12" cy="12" r="4"/>
            </g>
            <circle cx="17.2" cy="6.8" r="1.2" fill="currentColor"/>
        </symbol>

        <!-- YOUTUBE -->
        <symbol id="i-youtube" viewBox="0 0 24 24">
            <rect x="2.5" y="5.5" width="19" height="13" rx="4"
                  fill="currentColor"/>
            <path d="M10 9.2v5.6l4.8-2.8z" fill="#271e8b"/>
        </symbol>

        <!-- LINKEDIN -->
        <symbol id="i-linkedin" viewBox="0 0 24 24">
            <path d="M5 9H2v12h3V9z
                     M3.5 3a1.75 1.75 0 1 0 0 3.5
                     1.75 1.75 0 0 0 0-3.5z
                     M22 14.2c0-3.2-1.7-5.2-4.5-5.2
                     -1.4 0-2.4.7-3 1.5V9h-3v12h3v-6.2
                     c0-1.7.3-3.1 2.2-3.1 1.8 0 2 1.5 2 3.2V21h3v-6.8z"
                  fill="currentColor"/>
        </symbol>

        <!-- TIKTOK -->
        <symbol id="i-tiktok" viewBox="0 0 24 24">
            <path d="M15.5 3h-2.9v11.6a2.5 2.5 0 1 1-2.5-2.5
                     c.3 0 .6 0 .8.1V9.2a5.5 5.5 0 1 0 4.6 5.4
                     V8.8a6.1 6.1 0 0 0 3.5 1.1V7a3.7 3.7 0 0 1-3.5-4z"
                  fill="currentColor"/>
        </symbol>

        <!-- FACEBOOK -->
        <symbol id="i-facebook" viewBox="0 0 24 24">
            <path d="M13.5 21v-8h2.7l.4-3h-3.1V8.1
                     c0-.9.3-1.5 1.6-1.5h1.6V3.9
                     c-.3 0-1.3-.1-2.5-.1
                     -2.5 0-4.2 1.5-4.2 4.3V10H7.3v3h2.7v8h3.5z"
                  fill="currentColor"/>
        </symbol>

        <!-- WHATSAPP -->
        <symbol id="i-whatsapp" viewBox="0 0 24 24">
            <path d="M12 2.5A9.5 9.5 0 0 0 3.8 16.8L2.5 21.5l4.8-1.3A9.5 9.5 0 1 0 12 2.5z"
                  fill="currentColor"/>
            <path d="M8.2 7.2c-.3-.6-.6-.6-.9-.6h-.7
                     c-.2 0-.6.1-.9.5-.3.4-1.1 1.1-1.1 2.6
                     s1.1 3 1.2 3.2c.2.2 2.1 3.4 5.2 4.6
                     2.5 1 3 .8 3.6.8.5-.1 1.7-.7 1.9-1.4
                     .2-.7.2-1.3.1-1.4-.1-.1-.3-.2-.7-.4
                     l-2.1-1c-.3-.1-.5-.2-.7.2
                     -.2.3-.8 1-1 1.2-.2.2-.4.2-.7.1
                     -.3-.2-1.3-.5-2.4-1.5
                     -.9-.8-1.5-1.8-1.7-2.1
                     -.2-.3 0-.5.1-.7.1-.1.3-.3.4-.5
                     .2-.2.2-.3.3-.5.1-.2 0-.4 0-.5
                     l-1-2.4z"
                  fill="#271e8b"
                  transform="translate(2 0)"/>
        </symbol>

        <!-- CHEVRON UP -->
        <symbol id="i-chev-up" viewBox="0 0 24 24">
            <path d="M5 15l7-7 7 7"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2.2"
                  stroke-linecap="round"
                  stroke-linejoin="round"/>
        </symbol>

    </defs>
</svg>


<!-- JAVASCRIPT -->
<script src="{{ asset('assets/js/main.js') }}"></script>
  <!-- SWITCH DARK MODE -->
  <script>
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

