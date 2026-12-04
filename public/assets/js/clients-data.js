/* =========================================================
   DATA KLIEN SCM (section "Our Clients" di Beranda)
   ---------------------------------------------------------
   Daftar di bawah adalah DATA DUMMY yang sama dengan desain
   Figma. Nama dan logo ini hanya placeholder untuk tahap
   pengembangan dan BUKAN klaim bahwa brand tersebut klien
   resmi SCM. Ganti dengan klien dan logo resmi bila sudah ada.

   Cara memperbarui:
   1. Simpan logo klien versi PUTIH (PNG transparan atau SVG,
      tinggi minimal 120 px) di assets/img/klien/.
   2. Ubah atau tambah baris di SCM_CLIENTS:
        name : nama klien (dipakai sebagai alt dan pengganti
               teks selama logo belum tersedia)
        logo : lokasi file, relatif terhadap assets/img/
   3. Jumlah kotak logo di grid mengikuti jumlah <li> pada
      index.html (saat ini 12).
        - Jika jumlah klien SAMA dengan jumlah kotak, logo
          saling bertukar posisi secara acak.
        - Jika klien LEBIH BANYAK dari jumlah kotak, kelebihannya
          menjadi cadangan: logo yang sedang tampil memudar lalu
          diganti logo cadangan secara acak (efek seperti
          bagian "Trusted By" di Kesato). Disarankan 16 atau
          lebih klien agar efeknya terlihat jelas.

   SCM_CLIENTS_SETTINGS mengatur tempo animasi (milidetik).
   ========================================================= */

window.SCM_CLIENTS = [
  { name: "Kopi Kenangan",     logo: "klien/kopi-kenangan.png" },
  { name: "Erigo",             logo: "klien/erigo.png" },
  { name: "Sociolla",          logo: "klien/sociolla.png" },
  { name: "Lemonilo",          logo: "klien/lemonilo.png" },
  { name: "Fore",              logo: "klien/fore.png" },
  { name: "Janji Jiwa",        logo: "klien/janji-jiwa.png" },
  { name: "Kahf",              logo: "klien/kahf.png" },
  { name: "Scarlett Whitening", logo: "klien/scarlett-whitening.png" },
  { name: "J&T Express",       logo: "klien/jnt-express.png" },
  { name: "Traveloka",         logo: "klien/traveloka.png" },
  { name: "Ruangguru",         logo: "klien/ruangguru.png" },
  { name: "Moka",              logo: "klien/moka.png" }
];

window.SCM_CLIENTS_SETTINGS = {
  intervalMin: 25000,   // jeda minimum sebelum satu kotak berganti lagi
  intervalMax: 60000,   // jeda maksimum (dipilih acak antara min dan max, per kotak)
  startDelayMin: 2500,  // jeda awal minimum setelah section terlihat
  startDelayMax: 20000, // jeda awal maksimum
  fadeOut: 700,         // lama memudar keluar
  hold: 140,            // jeda singkat saat kotak kosong
  fadeIn: 850,          // lama muncul kembali
  minGap: 3000,         // jarak minimum antar dua pergantian (agar tidak serentak)
  maxBusy: 2            // maksimum kotak yang sedang bertransisi bersamaan
};
