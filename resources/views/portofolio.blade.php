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
  <title>Portofolio | Shafwah Creative Marketing (SCM)</title>
  <meta name="description" content="Hasil karya dan proyek kreatif Shafwah Creative Marketing (SCM): desain grafis, desain logo, iklan Facebook dan Instagram, media sosial, video TikTok dan Reels, serta website.">
  <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;1,500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="page-portfolio">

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
      <a class="brand" href="{{ url('/') }}" aria-label="SCM Studio, ke beranda">
        <img src="{{ asset('assets/img/logo-scm-studio.png') }}" alt="SCM Studio" width="154" height="74">
      </a>

      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu-utama" aria-label="Buka menu">
        <span></span><span></span><span></span>
      </button>

      <nav class="main-nav" id="menu-utama" aria-label="Navigasi utama">
        <ul>
          <li><a href="{{ url('/') }}#beranda">Beranda</a></li>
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
    <section class="pf" aria-labelledby="pf-title">
      <div class="container">
        <h1 class="pf__title" id="pf-title" data-reveal>Our Portofolio</h1>
        <p class="pf__lead" data-reveal data-delay="90">Berikut adalah hasil karya dan proyek kreatif SCM untuk membantu brand berkembang melalui solusi digital.</p>

        <div class="pf-filters" id="pf-filters" role="group" aria-label="Filter kategori portofolio" data-reveal data-delay="160"></div>

        <div class="pf-grid" id="pf-grid"></div>
        <noscript><p class="pf-empty">Aktifkan JavaScript agar daftar portofolio dapat ditampilkan.</p></noscript>

        <nav class="pf-pagination" id="pf-pagination" aria-label="Halaman portofolio" hidden></nav>
        <p class="sr-only" id="pf-status" role="status" aria-live="polite"></p>
      </div>
    </section>
  </main>

  <!-- ===================== FOOTER ===================== -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid" data-stagger="110">
        <div class="footer-brand" data-reveal>
          <div class="footer-brand__head">
            <img src="{{ asset('assets/img/logo-scm-studio-light.png') }}" alt="SCM Studio" width="80" height="38">
            <span class="footer-brand__sep" aria-hidden="true"></span>
            <p><strong>Shafwah Creative Marketing</strong><br>Part of Shafwah Group</p>
          </div>
          <p class="footer-brand__desc">Divisi creative marketing dari Shafwah Group yang fokus pada strategi, produksi konten, dan pengelolaan digital untuk pertumbuhan bisnis halal yang berkelanjutan.</p>
          <ul class="social" aria-label="Media sosial SCM">
            <li><a href="#" aria-label="Instagram"><svg class="icon"><use href="#i-instagram"/></svg></a></li>
            <li><a href="#" aria-label="YouTube"><svg class="icon"><use href="#i-youtube"/></svg></a></li>
            <li><a href="#" aria-label="LinkedIn"><svg class="icon"><use href="#i-linkedin"/></svg></a></li>
            <li><a href="#" aria-label="TikTok"><svg class="icon"><use href="#i-tiktok"/></svg></a></li>
            <li><a href="#" aria-label="Facebook"><svg class="icon"><use href="#i-facebook"/></svg></a></li>
            <li><a href="https://wa.me/6285173449119" target="_blank" rel="noopener" aria-label="WhatsApp"><svg class="icon"><use href="#i-whatsapp"/></svg></a></li>
          </ul>
        </div>

        <nav class="footer-col" aria-label="Navigasi footer" data-reveal>
          <h3>Navigasi</h3>
          <ul>
            <li><a href="{{ url('/') }}#beranda">Beranda</a></li>
            <li><a href="{{ url('/') }}#tentang">Tentang Kami</a></li>
            <li><a href="{{ url('/') }}#layanan">Layanan</a></li>
            <li><a href="{{ url('/portofolio') }}">Portofolio</a></li>
          </ul>
        </nav>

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


<script>
    window.SCM_PORTFOLIO = {{ Illuminate\Support\Js::from(
        $portfolios->map(function ($portfolio) {
            return [
                'title' => $portfolio->title,
                'category' => $portfolio->category,
                'label' => $portfolio->label,
                'description' => $portfolio->description,
                'image' => $portfolio->image
                    ? asset('storage/' . $portfolio->image)
                    : '',
                'alt' => $portfolio->alt,
            ];
        })->values()
    ) }};

    window.SCM_PORTFOLIO_CATEGORIES = [
        { key: "all", label: "All" },
        { key: "desain-grafis", label: "Desain Grafis" },
        { key: "desain-logo", label: "Desain Logo" },
        { key: "ads", label: "Facebook & Instagram Ads" },
        { key: "social-media", label: "Social Media" },
        { key: "video", label: "Video TikTok & Reels" },
        { key: "website", label: "Website" }
    ];
</script>

<script src="{{ asset('assets/js/portfolio.js') }}"></script>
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
