/* =========================================================
   DATA PORTOFOLIO SCM
   ---------------------------------------------------------
   Semua isi di bawah ini adalah DATA DUMMY untuk sementara.
   Untuk mengganti dengan data asli, cukup ubah file ini:

   1. Simpan gambar asli di assets/img/portofolio/ (misalnya
      assets/img/portofolio/brand-a.jpg). Rasio gambar 4:3,
      disarankan 960 x 720 px.
   2. Ganti atau tambah objek di daftar SCM_PORTFOLIO:
        title       : nama brand atau proyek
        category    : salah satu key kategori di bawah
                      (desain-grafis, desain-logo, ads,
                       social-media, video, website)
        label       : tulisan pada pil ungu di kartu
        description : deskripsi singkat (opsional, ada bawaan)
        image       : lokasi gambar, relatif terhadap assets/img/
        alt         : teks alternatif gambar
   3. Jumlah halaman pagination dan hasil filter dihitung
      otomatis dari daftar ini. Tidak ada yang perlu diubah di
      HTML atau portfolio.js.
   ========================================================= */

window.SCM_PORTFOLIO_CATEGORIES = [
  { key: "all",           label: "All" },
  { key: "desain-grafis", label: "Desain Grafis" },
  { key: "desain-logo",   label: "Desain Logo" },
  { key: "ads",           label: "Facebook & Instagram Ads" },
  { key: "social-media",  label: "Social Media" },
  { key: "video",         label: "Video TikTok & Reels" },
  { key: "website",       label: "Website" }
];

(function () {
  var DESC = "Membantu brand, bisnis, dan properti berkembang melalui strategi digital yang terukur, kreatif, dan efektif.";
  var DIR = "portofolio/dummy/";

  function item(title, category, label, file, alt) {
    return { title: title, category: category, label: label, description: DESC, image: DIR + file, alt: alt || ("Contoh " + title) };
  }

  window.SCM_PORTFOLIO = [
    item("Company Profile Website",   "website",       "Company Profile",  "website-company-profile.jpg",   "Contoh tampilan website company profile"),
    item("E-Commerce Website",        "website",       "E-Commerce",       "website-ecommerce.jpg",         "Contoh tampilan website toko online"),
    item("Feed Instagram",            "social-media",  "Feed Instagram",   "social-feed-instagram.jpg",     "Contoh tata letak feed Instagram"),
    item("Social Media Campaign",     "social-media",  "Social Media",     "social-campaign.jpg",           "Contoh kampanye media sosial"),
    item("Desain Logo Brand",         "desain-logo",   "Desain Logo",      "logo-brand.jpg",                "Contoh desain logo brand"),
    item("Desain Billboard",          "desain-grafis", "Desain Grafis",    "grafis-billboard.jpg",          "Contoh desain billboard properti"),
    item("Landing Page Website",      "website",       "Landing Page",     "website-landing-page.jpg",      "Contoh landing page di laptop dan ponsel"),
    item("Content Creator",           "video",         "Content Creator",  "video-content-creator.jpg",     "Contoh produksi konten video"),

    item("Facebook Ads Campaign",     "ads",           "Facebook Ads",     "ads-facebook.jpg",              "Contoh iklan Facebook"),
    item("Instagram Ads Design",      "ads",           "Instagram Ads",    "ads-instagram.jpg",             "Contoh desain iklan Instagram"),
    item("Brand Identity Design",     "desain-logo",   "Brand Identity",   "logo-brand-identity.jpg",       "Contoh identitas brand lengkap"),
    item("Video TikTok & Reels",      "video",         "Video TikTok",     "video-tiktok-reels.jpg",        "Contoh video vertikal TikTok dan Reels"),
    item("Website Portal Properti",   "website",       "Website",          "website-portal.jpg",            "Contoh website daftar properti"),
    item("Instagram Story Promo",     "social-media",  "Social Media",     "social-story-promo.jpg",        "Contoh Instagram Story promo"),
    item("Logo Kuliner",              "desain-logo",   "Desain Logo",      "logo-kuliner.jpg",              "Contoh logo bisnis kuliner"),
    item("Brosur Properti",           "desain-grafis", "Desain Grafis",    "grafis-brosur.jpg",             "Contoh brosur properti"),

    item("Carousel Iklan Promo",      "ads",           "Ads Carousel",     "ads-carousel-promo.jpg",        "Contoh iklan carousel promo"),
    item("Reels Produk",              "video",         "Reels",            "video-reels-produk.jpg",        "Contoh video Reels produk"),
    item("Carousel Edukasi",          "social-media",  "Social Media",     "social-carousel-edukasi.jpg",   "Contoh konten carousel edukasi"),
    item("Logo Properti",             "desain-logo",   "Desain Logo",      "logo-properti.jpg",             "Contoh logo bisnis properti"),
    item("Spanduk dan X-Banner",      "desain-grafis", "Desain Grafis",    "grafis-spanduk.jpg",            "Contoh desain spanduk dan X-banner"),
    item("Iklan Lead Generation",     "ads",           "Lead Ads",         "ads-lead-generation.jpg",       "Contoh iklan formulir pendaftaran"),
    item("Desain Kemasan",            "desain-grafis", "Desain Grafis",    "grafis-kemasan.jpg",            "Contoh desain kemasan produk")
  ];
})();
